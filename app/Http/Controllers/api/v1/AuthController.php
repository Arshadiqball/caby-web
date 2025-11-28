<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TempUsers;
use Validator,DB;

class AuthController extends Controller
{
    //
    public function sign_up(REQUEST $request){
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
                if($user->role == USER_ROLE){
                    $user->user_phone_otp = $otp;
                    
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();
                    //exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
                    $status = "1";
                    $message = "Please verify otp";
                    send_normal_SMS("OTP for verifying your account at ".config('global.site_name')." is ".$otp,$dial_code.$phone );
                }else{
                    $message = "You are not registred as a user";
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
                //$o_data = convert_all_elements_to_string($user->toArray());
                send_normal_SMS("OTP for verifying your account at ".config('global.site_name')." is ".$otp,$dial_code.$phone );
            }
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors,'need_registration'=>(string)$need_registration]);
    }

    public function verify_otp(REQUEST $request){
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
            $user = User::where(['dial_code'=>$dial_code,'phone'=>$phone,'role'=>USER_ROLE])->get();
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

    public function update_basic_details(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            
            'user_id'=> 'required',
            'first_name'    => 'required',
            'last_name'=>'required',
            'email' => 'required'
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
                    
                    $user = new User();
                    $user->first_name = $request->first_name;
                    $user->last_name  = $request->last_name;
                    $user->name       = $user->first_name." ".$user->last_name;
                    $user->dial_code  = $temp_user->dial_code;
                    $user->email      = $request->email;
                    $user->phone      = $temp_user->phone;
                    $user->user_device_token = $temp_user->user_device_token;
                    $user->role       = USER_ROLE;
                    $user->user_code  = config('global.user_prefix').rand(1,20).time();
                    $user->created_at = gmdate('Y-m-d H:i:s');
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();
                    $token = $user->createToken('api_token');
                    $user->access_token = $token->plainTextToken;
                    $user->save();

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
            
        }
        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);
    }


    
}
