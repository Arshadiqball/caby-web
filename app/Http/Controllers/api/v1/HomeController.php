<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VehicleTypes;
use App\Models\LocationSuggestions;
use App\Models\Rates;
use App\Models\TempBookings;
use App\Models\Bookings;
use App\Models\WalletHistories;
use App\Models\TempTipAmount;
use App\Models\TipAmount;
use App\Models\DriverAllotedOrders;
use Validator,DB;
use App\Classes\ProcessBooking;

class HomeController extends Controller
{
    //
    public function get_drivers(REQUEST $request){
        $status = "1";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'latitude'=>'required',
            'longitude'=>'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $page =$request->page??1;
            $limit = $request->limit??10;
            $offset = ($page - 1 ) * $limit;
            $latitude  = $request->latitude;
            $longitude = $request->longitude;
            $distance  = $request->distance??50;

            $distanceQuery = User::select([
                        'users.id',
                        \DB::raw("6371 * acos(cos(radians(" . $latitude . "))
                        * cos(radians(latitude::float))
                        * cos(radians(longitude::float) - radians(" . $longitude . "))
                        + sin(radians(" . $latitude . "))
                        * sin(radians(latitude::float))) AS distance"),
                        'vehicle_types.position',
                        'vehicle_types.name as vehicle_type_name',
                        'vehicle_types.map_icon'
                    ])
                    
                    ->where([
                        'role' => DRIVER_ROLE,
                        'deleted' => 0,
                        'hide_profile' => 0,
                        'users.status' => 1
                    ])
                    ->whereNotNull('latitude')
                    ->where('longitude', '!=', 0)
                    ->whereNotNull('access_token')
                    ->where('user_device_token', '!=', '')
                    ->join('driver_details', 'driver_details.user_id', 'users.id')
                    ->join('vehicle_types', 'vehicle_types.id', 'driver_details.vehicle_type_id');

            if ($request->vehicle_type_id) {
                $distanceQuery = $distanceQuery->where('driver_details.vehicle_type_id','=',$request->vehicle_type_id);
            } 
        
            // Use a derived table to filter by distance and join to get full user details
            $users = \DB::table(\DB::raw("({$distanceQuery->toSql()}) as distance_table"))
                        ->mergeBindings($distanceQuery->getQuery())  // Bind parameters from the subquery
                        ->where('distance', '<=', $distance)  // Filter by 50 km radius
                        ->join('users', 'users.id', '=', 'distance_table.id') // Join to get complete user info
                        ->orderBy('distance', 'asc')
                        ->take($limit)
                        ->skip($offset)
                        ->get();
            if($users->count() > 0){
                $status = "1";
                $message = "data fetched successfully";
                foreach($users as $k=>$v){
                    $users[$k]->map_icon_url = get_uploaded_image_url($v->map_icon,'vehicle_type_image_upload_dir');
                }
                $o_data['list'] = convert_all_elements_to_string($users->toArray());
            }else{
                $message = "no data to list";
            }
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }


    public function booking_checkout(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'pickup_latitude'=>'required',
            'pickup_longitude'=>'required',
            'pickup_location_name'=>'required',
            'dropoff_latitude'=>'required',
            'dropoff_longitude'=>'required',
            'dropoff_location_name'=>'required',
            'need_time'            => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = processAccesToken($request->access_token);
            
            
            $pickup_latitude = $request->pickup_latitude;
            $pickup_longitude = $request->pickup_longitude;
            $pickup_location_name = $request->pickup_location_name;
            $dropoff_latitude = $request->dropoff_latitude;
            $dropoff_longitude = $request->dropoff_longitude;
            $dropoff_location_name = $request->dropoff_location_name;
            $need_time        = $request->need_time;
            $need_time        = date('H:i:s',strtotime($need_time));

            $vehicle_type_id  = $request->vehicle_type_id;

            $vehicle_types = VehicleTypes::where(['status'=>1])->whereHas('rates')->orderBy('name','asc')->get();
            if(!$vehicle_type_id){
                $vehicle_type_id = $vehicle_types->first()->id??0;
            }

            $processCheckout = new ProcessBooking();
            $processCheckout->user_id = $user_id;
            $processCheckout->pickup_latitude = $pickup_latitude;
            $processCheckout->pickup_longitude = $pickup_longitude;
            $processCheckout->pickup_location_name = $pickup_location_name;
            $processCheckout->dropoff_latitude = $dropoff_latitude;
            $processCheckout->dropoff_longitude = $dropoff_longitude;
            $processCheckout->dropoff_location_name = $dropoff_location_name;
            $processCheckout->need_time = $need_time;
            $processCheckout->vehicle_type_id = $vehicle_type_id;
            $processCheckout->use_wallet_payment = $request->use_wallet_payment??0;
            $processCheckout->coupon_code = $request->coupon_code??'';

            

            $o_data['payment_details'] = $processCheckout->checkout();

            $wallet_amount  = $processCheckout->wallet_amount??0;
            $o_data['all_vehicle_types'] = convert_all_elements_to_string($vehicle_types->toArray());
            $o_data['wallet_amount'] = (string)$wallet_amount;
            $o_data['currency_code'] = config('global.default_currency_code');
            $status = $processCheckout->checkout_status;
            $message= $processCheckout->checkout_message;

            

        }
        return response()->json(['status' => (string)$status, 'message' => (string)$message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function payment_init(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'pickup_latitude'=>'required',
            'pickup_longitude'=>'required',
            'pickup_location_name'=>'required',
            'dropoff_latitude'=>'required',
            'dropoff_longitude'=>'required',
            'dropoff_location_name'=>'required',
            'need_time'            => 'required',
            'access_token'      => 'required',
            'payment_type'      =>'numeric|required',
            'vehicle_type_id'   => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);
            
            
            $pickup_latitude = $request->pickup_latitude;
            $pickup_longitude = $request->pickup_longitude;
            $pickup_location_name = $request->pickup_location_name;
            $dropoff_latitude = $request->dropoff_latitude;
            $dropoff_longitude = $request->dropoff_longitude;
            $dropoff_location_name = $request->dropoff_location_name;
            $need_time        = $request->need_time;
            $need_time        = date('H:i:s',strtotime($need_time));
            $scheduled_date   = $request->scheduled_date;
            if($scheduled_date){
                $scheduled_date = date('Y-m-d',strtotime($scheduled_date));
            }else{
                $scheduled_date = date('Y-m-d');
            }

            $vehicle_type_id  = $request->vehicle_type_id;

        

            $processCheckout = new ProcessBooking();
            $processCheckout->user_id = $user_id;
            $processCheckout->pickup_latitude = $pickup_latitude;
            $processCheckout->pickup_longitude = $pickup_longitude;
            $processCheckout->pickup_location_name = $pickup_location_name;
            $processCheckout->dropoff_latitude = $dropoff_latitude;
            $processCheckout->dropoff_longitude = $dropoff_longitude;
            $processCheckout->dropoff_location_name = $dropoff_location_name;
            $processCheckout->need_time = $need_time;
            $processCheckout->vehicle_type_id = $vehicle_type_id;
            $processCheckout->use_wallet_payment = $request->use_wallet_payment??0;
            $processCheckout->coupon_code = $request->coupon_code??'';

            

            $payment_details = $processCheckout->checkout();

            $wallet_amount  = $processCheckout->wallet_amount??0;
            
            $total_charge = $payment_details->total_charge;
            $amount_to_pay = $payment_details->amount_to_pay;
            if($processCheckout->checkout_status == 1){

                $continue_booking = 1;
                if($request->payment_type == PAYMENT_TYPE_WALLET){
                    if($wallet_amount < $total_charge){
                        $status = "0";
                        $message = "you dont have enough amount in your wallet to complete booking";
                        $continue_booking = 0;
                    }
                }

                if($continue_booking == 1){
                    TempBookings::where(['user_id'=>$user_id])->delete();
                    $temp_booking = new TempBookings();
                    $temp_booking->user_id                  = $user_id;
                    $temp_booking->booking_code             = config('global.booking_prefix').time();
                    $temp_booking->pickup_latitude          = $payment_details->pickup_latitude;
                    $temp_booking->pickup_longitude         = $payment_details->pickup_longitude;
                    $temp_booking->dropoff_latitude         = $payment_details->dropoff_latitude;
                    $temp_booking->dropoff_longitude        = $payment_details->dropoff_longitude;
                    $temp_booking->pickup_location_name     = $payment_details->pickup_location_name;
                    $temp_booking->dropoff_location_name    = $payment_details->dropoff_location_name;
                    $temp_booking->vehicle_type_id          = $vehicle_type_id;
                    $temp_booking->base_fare                = $payment_details->base_fare;
                    $temp_booking->waiting_charge_per_min   = $payment_details->waiting_charge_per_min;
                    $temp_booking->caby_commission          = $payment_details->caby_commission;
                    $temp_booking->rta_commssion            = $payment_details->rta_commssion;
                    $temp_booking->rate_per_km              = $payment_details->rate_per_km;
                    $temp_booking->total_km_charge          = $payment_details->total_km_charge;
                    $temp_booking->total_charge             = $payment_details->total_charge;
                    $temp_booking->amount_to_pay            = $payment_details->amount_to_pay;
                    $temp_booking->wallet_amount_used       = $payment_details->wallet_amount_used;    
                    $temp_booking->rate_id                  = $payment_details->rates['id'];
                    $temp_booking->distance_km              = $payment_details->distance_data['km'];
                    $temp_booking->time_needed              = $payment_details->distance_data['time'];
                    $temp_booking->needed_date              = $scheduled_date;
                    $temp_booking->need_time                = $need_time;
                    $temp_booking->currency_code            = $payment_details->currency_code;
                    $temp_booking->driver_instructions      = $request->driver_instructions;
                    $temp_booking->friend_name              = $request->friend_name;
                    $temp_booking->friend_phone_number      = $request->friend_phone_number;
                    $temp_booking->payment_type             = $request->payment_type;

                    $temp_booking->coupon_code              = $payment_details->coupon_code;
                    $temp_booking->coupon_id                = $payment_details->coupon_id;
                    $temp_booking->coupon_discount          = $payment_details->coupon_discount;
                    $temp_booking->is_scheduled             = $request->is_scheduled??0;


                    $temp_booking->created_at               = gmdate('Y-m-d H:i:s');
                    $temp_booking->updated_at               = gmdate('Y-m-d H:i:s');
                    $temp_booking->save();

                    $status = "1";
                    $message = "init success";

                    $booking = TempBookings::find($temp_booking->id);
                    $o_data['temp_booking_data']    = convert_all_elements_to_string($booking->toArray());
                }

            }else{
                $status = $processCheckout->checkout_status;
                $message = $processCheckout->checkout_message;
            }
            

        }
        return response()->json(['status' => (string)$status, 'message' => (string)$message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function complete_booking(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'temp_id'=>'required',
            'access_token'=>'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = processAccesToken($request->access_token);
            $temp_booking  = TempBookings::find($request->temp_id);
            if($temp_booking){
                $booking = new Bookings();
                $booking->user_id                  = $temp_booking->user_id;
                $booking->booking_code             = $temp_booking->booking_code;
                $booking->pickup_latitude          = $temp_booking->pickup_latitude;
                $booking->pickup_longitude         = $temp_booking->pickup_longitude;
                $booking->dropoff_latitude         = $temp_booking->dropoff_latitude;
                $booking->dropoff_longitude        = $temp_booking->dropoff_longitude;
                $booking->pickup_location_name     = $temp_booking->pickup_location_name;
                $booking->dropoff_location_name    = $temp_booking->dropoff_location_name;
                $booking->vehicle_type_id          = $temp_booking->vehicle_type_id;
                $booking->base_fare                = $temp_booking->base_fare;
                $booking->rta_commssion            = $temp_booking->rta_commssion;
                $booking->waiting_charge_per_min   = $temp_booking->waiting_charge_per_min;
                $booking->caby_commission          = $temp_booking->caby_commission;
                $booking->rate_per_km              = $temp_booking->rate_per_km;
                $booking->total_km_charge          = $temp_booking->total_km_charge;
                $booking->total_charge             = $temp_booking->total_charge;
                $booking->amount_to_pay            = $temp_booking->amount_to_pay;
                $booking->wallet_amount_used       = $temp_booking->wallet_amount_used;
                $booking->rate_id                  = $temp_booking->rate_id;
                $booking->distance_km              = $temp_booking->distance_km;
                $booking->time_needed              = $temp_booking->time_needed;
                $booking->needed_date              = $temp_booking->needed_date;
                $booking->need_time                = $temp_booking->need_time;
                $booking->currency_code            = $temp_booking->currency_code;
                $booking->driver_instructions      = $temp_booking->driver_instructions;
                $booking->friend_name              = $temp_booking->friend_name;
                $booking->friend_phone_number      = $temp_booking->friend_phone_number;
                $booking->payment_type             = $temp_booking->payment_type;
                $booking->coupon_code              = $temp_booking->coupon_code;
                $booking->coupon_id                = $temp_booking->coupon_id;
                $booking->coupon_discount          = $temp_booking->coupon_discount;
                $booking->is_scheduled             = $temp_booking->is_scheduled;
                $booking->created_at               = gmdate('Y-m-d H:i:s');
                $booking->updated_at               = gmdate('Y-m-d H:i:s');
                $booking->save();

                if($booking->wallet_amount_used > 0){

                    $user = User::find($user_id);
                    $user->wallet_amount = $user->wallet_amount - $booking->wallet_amount_used;
                    $user->save();

                    $wallet = new WalletHistories();
                    $wallet->user_id = $user_id;
                    $wallet->pay_type = 'debit';
                    $wallet->amount = $booking->wallet_amount_used;
                    $wallet->remark = "used for the booking #".$booking->booking_code;
                    $wallet->created_at = gmdate('Y-m-d H:i:s');
                    $wallet->updated_at = gmdate('Y-m-d H:i:s');
                    $wallet->save();
                }

                $status  = "1";
                $message = "Booking Placed successfully";
                $booking = Bookings::find($booking->id);
                exec("php " . base_path() . "/artisan app:send-booking-notification-to-user " . $booking->id . " > /dev/null 2>&1 & ");
                exec("php " . base_path() . "/artisan app:assign-order-to-driver " . $booking->id . " > /dev/null 2>&1 & ");
                $o_data = convert_all_elements_to_string($booking->toArray());
                TempBookings::where(['id'=>$request->temp_id])->delete();
            }else{
                $message = "invalid request temp id";
            }
            

        }
        return response()->json(['status' => (string)$status, 'message' => (string)$message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }
    public function get_location_suggestions(REQUEST $request){
        $status = "1";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'type'=>'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $page =$request->page??1;
            $limit = $request->limit??10;
            $offset = ($page - 1 ) * $limit;
            $type = $request->type;
            $list = LocationSuggestions::where(['type'=>$type])->orderBy('title','asc')->take($limit)->skip($offset)->get();
            if($list->count() > 0){
                $status = "1";
                $message = "data fetched successfully";
                $o_data['list'] = convert_all_elements_to_string($list->toArray());
            }else{
                $message = "no data to show";
            }
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function cancel_booking(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'access_token'=>'required',
            'booking_id'  => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);
            $booking_id = $request->booking_id;
            $booking = Bookings::where(['id'=>$booking_id])->get()->first();
            if($booking){
                if( in_array($booking->booking_status,[BOOKING_STATUS_PENDING,BOOKING_CABY_ON_THE_WAY]) && $booking->user_id == $user_id){
                    $item = Bookings::find($booking->id);
                    $item->booking_status = BOOKING_CANCELLED;
                    $item->cancell_title  = $request->cancell_title;
                    $item->cancell_reason = $request->cancell_reason;
                    $item->updated_at = gmdate('Y-m-d H:i:s');
                    $item->save();

                    $driver_order = DriverAllotedOrders::where(['order_id'=>$booking->id,'driver_id'=>$booking->driver_id])->get()->first();
                    if($driver_order){
                        $allote = DriverAllotedOrders::find($driver_order->id);
                        $allote->order_status = config('global.driver_alloted_order_status_completed');
                        $allote->updated_at = gmdate('Y-m-d H:i:s');
                        $allote->save();
                    }

                    $status = "1";
                    $message = "Booking cancelled successfully";

                    $deduction = $item->base_fare + ( ($item->base_fare * 30) / 100 );

                    if($booking->payment_type != PAYMENT_TYPE_CASH){
                        $new_amount = $item->amount_to_pay - $deduction;
                        $user = User::find($user_id);
                        $user->wallet_amount = $user->wallet_amount + ($item->wallet_amount_used + $new_amount);
                        $user->save();

                        $wallet = new WalletHistories();
                        $wallet->user_id = $user_id;
                        $wallet->pay_type = 'credit';
                        $wallet->amount = $new_amount;
                        $wallet->remark = "cancellation refund for the booking #".$item->booking_code;
                        $wallet->created_at = gmdate('Y-m-d H:i:s');
                        $wallet->updated_at = gmdate('Y-m-d H:i:s');
                        $wallet->save();
                    }else{
                        
                        $user = User::find($user_id);
                        $user->wallet_amount = $user->wallet_amount - $deduction;
                        $user->save();

                        $wallet = new WalletHistories();
                        $wallet->user_id = $user_id;
                        $wallet->pay_type = 'debit';
                        $wallet->amount = $deduction;
                        $wallet->remark = "cancellation refund deduction for the booking #".$item->booking_code;
                        $wallet->created_at = gmdate('Y-m-d H:i:s');
                        $wallet->updated_at = gmdate('Y-m-d H:i:s');
                        $wallet->save();
                    }
                    exec("php " . base_path() . "/artisan app:send-booking-notification-to-user " . $item->id . " > /dev/null 2>&1 & ");
                    exec("php " . base_path() . "/artisan app:send-booking-notification-to-driver " . $item->id . " > /dev/null 2>&1 & ");
                }else{
                    $message = "Booking already processed";
                }
            }else{
                $message = "invalid booking id";
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function get_bookings(REQUEST $request){
        $status = "1";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'access_token'=>'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);
            $page = $request->page??1;
            $limit = $request->limit??10;
            $offset = ($page - 1) * $limit;
            $list = Bookings::with(['user','driver','driver.driver_details'])
            ->where(['user_id'=>$user_id]);
            if($request->booking_status){
                $status_list = explode(",",$request->booking_status);
                $list=$list->whereIn('booking_status',$status_list);
            }
            $list = $list->take($limit)->skip($offset)
            ->orderBy('id','desc')
            ->get();
            if($list->count() > 0){
                $list = $list->toArray();
                foreach($list as $k=>$v){
                    $list[$k]['booking_status_text'] = booking_status_text($v['booking_status']);
                    if(empty($v['driver'])){
                        $list[$k]['driver'] = (object)[];
                    }
                }
                $status = "1";
                $message = "data fetched";
                $o_data['list'] = convert_all_elements_to_string($list,true);
            }else{
                $message = "no data to list";
            }
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function get_booking_details(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'access_token'=>'required',
            'booking_id'=>'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);
            $page = $request->page??1;
            $limit = $request->limit??10;
            $offset = ($page - 1) * $limit;
            $list = Bookings::with(['user','driver','driver.driver_details','driver.driver_details.vehicleType','driver.driver_details.vehicleMake','driver.driver_details.vehicleModel','vehicle_type'])
            ->where(['user_id'=>$user_id,'id'=>$request->booking_id]);
            $list = $list->orderBy('id','desc')
            ->get();
            if($list->count() > 0){
                $list = $list->first();
                $list->booking_status_text = booking_status_text($list->booking_status);
                
                $status = "1";
                $message = "data fetched";
                $o_data = convert_all_elements_to_string($list->toArray(),true);
                if(empty($o_data['driver'])){
                    $o_data['driver'] = (object)[];
                }
            }else{
                $message = "no data to list";
            }
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function tip_chekout(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'access_token'=>'required',
            'booking_id'=>'required',
            'tip_amount'=>'required',
            'payment_type'=>'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);
            $booking_id =$request->booking_id;
            $booking = Bookings::find($booking_id);
            if($booking){
                if( $booking->booking_status == BOOKING_COMPLETED ){
                    $proceed = 0;
                    $tip_amount  = $request->tip_amount;
                    $user = User::find($user_id);
                    if($request->payment_type == PAYMENT_TYPE_WALLET){
                        if($user->wallet_amount  >= $request->tip_amount){
                            $proceed = 1;
                        }else{
                            $message = "not enough maount in your wallet";
                        }
                    }else if(in_array($request->payment_type,[PAYMENT_TYPE_CARD,PAYMENT_TYPE_APPLE_PAY,PAYMENT_TYPE_GOOGLE_PAY,PAYMENT_TYPE_SAMSUNG_PAY])){
                        $proceed = 1;
                    }

                    if($proceed == 1){
                        $item = new TempTipAmount();
                        $item->booking_id = $request->booking_id;
                        $item->user_id = $user_id;
                        $item->driver_id = $booking->driver_id;
                        $item->tip_amount = $request->tip_amount;
                        $item->payment_type = $request->payment_type;
                        $item->created_at = gmdate('Y-m-d H:i:s');
                        $item->updated_at = gmdate('Y-m-d H:i:s');
                        $item->save();

                        $status = "1";
                        $message = "init completed";
                        $data = TempTipAmount::where(['id'=>$item->id])->get()->first();
                        $o_data = convert_all_elements_to_string($data->toArray());
                    }
                }else{
                    $message = "Booking is not completed yet";
                }
                
            }else{
                $message = "invalid booking_id";
            }
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function tip_complet_payment(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'access_token'=>'required',
            'temp_id'=>'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);
            $temp_id =$request->temp_id;
            $temp_data = TempTipAmount::find($temp_id);
            if($temp_data){
                $item = new TipAmount();
                $item->booking_id = $temp_data->booking_id;
                $item->user_id = $temp_data->user_id;
                $item->driver_id = $temp_data->driver_id;
                $item->tip_amount = $temp_data->tip_amount;
                $item->payment_type = $temp_data->payment_type;
                $item->created_at = gmdate('Y-m-d H:i:s');
                $item->updated_at = gmdate('Y-m-d H:i:s');
                $item->save();

                $status = "1";
                $message = "Tip Paid successfully";

                TempTipAmount::where(['id'=>$temp_id])->delete();

                $user = User::find($item->driver_id);
                $user->wallet_amount = $user->wallet_amount + $item->tip_amount;
                $user->save();

                $wallet = new WalletHistories();
                $wallet->user_id = $item->driver_id;
                $wallet->pay_type = 'credit';
                $wallet->amount = $item->tip_amount;
                $wallet->remark = "tip credited for the booking";
                $wallet->created_at = gmdate('Y-m-d H:i:s');
                $wallet->updated_at = gmdate('Y-m-d H:i:s');
                $wallet->save();

                exec("php " . base_path() . "/artisan app:driver-tip-recived-push " . $item->id . " > /dev/null 2>&1 & ");
                exec("php " . base_path() . "/artisan app:user-paid-tip-push " . $item->id . " > /dev/null 2>&1 & ");
                
            }else{
                $message = "invalid request";
            }
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }


    public function get_profile(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
            'access_token'=> 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);

            $user_data = User::where(['id'=>$user_id])->get()->first();
            $o_data = convert_all_elements_to_string($user_data->toArray());
            $status = "1";
            $message = "profile details fetched succssfully";
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }
    public function update_profile(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
            'access_token'=> 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);

            $user_data = User::find($user_id);
            if($request->first_name){
                $user_data->first_name = $request->first_name;
            }
            if($request->last_name){
                $user_data->last_name = $request->last_name;
            }
            if($request->email){
                $user_data->email = strtolower($request->email);
            }
            if($request->gender){
                $user_data->gender = $request->gender;
            }

            if($request->dob){
                $user_data->dob = date('Y-m-d',strtotime($request->dob));
            }

            if ($request->hasfile('user_image')) {
                $file = $request->file('user_image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $user_data->user_image = $file_name;
            }

            $user_data->name = $user_data->first_name." ".$user_data->last_name;
            $user_data->updated_at = gmdate('Y-m-d H:i:s');
            $user_data->save();

            $user_data = User::where(['id'=>$user_id])->get()->first();
            $o_data = convert_all_elements_to_string($user_data->toArray());
            $status = "1";
            $message = "profile details updated succssfully";

            exec("php " . base_path() . "/artisan update:firebase_node " . $user_data->id . " > /dev/null 2>&1 & ");
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }


    public function rate_booking(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'access_token'=>'required',
            'booking_id'=>'required',
            'overall_rating'=>'required',
            'driver_rating'=>'required',
            'refer_friend_rating'=>'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);
            $booking_id = $request->booking_id;
            $overall_rating = $request->overall_rating;
            $refer_friend_rating = $request->refer_friend_rating;
            $driver_rating = $request->driver_rating;

            $booking = Bookings::find($booking_id);
            if($booking){
                if($booking->booking_status == BOOKING_COMPLETED){
                    $booking->overall_rating = $overall_rating;
                    $booking->refer_friend_rating = $refer_friend_rating;
                    $booking->driver_rating = $driver_rating;
                    $booking->is_rated = 1;
                    $booking->save();

                    $sum_driver_rating = Bookings::where(['driver_id'=>$booking->driver_id,'is_rated'=>1])->sum('driver_rating');
                    $total_ratings     = Bookings::where(['driver_id'=>$booking->driver_id,'is_rated'=>1])->count();
                    $avg = ($sum_driver_rating / $total_ratings);

                    $driver = User::find($booking->driver_id);
                    $driver->avg_rating = $avg;
                    $driver->rated_users = $total_ratings;
                    $driver->updated_at  = gmdate('Y-m-d H:i:s');
                    $driver->save();
                    $status = "1";
                    $message = "Rating completed successfully";
                 }else{
                     $message = "You can rate this booking after completion only";
                 }
            }else{
                $message = "invalid booking id passed";
            }

        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }
}
