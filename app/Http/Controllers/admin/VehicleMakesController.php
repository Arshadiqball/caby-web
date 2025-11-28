<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VehicleMakes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use \Exception;
class VehicleMakesController extends Controller
{
    public function index(){
        $page_heading = "Vehicle Makes";
        return view('admin.vehicle_makes.list',compact('page_heading'));
    }

    public function create(Request $request, $id=null){
        $page_heading = "Add Vehicle Makes";
        $name         = "";
        $image        = "";
        $status       = "";
        if(!empty($id)){
            $page_heading = "Edit Vehicle Make";
            $vehicleMake  = VehicleMakes::find($id);
            $name         = $vehicleMake->name;
            $image        = $vehicleMake->image_url;
            $status       = $vehicleMake->status;
        }
        return view('admin.vehicle_makes.create',compact('page_heading', 'id', 'name', 'image', 'status'));
    }

    public function store(Request $request){
        $response['status'] = "error";
        $response['message'] = "Please try again.";
        $validate_rules = [
            'name'      => 'required|max:255',
            'image'     => 'required|mimes:jpg,jpeg,png',
            'status'    => 'integer|required'
        ];
        if(!empty($request->id)){
            $validate_rules['image']    = 'mimes:jpg,jpeg,png';
        }
        $validator      = Validator::make($request->all(), $validate_rules);

        if ($validator->fails()) {
            $response['message'] = "Validation failed.";
            $response['errors']  = $validator->errors();
            return response()->json($response, 422);
        }
        if(!empty($request->id)){
            $vehicleMake   = VehicleMakes::find($request->id);
        } else {
            $vehicleMake = new VehicleMakes();
        }
        $vehicleMake->name     = $request->name;
        $vehicleMake->status   = $request->status ? 1 : 0;

        if ($request->hasfile('image')) {
            $file      = $request->file('image');
            $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
            $file->storeAs(config('global.vehicle_make_image_upload_dir'), $file_name, config('global.upload_bucket'));
            $vehicleMake->image = $file_name;
        }

        $vehicleMake->save();
        $response['status'] = "success";
        $response['message'] = "Vehicle Make added successfully.";
        if(!empty($request->id)){
            $response['message'] = "Vehicle Make updated successfully.";
        }
        return response()->json($response, 200);
    }

    public function list(Request $request){
        $query = VehicleMakes::query();

        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('image', function($row) {
                return "<img src='" . Storage::disk(config('global.upload_bucket'))->url(config('global.vehicle_make_image_upload_dir') . '/' . $row->image) . "' alt='image' width='50'>";
            })
            ->addColumn('status', function($row) {
                return '<div class="form-check form-switch">
                                            <input class="form-check-input vehicle-make-status" data-id="'.$row->id.'" type="checkbox" role="switch" id="SwitchCheck1" '.($row->status?'checked':'').'>
                                            <label class="form-check-label" for="SwitchCheck1">Active</label>
                                        </div>';
            })
            ->addColumn('action', function($row) {
                return "<div>
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.vehicle_makes.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.vehicle_makes.destroy', $row->id)."' data-id='" . $row->id . "'>
                            <i class='ri-delete-bin-5-fill fs-16'></i>
                        </a>
                    </li>
                </ul>
            </div>";
            })
            ->rawColumns(['image', 'map_icon', 'status', 'action']) // Allow HTML in these columns
            ->toJson();
    }

    public function destroy(Request $request, $id){
        $response['status']  = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            $vehicleMake = VehicleMakes::find($id);
            $vehicleMake->delete();
            $response['status'] = "success";
            $response['message'] = "Vehicle Make deleted successfully.";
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
            $vehicleMake          = VehicleMakes::find($request->id);
            $vehicleMake->status  = (integer)$request->status;
            $vehicleMake->save();
            $response['status']   = "success";
            $response['message']  = "Vehicle Make status updated successfully.";
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Vehicle Make not found'], 404);
        }catch(Exception $e){
            $response['message']  = $e->getMessage();
            return response()->json($response, $e->getCode());
        }
    }
}
