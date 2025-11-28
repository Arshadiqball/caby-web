<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountTypes;
use App\Models\VehicleTypes;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use App\Models\Discounts;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DiscountsController extends Controller
{
    public function index(){

        $page_heading = "General Discounts";
        return view('admin.discounts.list',compact('page_heading'));

    }

    public function create($id = null){
        $page_heading     = "General Discounts";
        $title            = "";
        $vehicle_type_id  = "";
        $discount_type_id = "";
        $description      = "";
        $value            = "";
        $start_date       = "";
        $end_date         = "";
        $limit            = "";
        $per_person       = "";
        $daily_limit      = "";
        $coupon_code      = "";
        $status           = "";
        $vehicle_types    = VehicleTypes::where("status",1)->get();
        $discount_types   = DiscountTypes::all();
        $free_ride        = DiscountTypes::where("code", "free_ride")->first();
        if(!empty($id)){
            $discount         = Discounts::find($id);
            $title            = $discount->title;
            $vehicle_type_id  = $discount->vehicle_type_id;
            $discount_type_id = $discount->discount_type_id;
            $description      = $discount->description;
            $value            = $discount->value;
            $start_date       = date("Y-m-d", strtotime($discount->start_date));
            $end_date         = date("Y-m-d", strtotime($discount->end_date));
            $limit            = $discount->limit;
            $per_person       = $discount->per_person;
            $daily_limit      = $discount->daily_limit;
            $coupon_code      = $discount->coupon_code;
            $status           = $discount->status;
            $page_heading     = "Edit Discount";
        }
        return view('admin.discounts.create',compact('page_heading', 'id', 'title', 'vehicle_type_id', 'discount_type_id', 'description', 'value', 'start_date', 'end_date', 'limit', 'per_person', 'daily_limit', 'coupon_code', 'status', 'vehicle_types', 'discount_types', 'free_ride'));
    }
    public function store(Request $request){

        $free_ride        = DiscountTypes::where("code", "free_ride")->first();
        $rules = [
            'title'         => 'required|string|max:255',
            'vehicle_type'  => 'required|string',
            'discount_type' => 'required|string',
            'description'   => 'nullable|string',
            'value'         => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'limit'         => 'required|integer',
            'per_person'    => 'required|integer',
            'daily_limit'   => 'required|integer',
            'coupon_code'   => 'required|string|unique:discounts,coupon_code',
            'status'        => 'required|in:0,1',
        ];

        if($free_ride->id == $request->input('discount_type')){
            $rules['value'] = 'nullable';
        }

        if(!empty($request->input('id'))){
            $rules['coupon_code'] = [
                'required',
                'string',
                Rule::unique('discounts', 'coupon_code')->ignore($request->input('id')),
            ];
        }
        $messages = [
            'value.regex' => 'The value must be a number with up to 2 decimal places.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => "error",
                'errors' => $validator->errors()
            ], 422);
        }
        try {
            if(!empty($request->input('id'))){
                $discount = Discounts::find($request->input('id'));
            } else {
                $discount = new Discounts;
            }
            $discount->title            = $request->input('title');
            $discount->vehicle_type_id  = $request->input('vehicle_type');
            $discount->discount_type_id = $request->input('discount_type');
            $discount->description      = $request->input('description');
            $discount->value            = $request->input('value');
            $discount->start_date       = date("Y-m-d", strtotime($request->input('start_date')));
            $discount->end_date         = date("Y-m-d", strtotime($request->input('end_date')));
            $discount->limit            = $request->input('limit');
            $discount->per_person       = $request->input('per_person');
            $discount->daily_limit      = $request->input('daily_limit');
            $discount->coupon_code      = $request->input('coupon_code');
            $discount->status           = $request->input('status');
            $discount->save();
            $message = 'Discount coupon created successfully.';
            if(!empty($request->input('id'))){
                $message = 'Discount coupon updated successfully.';
            }
            return response()->json([
                'status' => "success",
                'message' => $message,
            ], 200);
        }catch (\Exception $exception){
            return response()->json([
                'status' => "error",
                'message' => 'Something went wrong. Please try again later.',
                'dats' => $exception->getMessage(),
            ]);
        }
    }
    public function list(Request $request){
        $query = Discounts::query();
        $query->with(["vehicleType", "discountType"]);
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('title', 'ILIKE', "%$search%");
            $query->orWhere('coupon_code', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('status_html', function($row) {
                return '<div class="form-check form-switch">
                                            <input class="form-check-input discount-status" data-id="'.$row->id.'" type="checkbox" role="switch" id="SwitchCheck1" '.($row->status?'checked':'').'>
                                            <label class="form-check-label" for="SwitchCheck1">Active</label>
                                        </div>';
            })
            ->addColumn('action', function($row) {
                return "
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.discounts.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.discounts.destroy', $row->id)."' data-id='" . $row->id . "'>
                            <i class='ri-delete-bin-5-fill fs-16'></i>
                        </a>
                    </li>
                </ul>
            ";
            })
            ->rawColumns(['status_html', 'action']) // Allow HTML in these columns
            ->toJson();
    }

    public function destroy($id){
        $response['status']  = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            $discount = Discounts::find($id);
            $discount->delete();
            $response['status'] = "success";
            $response['message'] = "Discount deleted successfully.";
            return response()->json($response, 200);

        }catch(Exception $e){
            $response['message'] =  "Something went wrong. Please try again.";
            return response()->json($response, 200);
        }
    }

    public function changeStatus(Request $request){
        $response['status']  = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            $discount          = Discounts::find($request->id);
            $discount->status  = (integer)$request->status;
            $discount->save();
            $response['status']   = "success";
            $response['message']  = "Discount status changed successfully.";
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Driver not found'], 404);
        }catch(\Exception $e){
            $response['message']  = "Something went wrong. Please try again.";
            return response()->json($response, $e->getCode());
        }
    }
}
