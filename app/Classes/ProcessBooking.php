<?php
namespace App\Classes;
use App\Models\User;
use App\Models\VehicleTypes;
use App\Models\LocationSuggestions;
use App\Models\Rates;
use App\Models\Discounts;
use App\Models\CouponUsage;
use App\Models\PolgonModel;

class ProcessBooking{
    public $pickup_latitude='';
    public $pickup_longitude='';
    public $pickup_location_name='';
    public $dropoff_latitude='';
    public $dropoff_longitude='';
    public $dropoff_location_name='';
    public $need_time='';
    public $vehicle_type_id = 0;
    public $checkout_status = "0";
    public $checkout_message = '';
    public $user_id = 0;
    public $wallet_amount = 0;
    public $payment_type;
    public $amount_to_pay=0;
    public $wallet_amount_used = 0;
    public $use_wallet_payment = 0;
    public $user;
    public $coupon_code = '';
    public $coupon_applied_status = "0";
    public $coupon_message = '';
    public $coupon_discount = 0;
    public $coupon_id = 0;
    public $sur_charge=0;

    public function checkout(){
        $o_data = [];
        $this->user = User::find($this->user_id);
        $this->wallet_amount  = $this->user->wallet_amount??0;
        $rates = Rates::where('start_time','<=',$this->need_time)->where('end_time','>=',$this->need_time)->where(['vehicle_type_id'=>$this->vehicle_type_id,'status'=>1])->orderBy('id','desc')->get();
            if($rates->count() > 0){
                $rates = $rates->first();
                $data = [
                    'pickup_latitude'       =>  $this->pickup_latitude,
                    'pickup_longitude'      =>  $this->pickup_longitude,
                    'pickup_location_name'  =>  $this->pickup_location_name,
                    'dropoff_latitude'      =>  $this->dropoff_latitude,
                    'dropoff_longitude'     =>  $this->dropoff_longitude,
                    'dropoff_location_name' =>  $this->dropoff_location_name
                ];
                //   $lat = round(25.205000000, 6);
            // $lng = round(55.243000000, 6);
            
            // $polygon = DB::table('polgon_models')
            //     ->select(DB::raw("ST_Within(ST_SetSRID(ST_Point($lng, $lat), 4326), ST_SetSRID(polygon_coordinates_enc, 4326)) as is_inside"))
            //     ->where('status', 1)->orderBy('id','desc')  // Ensure you're checking only polygons with status = 1
            //     ->first();
            
            // if ($polygon && $polygon->is_inside) {
            //     // The point is inside the polygon
            //     echo "Point is inside the polygon!";
            // } else {
            //     // The point is outside the polygon
            //     echo "Point is outside the polygon!";
            // }
                

                $selected_vehicle_type_data = VehicleTypes::where(['id'=>$this->vehicle_type_id])->get()->first();

                $data['selected_vehicle_type_data'] = convert_all_elements_to_string($selected_vehicle_type_data->toArray());

                $distance_data = GetDrivingDistance($this->pickup_latitude,$this->dropoff_latitude,$this->pickup_longitude,$this->dropoff_longitude);


                $base_fare  = $rates->base_fare;
                $caby_commission = $rates->commission;
                $waiting_charge_per_min	 = $rates->waiting_charge_per_min;
                $rta_commssion = $rates->rta_commission;
                $rate_per_km = $rates->rate_per_km;

                $total_km_charge  = $distance_data['km'] * $rate_per_km;

                $total_charge     = $base_fare + $total_km_charge + $rta_commssion;

                $data['base_fare']  = (string)$base_fare;
                $data['waiting_charge_per_min']  = (string)$waiting_charge_per_min;
                $data['caby_commission']  = (string)$caby_commission;
                $data['rta_commssion']  = (string)$rta_commssion;
                $data['rate_per_km']  = (string)$rate_per_km;
                $data['total_km_charge']  = (string)$total_km_charge;
                $data['total_charge']  = (string)$total_charge;

                $data['max_total_charge']  = (string)( $total_charge + 150 );
                $data['currency_code'] = config('global.default_currency_code');
                $this->amount_to_pay  = $total_charge;

                if($this->coupon_code != ''){
                    $coupon = Discounts::where(['vehicle_type_id'=>$this->vehicle_type_id,'coupon_code'=>$this->coupon_code])->whereDate('start_date','<=',date('Y-m-d'))->whereDate('end_date','>=',date('Y-m-d'))->get();
                    if($coupon->count() > 0){
                        $coupon = $coupon->first();
                        //cehck usage limit
                        $check_usage_limit = CouponUsage::where(['coupon_id'=>$coupon->id])->get();
                        if($check_usage_limit->count() >= $coupon->limit){
                            $this->coupon_message = 'Coupon usage limit exceeded';
                        }else{
                            $check_usage_limit_per_day = CouponUsage::where(['coupon_id'=>$coupon->id])->whereDate('created_at','=',date('Y-m-d'))->get();
                            if($check_usage_limit->count() >= $coupon->daily_limit){
                                $this->coupon_message = 'Coupon usage limit exceeded';
                            }else{
                                $check_usage_limit_per_person = CouponUsage::where(['coupon_id'=>$coupon->id,'user_id'=>$this->user_id])->get();
                                if($check_usage_limit->count() >= $coupon->per_person){
                                    $this->coupon_message = 'Coupon usage limit exceeded for you';
                                }else{
                                    $this->coupon_id = $coupon->id;
                                    if($coupon->discount_type_id == 1){
                                        //free ride
                                        $this->coupon_discount = $this->amount_to_pay;
                                        $this->amount_to_pay  = 0;
                                        $this->coupon_applied_status = "1";
                                    }else if($coupon->discount_type_id == 2){
                                        //percentage discount
                                        $percentage = $coupon->value;
                                        $this->coupon_discount = ( $this->amount_to_pay * $percentage) / 100;
                                        if($this->coupon_discount > $this->amount_to_pay){
                                            $this->coupon_discount = $this->amount_to_pay;
                                        }
                                        $this->amount_to_pay  =  $this->amount_to_pay  - $this->coupon_discount;
                                        $this->coupon_applied_status = "1";
                                    }else if($coupon->discount_type_id == 3){
                                        //fixed  amount discount
                                        $this->coupon_discount = $coupon->value;

                                        if($this->coupon_discount > $this->amount_to_pay){
                                            $this->coupon_discount = $this->amount_to_pay;
                                        }
                                        $this->amount_to_pay  =  $this->amount_to_pay  - $this->coupon_discount;
                                        $this->coupon_applied_status = "1";
                                    }
                                }
                            }
                        }
                        
                    }else{
                        $this->coupon_message = 'invalid coupon code provided';
                    }
                }

                if($this->use_wallet_payment == 1){
                    if($this->wallet_amount >= $this->amount_to_pay){
                        $this->wallet_amount_used = $this->amount_to_pay;
                        $this->amount_to_pay = 0;
                    }else{
                        $this->wallet_amount_used = $this->wallet_amount;
                        $this->amount_to_pay = ( $this->amount_to_pay - $this->wallet_amount );
                    }
                }

                
                $data['amount_to_pay']  = (string) $this->amount_to_pay;
                $data['wallet_amount_used']  = (string) $this->wallet_amount_used;
                $data['coupon_applied_status'] = (string)$this->coupon_applied_status;
                $data['coupon_message'] = (string)$this->coupon_message;
                $data['coupon_id'] = (string)$this->coupon_id;
                $data['coupon_code'] = (string)$this->coupon_code;
                $data['coupon_discount'] = (string)$this->coupon_discount;


                $o_data = $data;
                $o_data['distance_data']=$distance_data;
                
                $o_data['rates']  = convert_all_elements_to_string($rates->toArray());
                $this->checkout_status = "1";
            }else{
                $this->checkout_message = "No rates avaialbel for this vehicle type";
            }
        return (object)$o_data;
    }
}