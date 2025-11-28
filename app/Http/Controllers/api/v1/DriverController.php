<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TempUsers;
use App\Models\VehicleTypes;
use App\Models\VehicleMakes;
use App\Models\VehicleModels;
use App\Models\DriverDetails;
use App\Models\Bookings;
use App\Models\DriverAllotedOrders;
use App\Models\DriverCancelBooking;
use App\Models\WalletHistories;
use App\Models\Settings;
use Validator,DB;

class DriverController extends Controller
{
    //
    public function get_companies(REQUEST $request){
        $status = "1";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $page =$request->page??1;
            $limit = $request->limit??10;
            $offset = ($page - 1 ) * $limit;

            $list = User::where(['role'=>COMPANY_ROLE,'deleted'=>0])->select(['id','name','user_code','email'])->take($limit)->skip($offset)->get();
            if($list->count() > 0){
                $message = "data fetched successfully";
                $o_data['list'] = convert_all_elements_to_string($list->toArray());
            }else{
                $message = "no data to list";
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function get_vehicle_types(REQUEST $request){
        $status = "1";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $page =$request->page??1;
            $limit = $request->limit??10;
            $offset = ($page - 1 ) * $limit;

            $list = VehicleTypes::orderBy('name','asc')->take($limit)->skip($offset)->get();
            if($list->count() > 0){
                $message = "data fetched successfully";
                $o_data['list'] = convert_all_elements_to_string($list->toArray());
            }else{
                $message = "no data to list";
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function get_vehicle_makes(REQUEST $request){
        $status = "1";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $page =$request->page??1;
            $limit = $request->limit??10;
            $offset = ($page - 1 ) * $limit;

            $list = VehicleMakes::orderBy('name','asc')->take($limit)->skip($offset)->get();
            if($list->count() > 0){
                $message = "data fetched successfully";
                $o_data['list'] = convert_all_elements_to_string($list->toArray());
            }else{
                $message = "no data to list";
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function get_vehicle_models(REQUEST $request){
        $status = "1";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'make_id'=>'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $page =$request->page??1;
            $limit = $request->limit??10;
            $offset = ($page - 1 ) * $limit;

            $list = VehicleModels::where(['vehicle_make_id'=>$request->make_id])->orderBy('name','asc')->take($limit)->skip($offset)->get();
            if($list->count() > 0){
                $message = "data fetched successfully";
                $o_data['list'] = convert_all_elements_to_string($list->toArray());
            }else{
                $message = "no data to list";
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function driver_sign_up(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];
        $need_registration = "0";

        $validator = Validator::make($request->all(), [
            
            'dial_code'=> 'required',
            'phone'    => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $dial_code = str_replace("+","",$request->dial_code);
            $phone = ltrim($request->phone,"0");
            $user = User::where(['dial_code'=>$dial_code,'phone'=>$phone])->get();
            $otp = generate_otp();
            
            if($user->count() > 0){
                $user = User::find($user->first()->id);
                if($user->role == DRIVER_ROLE){
                    $user->user_phone_otp = $otp;
                    
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();
                    //exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
                    $status = "1";
                    $message = "Please verify otp";
                    send_normal_SMS("OTP for verifying your account at ".config('global.site_name')." is ".$otp,$dial_code.$phone );
                }else{
                    $message = "You are not registred as a driver";
                }
            }else{
                $need_registration = "1";
                $temp_user = TempUsers::where(['dial_code'=>$dial_code,'phone'=>$phone])->get();
                if($temp_user->count() > 0){
                    $user = TempUsers::find($temp_user->first()->id);
                }else{
                    $user = new TempUsers();
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                }
                
                $user->dial_code = $dial_code;
                $user->phone  = $phone;
                $user->user_phone_otp = $otp;
                
                $user->save();
                $status = "1";
                $message = "Please verify otp";
                send_normal_SMS("OTP for verifying your account at ".config('global.site_name')." is ".$otp,$dial_code.$phone );
                //$o_data = convert_all_elements_to_string($user->toArray());
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors,'need_registration'=>(string)$need_registration]);
    }

    public function driver_verify_otp(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];
        $need_registration = "0";

        $validator = Validator::make($request->all(), [
            
            'dial_code'=> 'required',
            'phone'    => 'required',
            'user_device_token'=>'required',
            'otp' => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $dial_code = str_replace("+","",$request->dial_code);
            $phone = ltrim($request->phone,"0");
            $user = User::where(['dial_code'=>$dial_code,'phone'=>$phone,'role'=>DRIVER_ROLE])->get();
            if($user->count() > 0){
                $user =  $user->first();
                if($user->user_phone_otp == $request->otp){
                    $user = User::find($user->id);
                    $user->user_phone_otp = '';
                    $user->user_device_token = $request->user_device_token;
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();
                    $token = $user->createToken('api_token');
                    $user->access_token = $token->plainTextToken;
                    $user->save();
                    exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
                    $status = "1";
                    $message = "Loged in successfully";
                    $user = User::find($user->id);
                    $o_data = convert_all_elements_to_string($user->toArray());
                }else{
                    $message = "otp does not match";
                }
                
            }else{
                
                $temp_user = TempUsers::where(['dial_code'=>$dial_code,'phone'=>$phone])->get();
                if($temp_user->count() > 0){
                    $temp_user = $temp_user->first(); 
                    if($temp_user->user_phone_otp == $request->otp ){
                        $user = TempUsers::find($temp_user->id);
                        $user->user_phone_otp = '';
                        $user->user_device_token = $request->user_device_token;
                        $user->save();
                        $need_registration = "1";
                        $status = "1";
                        $message = "Otp verfied successfully please update your basic details";
                        $o_data = convert_all_elements_to_string($user->toArray());
                    }else{
                        $message = "otp does not match";
                    }
                }else{
                   $message = "invalid request";
                }
                
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors,'need_registration'=>(string)$need_registration]);
    }

    public function driver_update_basic_details(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
            'user_id'=> 'required',
            'first_name'    => 'required',
            'last_name'=>'required',
            'email' => 'required',
            'user_image' => 'required|mimes:jpg,jpeg,png',
            'gender' => 'required',
            'dob' => 'required',
            'company_id' => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $email = $request->email;
            $user = User::where(['email'=>$email])->get();
            if($user->count() > 0){
                $message = "Email id is already registred with us";
                
            }else{
                
                $temp_user = TempUsers::where(['id'=>$request->user_id])->get();
                if($temp_user->count() > 0){
                    $temp_user = $temp_user->first(); 
                    
                    $user = TempUsers::find($temp_user->id);
                    $user->first_name = $request->first_name;
                    $user->last_name  = $request->last_name;
                    $user->name       = $user->first_name." ".$user->last_name;
                    
                    $user->email      = $request->email;
                    $user->user_device_token = $temp_user->user_device_token;
                    $user->role       = DRIVER_ROLE;
                    $user->company_id = $request->company_id;
                    $user->gender     = $request->gender;
                    if($request->dob){
                        $user->dob = date('Y-m-d',strtotime($request->dob));
                    }
                    if ($request->hasfile('user_image')) {
                        $file = $request->file('user_image');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                        $user->user_image = $file_name;
                    }
                    $user->user_code  = config('global.driver_prefix').rand(1,20).time();
                    $user->created_at = gmdate('Y-m-d H:i:s');
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();

                    $user = TempUsers::find($user->id);
                    $o_data =  convert_all_elements_to_string($user->toArray());
                    $status = "1";
                    $message = "Personal details updated successfully";
                }else{
                   $message = "invalid user id";
                }
                
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function driver_update_vechicle_details(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
            'user_id'=> 'required',
            'vehicle_front_view' => 'required|mimes:jpg,jpeg,png',
            'vehicle_back_view' => 'required|mimes:jpg,jpeg,png',
            'vehicle_type_id' => 'required',
            'vehicle_model_id' => 'required',
            'vehicle_make_id' => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            
                $temp_user = TempUsers::where(['id'=>$request->user_id])->get();
                if($temp_user->count() > 0){
                    $temp_user = $temp_user->first(); 
                    
                    $user = TempUsers::find($temp_user->id);
                    $user->vehicle_type_id = $request->vehicle_type_id;
                    $user->vehicle_model_id  = $request->vehicle_model_id;
                    $user->vechicle_make_id  = $request->vehicle_make_id;
                    
                    if ($request->hasfile('vehicle_front_view')) {
                        $file = $request->file('vehicle_front_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $user->vehicle_front_view = $file_name;
                    }
                    if ($request->hasfile('vehicle_back_view')) {
                        $file = $request->file('vehicle_back_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $user->vehicle_back_view = $file_name;
                    }
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();

                    $user = TempUsers::find($user->id);
                    $o_data =  convert_all_elements_to_string($user->toArray());
                    $status = "1";
                    $message = "Personal details updated successfully";
                }else{
                   $message = "invalid user id";
                }
                
            
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function driver_update_document_details(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
            'user_id'=> 'required',
            'driving_licence_front_view' => 'required|mimes:jpg,jpeg,png',
            'driving_licence_back_view' => 'required|mimes:jpg,jpeg,png',
            'driving_licence_number' => 'required',
            'driving_licence_expiry_date' => 'required',

            'rta_permit_front_view' => 'required|mimes:jpg,jpeg,png',
            'rta_permit_back_view' => 'required|mimes:jpg,jpeg,png',
            'rta_permit_number' => 'required',
            'rta_permit_expiry_date' => 'required',

            'emirates_id_front_view' => 'required|mimes:jpg,jpeg,png',
            'emirates_id_back_view' => 'required|mimes:jpg,jpeg,png',
            'emirates_id_number' => 'required',
            'emirates_id_expiry_date' => 'required',

            'ownership_certifcate_front_view' => 'required|mimes:jpg,jpeg,png',
            'ownership_certifcate_back_view' => 'required|mimes:jpg,jpeg,png',
            'ownership_certifcate_number' => 'required',
            'ownership_certifcate_expiry_date' => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            
                $temp_user = TempUsers::where(['id'=>$request->user_id])->get();
                if($temp_user->count() > 0){
                    $temp_user = $temp_user->first(); 
                    
                    $user = new User();
                    $user->first_name = $temp_user->first_name;
                    $user->last_name  = $temp_user->last_name;
                    $user->user_image  = $temp_user->user_image;
                    $user->name       = $user->first_name." ".$user->last_name;
                    $user->dial_code  = $temp_user->dial_code;
                    $user->email      = $temp_user->email;
                    $user->phone      = $temp_user->phone;
                    $user->user_device_token = $temp_user->user_device_token;
                    $user->role       = $temp_user->role;
                    $user->user_code  = $temp_user->user_code;

                    


                    $user->created_at = gmdate('Y-m-d H:i:s');
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();
                    $token = $user->createToken('api_token');
                    $user->access_token = $token->plainTextToken;
                    $user->save();

                    $driver_details   =  new DriverDetails();
                    $driver_details->vehicle_type_id = $temp_user->vehicle_type_id;
                    $driver_details->vehicle_model_id  = $temp_user->vehicle_model_id;
                    $driver_details->vechicle_make_id  = $temp_user->vechicle_make_id;
                    $driver_details->vehicle_front_view = $temp_user->vehicle_front_view;
                    $driver_details->vehicle_back_view = $temp_user->vehicle_back_view;

                    if ($request->hasfile('driving_licence_front_view')) {
                        $file = $request->file('driving_licence_front_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->driving_licence_front_view = $file_name;
                    }
                    if ($request->hasfile('driving_licence_back_view')) {
                        $file = $request->file('driving_licence_back_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->driving_licence_back_view = $file_name;
                    }

                    $driver_details->driving_licence_number = $request->driving_licence_number;
                    if($request->driving_licence_expiry_date){
                        $driver_details->driving_licence_expiry_date = date('Y-m-d',strtotime($request->driving_licence_expiry_date));
                    }


                    if ($request->hasfile('rta_permit_front_view')) {
                        $file = $request->file('rta_permit_front_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->rta_permit_front_view = $file_name;
                    }
                    if ($request->hasfile('rta_permit_back_view')) {
                        $file = $request->file('rta_permit_back_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->rta_permit_back_view = $file_name;
                    }

                    $driver_details->rta_permit_number = $request->rta_permit_number;
                    if($request->rta_permit_expiry_date){
                        $driver_details->rta_permit_expiry_date = date('Y-m-d',strtotime($request->rta_permit_expiry_date));
                    }

                    if ($request->hasfile('emirates_id_front_view')) {
                        $file = $request->file('emirates_id_front_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->emirates_id_front_view = $file_name;
                    }
                    if ($request->hasfile('emirates_id_back_view')) {
                        $file = $request->file('emirates_id_back_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->emirates_id_back_view = $file_name;
                    }

                    $driver_details->emirates_id_number = $request->emirates_id_number;
                    if($request->emirates_id_expiry_date){
                        $driver_details->emirates_id_expiry_date = date('Y-m-d',strtotime($request->emirates_id_expiry_date));
                    }

                    if ($request->hasfile('ownership_certifcate_front_view')) {
                        $file = $request->file('ownership_certifcate_front_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->ownership_certifcate_front_view = $file_name;
                    }
                    if ($request->hasfile('ownership_certifcate_back_view')) {
                        $file = $request->file('ownership_certifcate_back_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->ownership_certifcate_back_view = $file_name;
                    }

                    $driver_details->ownership_certifcate_number = $request->ownership_certifcate_number;
                    if($request->ownership_certifcate_expiry_date){
                        $driver_details->ownership_certifcate_expiry_date = date('Y-m-d',strtotime($request->ownership_certifcate_expiry_date));
                    }
                    $driver_details->user_id = $user->id;
                    $driver_details->created_at = gmdate('Y-m-d H:i:s');
                    $driver_details->updated_at = gmdate('Y-m-d H:i:s');
                    $driver_details->save();
                    $user = User::find($user->id);
                    $o_data =  convert_all_elements_to_string($user->toArray());
                    $status = "1";
                    $message = "Registration completed successfully";
                    exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
                    TempUsers::where(['id'=>$request->user_id])->delete();
                }else{
                   $message = "invalid user id";
                }
                
            
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function accept_booking(REQUEST $request){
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
                if($booking->booking_status == BOOKING_STATUS_PENDING){
                    $item = Bookings::find($booking->id);
                    $item->driver_id = $user_id;
                    $item->booking_status = BOOKING_CABY_ON_THE_WAY;
                    $item->updated_at = gmdate('Y-m-d H:i:s');
                    $item->save();
                    $status = "1";
                    $message = "booking accepted successfully";
                    exec("php " . base_path() . "/artisan app:send-booking-notification-to-user " . $item->id . " > /dev/null 2>&1 & ");

                    DriverAllotedOrders::where(['order_id'=>$booking_id,'driver_id'=>$user_id])->update(['order_status'=>config('global.driver_alloted_order_status_accepted')]);
                }else{
                    $message = "Booking already processed";
                }
            }else{
                $message = "invalid booking id";
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }
    public function reached_pickup_point(REQUEST $request){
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
                if($booking->booking_status == BOOKING_CABY_ON_THE_WAY && $booking->driver_id == $user_id){
                    $item = Bookings::find($booking->id);
                    $item->booking_status = BOOKING_CABY_ARRIVED_ON_PICKUP_POINT;
                    $item->updated_at = gmdate('Y-m-d H:i:s');
                    $item->save();
                    $status = "1";
                    $message = "reached pickup point";
                    exec("php " . base_path() . "/artisan app:send-booking-notification-to-user " . $item->id . " > /dev/null 2>&1 & ");
                }else{
                    $message = "Booking already processed";
                }
            }else{
                $message = "invalid booking id";
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function start_jurney(REQUEST $request){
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
                if($booking->booking_status == BOOKING_CABY_ARRIVED_ON_PICKUP_POINT && $booking->driver_id == $user_id){
                    $item = Bookings::find($booking->id);
                    $item->booking_status = BOOKING_CABY_STARTED_JURNEY;
                    $item->updated_at = gmdate('Y-m-d H:i:s');
                    $item->save();
                    $status = "1";
                    $message = "reached pickup point";
                    exec("php " . base_path() . "/artisan app:send-booking-notification-to-user " . $item->id . " > /dev/null 2>&1 & ");
                }else{
                    $message = "Booking already processed";
                }
            }else{
                $message = "invalid booking id";
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function complete_jurney(REQUEST $request){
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
                if($booking->booking_status == BOOKING_CABY_STARTED_JURNEY && $booking->driver_id == $user_id){
                    $item = Bookings::find($booking->id);
                    $item->booking_status = BOOKING_COMPLETED;
                    $item->updated_at = gmdate('Y-m-d H:i:s');
                    $item->save();

                    $driver_order = DriverAllotedOrders::where(['order_id'=>$booking->id,'driver_id'=>$user_id])->get()->first();
                    if($driver_order){
                        $allote = DriverAllotedOrders::find($driver_order->id);
                        $allote->order_status = config('global.driver_alloted_order_status_completed');
                        $allote->updated_at = gmdate('Y-m-d H:i:s');
                        $allote->save();
                    }
                    $status = "1";
                    $message = "Jurney completed successfully";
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


    public function driver_get_bookings(REQUEST $request){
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
            $date   = $request->date;
            if($date){
                $date = date('Y-m-d',strtotime($date));
            }
            $list = Bookings::with(['user','driver','driver.driver_details'])
            ->where(['driver_id'=>$user_id]);
            if($request->booking_status){
                $status_list = explode(",",$request->booking_status);
                $list=$list->whereIn('booking_status',$status_list);
            }
            if($date){
                $list = $list->whereDate('needed_date','=',$date);
            }
            $list = $list->take($limit)->skip($offset)
            ->orderBy('id','desc')
            ->get();
            if($list->count() > 0){
                $list = $list->toArray();
                
                foreach($list as $k=>$v){
                    $list[$k]['booking_status_text'] = booking_status_driver_text($v['booking_status']);
                    if(empty($v['driver'])){
                        $list[$k]['driver'] = (object)[];
                    }
                }
                $status = "1";
                $message = "data fetched";
                $o_data['list'] = convert_all_elements_to_string($list);
            }else{
                $message = "no data to list";
            }
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function driver_get_booking_details(REQUEST $request){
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
            $current_latitude = $request->current_latitude;
            $current_longitude = $request->current_longitude;
            $page = $request->page??1;
            $limit = $request->limit??10;
            $offset = ($page - 1) * $limit;
            $list = Bookings::with(['user','driver','driver.driver_details','driver.driver_details.vehicleType','driver.driver_details.vehicleMake','driver.driver_details.vehicleModel','vehicle_type'])
            ->where(['id'=>$request->booking_id]);
            $list = $list->orderBy('id','desc')
            ->get();
            if($list->count() > 0){
                $list = $list->first();
                $list->booking_status_text = booking_status_driver_text($list->booking_status);

                $distance_data = GetDrivingDistance($list->pickup_latitude,$current_latitude,$list->pickup_longitude,$current_longitude);
                $list->driver_to_pickup_km = $distance_data['km']??'';
                $list->driver_to_pickup_time = $distance_data['time']??'';

                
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

    public function hide_unhide_profile(REQUEST $request){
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
                $user = User::find($user_id);
                $user->hide_profile = !$user->hide_profile;
                $user->updated_at = gmdate('Y-m-d H:i:s');
                $user->save();
                $status = "1";
                $message = ($user->hide_profile == 1)?"Profile hidden successfully":"Profile activated successfully";          
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function get_driver_profile(REQUEST $request){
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

            $user_data = User::with(['driver_details','driver_details.vehicleType','driver_details.vehicleMake','driver_details.vehicleModel'])->where(['id'=>$user_id])->get()->first();
            $new_order = Bookings::where(['driver_id'=>0])->whereIn('id',DriverAllotedOrders::where(['order_status' => config('global.driver_alloted_order_status_pending'),'driver_id'=>$user_id])->select('order_id'))->get()->first();
            $user_data->new_order_id = "0";
            if($new_order){
                $user_data->new_order_id = (string)$new_order->id??0;
            }
            
            $o_data = convert_all_elements_to_string($user_data->toArray());
            $status = "1";
            $message = "profile details fetched succssfully";
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }


    public function driver_profile_update_basic_details(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
            'access_token'=> 'required',
            'first_name'    => 'required',
            'last_name'=>'required',
            'email'=>'required',
            'user_image' => 'mimes:jpg,jpeg,png',
            'gender' => 'required',
            'dob' => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);
            $email = strtolower($request->email);
            $user = User::where(['email'=>$email])->where('id','!=',$user_id)->get();
            if($user->count() > 0){
                $message = "Email id is already registred with us";
                
            }else{
                
               
                    $user = User::find($user_id);
                    $user->first_name = $request->first_name;
                    $user->last_name  = $request->last_name;
                    $user->name       = $user->first_name." ".$user->last_name;
                    $user->email      = $email;
                    
                    if($request->company_id){
                        $user->company_id = $request->company_id;
                    }
                    
                    $user->gender     = $request->gender;
                    if($request->dob){
                        $user->dob = date('Y-m-d',strtotime($request->dob));
                    }
                    if ($request->hasfile('user_image')) {
                        $file = $request->file('user_image');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                        $user->user_image = $file_name;
                    }
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();

                    $user = User::with(['driver_details','driver_details.vehicleType','driver_details.vehicleMake','driver_details.vehicleModel'])->where(['id'=>$user_id])->get()->first();
                    $o_data =  convert_all_elements_to_string($user->toArray());
                    $status = "1";
                    $message = "Personal details updated successfully";
                    exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
                
                
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function driver_profile_update_vechicle_details(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
            'access_token'=> 'required',
            'vehicle_front_view' => 'mimes:jpg,jpeg,png',
            'vehicle_back_view' => 'mimes:jpg,jpeg,png',
            'vehicle_type_id' => 'required',
            'vehicle_model_id' => 'required',
            'vehicle_make_id' => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
                $user_id = validateAccesToken($request->access_token);
                $driver_details = DriverDetails::where(['user_id'=>$user_id])->get()->first();
                if($driver_details){
                    $user = DriverDetails::find($driver_details->id);
                    $user->vehicle_type_id = $request->vehicle_type_id;
                    $user->vehicle_model_id  = $request->vehicle_model_id;
                    $user->vechicle_make_id  = $request->vehicle_make_id;
                    
                    if ($request->hasfile('vehicle_front_view')) {
                        $file = $request->file('vehicle_front_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $user->vehicle_front_view = $file_name;
                    }
                    if ($request->hasfile('vehicle_back_view')) {
                        $file = $request->file('vehicle_back_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $user->vehicle_back_view = $file_name;
                    }
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();

                    $user = User::with(['driver_details','driver_details.vehicleType','driver_details.vehicleMake','driver_details.vehicleModel'])->where(['id'=>$user_id])->get()->first();
                    $o_data =  convert_all_elements_to_string($user->toArray());
                    $status = "1";
                    $message = "Personal details updated successfully";
                
                }else{
                    $message = "invalid request";
                }
            
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function driver_profile_update_document_details(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
            'access_token'=> 'required',
            'driving_licence_front_view' => 'required|mimes:jpg,jpeg,png',
            'driving_licence_back_view' => 'required|mimes:jpg,jpeg,png',
            'driving_licence_number' => 'required',
            'driving_licence_expiry_date' => 'required',

            'rta_permit_front_view' => 'required|mimes:jpg,jpeg,png',
            'rta_permit_back_view' => 'required|mimes:jpg,jpeg,png',
            'rta_permit_number' => 'required',
            'rta_permit_expiry_date' => 'required',

            'emirates_id_front_view' => 'required|mimes:jpg,jpeg,png',
            'emirates_id_back_view' => 'required|mimes:jpg,jpeg,png',
            'emirates_id_number' => 'required',
            'emirates_id_expiry_date' => 'required',

            'ownership_certifcate_front_view' => 'required|mimes:jpg,jpeg,png',
            'ownership_certifcate_back_view' => 'required|mimes:jpg,jpeg,png',
            'ownership_certifcate_number' => 'required',
            'ownership_certifcate_expiry_date' => 'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            
                $user_id = validateAccesToken($request->access_token);
                $driver_details = DriverDetails::where(['user_id'=>$user_id])->get()->first();
                if($driver_details){ 
                    
                    

                    $driver_details   =  DriverDetails::find($driver_details->id);
                    

                    if ($request->hasfile('driving_licence_front_view')) {
                        $file = $request->file('driving_licence_front_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->driving_licence_front_view = $file_name;
                    }
                    if ($request->hasfile('driving_licence_back_view')) {
                        $file = $request->file('driving_licence_back_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->driving_licence_back_view = $file_name;
                    }

                    $driver_details->driving_licence_number = $request->driving_licence_number;
                    if($request->driving_licence_expiry_date){
                        $driver_details->driving_licence_expiry_date = date('Y-m-d',strtotime($request->driving_licence_expiry_date));
                    }


                    if ($request->hasfile('rta_permit_front_view')) {
                        $file = $request->file('rta_permit_front_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->rta_permit_front_view = $file_name;
                    }
                    if ($request->hasfile('rta_permit_back_view')) {
                        $file = $request->file('rta_permit_back_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->rta_permit_back_view = $file_name;
                    }

                    $driver_details->rta_permit_number = $request->rta_permit_number;
                    if($request->rta_permit_expiry_date){
                        $driver_details->rta_permit_expiry_date = date('Y-m-d',strtotime($request->rta_permit_expiry_date));
                    }

                    if ($request->hasfile('emirates_id_front_view')) {
                        $file = $request->file('emirates_id_front_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->emirates_id_front_view = $file_name;
                    }
                    if ($request->hasfile('emirates_id_back_view')) {
                        $file = $request->file('emirates_id_back_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->emirates_id_back_view = $file_name;
                    }

                    $driver_details->emirates_id_number = $request->emirates_id_number;
                    if($request->emirates_id_expiry_date){
                        $driver_details->emirates_id_expiry_date = date('Y-m-d',strtotime($request->emirates_id_expiry_date));
                    }

                    if ($request->hasfile('ownership_certifcate_front_view')) {
                        $file = $request->file('ownership_certifcate_front_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->ownership_certifcate_front_view = $file_name;
                    }
                    if ($request->hasfile('ownership_certifcate_back_view')) {
                        $file = $request->file('ownership_certifcate_back_view');
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        $driver_details->ownership_certifcate_back_view = $file_name;
                    }

                    $driver_details->ownership_certifcate_number = $request->ownership_certifcate_number;
                    if($request->ownership_certifcate_expiry_date){
                        $driver_details->ownership_certifcate_expiry_date = date('Y-m-d',strtotime($request->ownership_certifcate_expiry_date));
                    }
                    
                    $driver_details->updated_at = gmdate('Y-m-d H:i:s');
                    $driver_details->save();
                    $user = User::with(['driver_details','driver_details.vehicleType','driver_details.vehicleMake','driver_details.vehicleModel'])->where(['id'=>$user_id])->get()->first();
                    $o_data =  convert_all_elements_to_string($user->toArray());
                    $status = "1";
                    $message = "Documents updated successfully";
                    exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
                }else{
                   $message = "invalid request";
                }
                
            
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }


    public function rate_rider(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'access_token'=>'required',
            'booking_id'=>'required',
            'rider_rating'=>'required',
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $user_id = validateAccesToken($request->access_token);
            $booking_id = $request->booking_id;
            $rider_rating = $request->rider_rating;

            $booking = Bookings::find($booking_id);
            if($booking){
                if($booking->booking_status == BOOKING_COMPLETED){
                    if($booking->driver_id == $user_id){
                        $booking->rider_rating = $rider_rating;
                        $booking->is_rider_rated = 1;
                        $booking->save();

                        $sum_driver_rating = Bookings::where(['user_id'=>$booking->user_id,'is_rider_rated'=>1])->sum('rider_rating');
                        $total_ratings     = Bookings::where(['user_id'=>$booking->user_id,'is_rider_rated'=>1])->count();
                        $avg = ($sum_driver_rating / $total_ratings);

                        $driver = User::find($booking->user_id);
                        $driver->avg_rating = $avg;
                        $driver->rated_users = $total_ratings;
                        $driver->updated_at  = gmdate('Y-m-d H:i:s');
                        $driver->save();
                        $status = "1";
                        $message = "Rating completed successfully";
                    }else{
                        $message = "Its not your ride to rate";
                    }
                 }else{
                     $message = "You can rate this booking after completion only";
                 }
            }else{
                $message = "invalid booking id passed";
            }

        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function driver_cancel_booking(REQUEST $request){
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
                if( $booking->driver_id == $user_id){
                    $item = Bookings::find($booking->id);
                    $item->booking_status = BOOKING_DRIVER_CANCELLED;
                    $item->cancell_title  = $request->cancell_title;
                    $item->cancell_reason = $request->cancell_reason;
                    $item->updated_at = gmdate('Y-m-d H:i:s');
                    $item->save();

                    $driver_cancel = new DriverCancelBooking();
                    $driver_cancel->booking_id = $booking_id;
                    $driver_cancel->driver_id = $user_id;
                    $driver_cancel->reason_title = $request->cancell_title;
                    $driver_cancel->reason       = $request->cancell_reason;
                    $driver_cancel->updated_at = gmdate('Y-m-d H:i:s');
                    $driver_cancel->created_at = gmdate('Y-m-d H:i:s');
                    $driver_cancel->save();

                    $driver_order = DriverAllotedOrders::where(['order_id'=>$booking->id,'driver_id'=>$booking->driver_id])->get()->first();
                    if($driver_order){
                        $allote = DriverAllotedOrders::find($driver_order->id);
                        $allote->order_status = config('global.driver_alloted_order_status_completed');
                        $allote->updated_at = gmdate('Y-m-d H:i:s');
                        $allote->save();
                    }

                    $status = "1";
                    $message = "Booking cancelled successfully";
                    if($booking->payment_type != PAYMENT_TYPE_CASH){
                        $user = User::find($user_id);
                        $user->wallet_amount = $user->wallet_amount + ($item->wallet_amount_used + $item->amount_to_pay);
                        $user->save();

                        $wallet = new WalletHistories();
                        $wallet->user_id = $user_id;
                        $wallet->pay_type = 'credit';
                        $wallet->amount = ($item->wallet_amount_used + $item->amount_to_pay);
                        $wallet->remark = "cancellation refund for the booking #".$item->booking_code;
                        $wallet->created_at = gmdate('Y-m-d H:i:s');
                        $wallet->updated_at = gmdate('Y-m-d H:i:s');
                        $wallet->save();
                    }
                    exec("php " . base_path() . "/artisan app:send-booking-notification-to-user " . $item->id . " > /dev/null 2>&1 & ");
                }else{
                    $message = "its not your booking";
                }
            }else{
                $message = "invalid booking id";
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }


    public function todays_summary(REQUEST $request){
        $status = "0";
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
            $settings = Settings::get()->first();
            $target_order_count = $settings->target_order_count??0;
            $target_order_complete_amount = $settings->target_order_complete_amount??0;
            
            $todays_completed_count = Bookings::whereDate('needed_date','=',date('Y-m-d'))->where(['driver_id'=>$user_id,'booking_status'=>BOOKING_COMPLETED])->get()->count();

            $o_data['target_order_count'] = (string)$target_order_count;
            $o_data['target_order_complete_amount'] = (string)$target_order_complete_amount;
            $o_data['todays_completed_count'] = (string)$todays_completed_count;
            $o_data['active_hours'] = "0";
            $o_data['driving_hours'] = "0";
            $o_data['distance_driven'] = "0";
            $status = "1";
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    public function wallet_history_list(REQUEST $request){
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
            $user_data = User::where(['id'=>$user_id])->select(['wallet_amount','name','email','user_image'])->get()->first();
            $o_data['data'] = convert_all_elements_to_string($user_data->toArray());
            $page = $request->page??1;
            $limit = $request->limit??10;
            $offset = ($page -1 ) * $limit;
            $from_date = $request->from_date;
            $to_date = $request->to_date;
            $list= WalletHistories::where(['user_id'=>$user_id]);
            if($from_date){
                $list = $list->whereDate('created_at','>=',date('Y-m-d',strtotime($from_date)));
            }
            if($to_date){
                $list = $list->whereDate('created_at','<=',date('Y-m-d',strtotime($to_date)));
            }
            $list = $list->orderBy('id','desc')->take($limit)->skip($offset)->get();
            if($list->count() > 0){
                $o_data['list'] = convert_all_elements_to_string($list->toArray());
                
                $message = "data fetched successfully";
            }else{
                $message = "no data to show";
            }
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }

    
}
