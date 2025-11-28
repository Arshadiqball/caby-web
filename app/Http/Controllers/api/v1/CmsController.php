<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pages;
use Validator;

class CmsController extends Controller
{
    //

    public function get_page(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $validator = Validator::make($request->all(), [
            'page_id'=>'required'
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Kindly fill all the mandatory fields";
            $errors = $validator->messages();
            
        }else{
            $page_id = $request->page_id;
            $page         = Pages::where(["identifier"=>$page_id,'status'=>1])->get();
            if($page->count() > 0){
                $o_data = convert_all_elements_to_string($page->first()->toArray());
                $status = "1";
                $message ="suuccess";
            }else{
                $message = "no data found";
            }
        }


        return response()->json(['status' => $status, 'message' => $message,'oData'=>(object)$o_data,'errors'=>(object)$errors]);

    }
}
