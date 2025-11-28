<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleMakes;
use App\Models\VehicleModels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use \Exception;
class VehicleModelsController extends Controller
{
    public function index(){
        $page_heading = "Vehicle Models";
        return view('admin.vehicle_models.list',compact('page_heading'));
    }

    public function create(Request $request, $id=null){
        $page_heading = "Add Vehicle Model";
        $makes        = VehicleMakes::all();
        $name         = "";
        $image        = "";
        $status       = "";
        $make_id      = "";
        if(!empty($id)){
            $page_heading = "Edit Vehicle Model";
            $vehicleModel = VehicleModels::find($id);
            $name         = $vehicleModel->name;
            $status       = $vehicleModel->status;
            $make_id      = $vehicleModel->vehicle_make_id;
        }

        return view('admin.vehicle_models.create',compact('page_heading', 'id', 'name', 'status', 'makes', 'make_id'));
    }

    public function store(Request $request){
        $response['status']  = "error";
        $response['message'] = "Please try again.";
        $validate_rules = [
            'name'      => 'required|max:255',
            'make'      => 'required',
            'status'    => 'integer|required'
        ];
        $validator      = Validator::make($request->all(), $validate_rules);

        if ($validator->fails()) {
            $response['message'] = "Validation failed.";
            $response['errors']  = $validator->errors();
            return response()->json($response, 422);
        }
        if(!empty($request->id)){
            $vehicleModel   = VehicleModels::find($request->id);
        } else {
            $vehicleModel = new VehicleModels();
        }
        $vehicleModel->name     = $request->name;
        $vehicleModel->vehicle_make_id = $request->make;
        $vehicleModel->status   = $request->status ? 1 : 0;

        $vehicleModel->save();
        $response['status'] = "success";
        $response['message'] = "Vehicle Model added successfully.";
        if(!empty($request->id)){
            $response['message'] = "Vehicle Model updated successfully.";
        }
        return response()->json($response, 200);
    }

    public function list(Request $request){
        $query = VehicleModels::query();

        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('make', function($row) {
                return ($row->vehicleMake?$row->vehicleMake->name:'N/A');
            })
            ->addColumn('status', function($row) {
                return '<div class="form-check form-switch">
                                            <input class="form-check-input vehicle-model-status" data-id="'.$row->id.'" type="checkbox" role="switch" id="SwitchCheck1" '.($row->status?'checked':'').'>
                                            <label class="form-check-label" for="SwitchCheck1">Active</label>
                                        </div>';
            })
            ->addColumn('action', function($row) {
                return "
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.vehicle_models.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.vehicle_models.destroy', $row->id)."' data-id='" . $row->id . "'>
                            <i class='ri-delete-bin-5-fill fs-16'></i>
                        </a>
                    </li>
                </ul>
            ";
            })
            ->rawColumns(['status', 'action']) // Allow HTML in these columns
            ->toJson();
    }

    public function destroy(Request $request, $id){
        $response['status']  = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            $vehicleModel = VehicleModels::find($id);
            $vehicleModel->delete();
            $response['status'] = "success";
            $response['message'] = "Vehicle Model deleted successfully.";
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
            $vehicleModel          = VehicleModels::find($request->id);
            $vehicleModel->status  = (integer)$request->status;
            $vehicleModel->save();
            $response['status']   = "success";
            $response['message']  = "Vehicle Model status updated successfully.";
            return response()->json($response);
        } catch (\ModelNotFoundException $e) {
            return response()->json(['message' => 'Vehicle Model not found'], 404);
        }catch(Exception $e){
            $response['message']  = $e->getMessage();
            return response()->json($response, $e->getCode());
        }
    }
}
