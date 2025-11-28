<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\VehicleTypes;
use \Exception;
use Yajra\DataTables\DataTables;
class VehicleTypesController extends Controller
{
    //
    public function index(){
        $page_heading = "Vehicle Types";
        return view('admin.vehicle_types.list',compact('page_heading'));
    }

    public function create(Request $request, $id=null){
        $page_heading = "Add Vehicle Type";
        $position     = "";
        $name         = "";
        $image        = "";
        $map_icon     = "";
        $status       = "";
        if(!empty($id)){
            $page_heading = "Edit Vehicle Type";
            $vehicleType  = VehicleTypes::find($id);
            $position     = $vehicleType->position;
            $name         = $vehicleType->name;
            $image        = $vehicleType->image_url;
            $map_icon     = $vehicleType->map_icon_url;
            $status       = $vehicleType->status;
        }
        return view('admin.vehicle_types.create',compact('page_heading', 'id', 'position', 'name', 'image', 'map_icon', 'status'));
    }

    public function store(Request $request){
        $response['status'] = "error";
        $response['message'] = "Please try again.";
        $validate_rules = [
            'position'  => 'required|integer',
            'name'      => 'required|max:255',
            'image'     => 'required|mimes:jpg,jpeg,png',
            'map_icon'  => 'required|mimes:jpg,jpeg,png',
            'status'    => 'integer|required'
        ];
        if(!empty($request->id)){
            $validate_rules['image']    = 'mimes:jpg,jpeg,png';
            $validate_rules['map_icon'] = 'mimes:jpg,jpeg,png';
        }
        $validator      = Validator::make($request->all(), $validate_rules,[
            'position.required' => 'The Capacity is required.',
            'position.integer'  => 'The Capacity must be an integer.',
        ]);

        if ($validator->fails()) {
            $response['message'] = "Validation failed.";
            $response['errors']  = $validator->errors();
            return response()->json($response, 422);
        }
        try {
            if(!empty($request->id)){
                $vehicleType   = VehicleTypes::find($request->id);
            } else {
                $vehicleType   = new VehicleTypes();
            }

            $vehicleType->position = $request->position;
            $vehicleType->name     = $request->name;
            $vehicleType->status   = $request->status ? 1 : 0;

            if ($request->hasfile('image')) {
                $file      = $request->file('image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.vehicle_type_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $vehicleType->image = $file_name;
            }


            if ($request->hasfile('map_icon')) {
                $file      = $request->file('map_icon');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.vehicle_type_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $vehicleType->map_icon = $file_name;
            }

            $vehicleType->save();
            $response['status'] = "success";
            $response['message'] = "Vehicle Type saved successfully.";
            if(!empty($request->id)){
                $response['message'] = "Vehicle Type updated successfully.";
            }
            return response()->json($response, 200);

        } catch (\Exception $e) {
            $response['status']  = "error";
            $response['message'] = "Something went wrong. Please try again.";
            return response()->json($response);
        }

    }

    public function list(Request $request){
        $query = VehicleTypes::query();

        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'ILIKE', "%$search%")
                ->orWhere('position', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('image', function($row) {
                return "<img src='" . $row->image_url . "' alt='image' height='50'>";
            })
            ->addColumn('map_icon', function($row) {
                return "<img src='" . $row->map_icon_url . "' alt='icon' height='50'>";
            })
            ->addColumn('status', function($row) {
                return '<div class="form-check form-switch">
                                            <input class="form-check-input vehicle-type-status" type="checkbox" role="switch" id="SwitchCheck1" '.($row->status?'checked':'').' data-id="'.$row->id.'">
                                            <label class="form-check-label" for="SwitchCheck1">Active</label>
                                        </div>';
            })
            ->addColumn('action', function($row) {
                return "
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.vehicle_types.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.vehicle_types.destroy', $row->id)."' data-id='" . $row->id . "'>
                            <i class='ri-delete-bin-5-fill fs-16'></i>
                        </a>
                    </li>
                </ul>
            ";
            })
            ->rawColumns(['image', 'map_icon', 'status', 'action']) // Allow HTML in these columns
            ->toJson();
    }

    public function destroy(Request $request, $id){
        $response['status'] = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            $vehicleType = VehicleTypes::find($id);
            $vehicleType->delete();
            $response['status'] = "success";
            $response['message'] = "Vehicle Type deleted successfully.";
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
            $vehicleType          = VehicleTypes::find($request->id);
            $vehicleType->status  = (integer)$request->status;
            $vehicleType->save();
            $response['status']   = "success";
            $response['message']  = "Vehicle Type status updated successfully.";
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Vehicle type not found'], 404);
        }catch(Exception $e){
            $response['message']  = $e->getMessage();
            return response()->json($response, $e->getCode());
        }
    }
}
