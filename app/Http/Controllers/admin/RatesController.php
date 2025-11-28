<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rates;
use App\Models\VehicleTypes;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RatesController extends Controller
{
    public function index(){
        $page_heading = "Base Fare";
        return view('admin.rates.list', compact('page_heading'));
    }

    public function create($id = null){
        $page_heading              = "Create Base Fare";
        $vehicle_types             = VehicleTypes::where("status", "1")->get();
        $vehicle_type_id           = "";
        $period_name               = "";
        $start_time                = "";
        $end_time                  = "";
        $base_fare                 = "";
        $waiting_charge_per_min    = "";
        $commission                = "";
        $rta_commission            = "";
        $hourly_payment            = "";
        $rate_per_km               = "";
        $status                    = "";
        if($id != null){
            $rate                      = Rates::find($id);
            $vehicle_type_id           = $rate->vehicle_type_id;
            $period_name               = $rate->period_name;
            $start_time                = date("H:i", strtotime($rate->start_time));
            $end_time                  = date("H:i", strtotime($rate->end_time));
            $base_fare                 = $rate->base_fare;
            $waiting_charge_per_min    = $rate->waiting_charge_per_min;
            $commission                = $rate->commission;
            $rta_commission            = $rate->rta_commission;
            $hourly_payment            = $rate->hourly_payment;
            $rate_per_km               = $rate->rate_per_km;
            $status                    = $rate->status;
            $page_heading              = "Edit Base Fare";
        }
        return view('admin.rates.create', compact('page_heading','id', 'vehicle_types', 'vehicle_type_id', 'period_name', 'start_time', 'end_time', 'base_fare', 'waiting_charge_per_min', 'commission', 'rta_commission', 'hourly_payment', 'rate_per_km', 'status'));
    }
    public function store(Request $request){
        $rateID  = $request->input('id');
        $validator = Validator::make($request->all(), [
            'vehicle_type_id'        => 'required',
            'period_name'            => 'required|string|max:255 ',
            'start_time'             => ['required', 'regex:/^([01][0-9]|2[0-3]):([0-5][0-9])$/'],
            'end_time'               => ['required', 'regex:/^([01][0-9]|2[0-3]):([0-5][0-9])$/'],
            'base_fare'              => 'required|numeric|regex:/^\d+(\.\d{1,8})?$/',
            'waiting_charge_per_min' => 'required|numeric|regex:/^\d+(\.\d{1,8})?$/',
            'commission'             => 'required|numeric|regex:/^\d+(\.\d{1,8})?$/',
            'rta_commission'         => 'required|numeric|regex:/^\d+(\.\d{1,8})?$/',
            //'hourly_payment'         => 'required|numeric|regex:/^\d+(\.\d{1,8})?$/',
            'rate_per_km'            => 'required|numeric|regex:/^\d+(\.\d{1,8})?$/',
        ],[
            'start_time.regex'=> 'The Start Time should be in correct format.',
            'end_time.regex'=> 'The End Time should be in correct format.',
            'base_fare.regex' => 'The base fare must be a valid number with up to 8 decimal places.',
            'waiting_charge_per_min.regex' => 'The Waiting charge per minute must be a valid number with up to 8 decimal places.',
            'commission.regex' => 'The Commission must be a valid number with up to 8 decimal places.',
            'rta_commission.regex' => 'The RTA commission be a valid number with up to 8 decimal places.',
            'hourly_payment.regex' => 'The Hourly payment must be a valid number with up to 8 decimal places.',
            'rate_per_km.regex' => 'The Rate per kilometer must be a valid number with up to 8 decimal places.',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'errors'  => $validator->errors(),
                'message' => 'Please fix the form errors.',
            ], 422);
        }
        try {
            if(!empty($rateID)){
                $rate    = Rates::find($rateID);
            } else {
                $rate    = new Rates();
            }
            $rate->vehicle_type_id        = $request->input('vehicle_type_id');
            $rate->period_name            = $request->input('period_name');
            $rate->start_time             = date("H:i", strtotime($request->input('start_time')));
            $rate->end_time               = date("H:i", strtotime($request->input('end_time')));
            $rate->base_fare              = $request->input('base_fare');
            $rate->waiting_charge_per_min = $request->input('waiting_charge_per_min');
            $rate->commission             = $request->input('commission');
            $rate->rta_commission         = $request->input('rta_commission');
            $rate->hourly_payment         = $request->input('hourly_payment')??0;
            $rate->rate_per_km            = $request->input('rate_per_km');
            $rate->status                 = $request->input('status');
            $rate->save();
            $message = "New Basic Fare created successfully.";
            if(!empty($rateID)){
                $message = "Basic Fare updated successfully.";
            }
            return response()->json(['status' => "success", "message" => $message], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => "error", "message" => "Something went wrong. Please try again later."], 500);
        }

    }
    public function list(Request $request){
        $query = Rates::query();
        $query->with('vehicleType');
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('period_name', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('status_html', function($row) {
                return '<div class="form-check form-switch">
                                            <input class="form-check-input rates-status" data-id="'.$row->id.'" type="checkbox" role="switch" id="SwitchCheck1" '.($row->status?'checked':'').'>
                                            <label class="form-check-label" for="SwitchCheck1">Active</label>
                                        </div>';
            })
            ->addColumn('action', function($row) {
                return "
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.rates.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.rates.destroy', $row->id)."' data-id='" . $row->id . "'>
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
            $rate = Rates::find($id);
            $rate->delete();
            $response['status'] = "success";
            $response['message'] = "Base Fare deleted successfully.";
            return response()->json($response, 200);

        }catch(Exception $e){
            $response['message'] = $e->getMessage();
            return response()->json($response, 200);
        }
    }

    public function changeStatus(Request $request){
        $response['status']  = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            $rate          = Rates::find($request->id);
            $rate->status  = (integer)$request->status;
            $rate->save();
            $response['status']   = "success";
            $response['message']  = "Base Fare status Changed successfully.";
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Base Fare not found'], 404);
        }catch(Exception $e){
            $response['message']  = $e->getMessage();
            return response()->json($response, $e->getCode());
        }
    }
}
