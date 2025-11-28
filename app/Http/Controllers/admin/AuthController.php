<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use DB, Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function login()
    {
        //send_email_test("soorajsabu117@gmail.com","hi","test");
        if (Auth::check() && (Auth::user()->role == '1')) {
            //return redirect()->route('admin.dashboard');
        }


        // echo Hash::make('Hello@1985');
        return view('admin.login');
    }
    public function check_login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'],
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
            return response()->json(['success' => false, 'message' => $errorString = implode(",", $validator->messages()->all())]);
        } else {

            // Validate request
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'deleted' => 0, 'role' => ADMIN_ROLE])) {
                if (Auth::check()) {
                    

                    return response()->json(['success' => true, 'message' => "Logged in successfully."]);
                } else {
                    return response()->json(['success' => false, 'message' => "Invalid Credentials!"]);
                }
            }

            return response()->json(['success' => false, 'message' => "Invalid Credentials!"]);
        }
    }
    public function logout()
    {
        session()->pull("user_id");
        Auth::logout();
        return redirect()->route('admin.login');
    }
}
