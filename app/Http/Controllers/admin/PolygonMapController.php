<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PolgonModel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use DB;

class PolygonMapController extends Controller
{
    //

    public function index(){
        $page_heading = "Base Fare";
        return view('admin.fare_on_map.list', compact('page_heading'));
    }

    public function create($id = null){
        $page_heading              = "Fare on Map";
        $title           = "";
        $multiplied_value               = "";
        $status                    = "";
        $polygon_coordinates = [];
        if($id != null){
            $rate                      = PolgonModel::find($id);
            $multiplied_value           = $rate->multiplied_value;
            $title               = $rate->title;
            $status                    = $rate->status;
            $polygon_coordinates = json_decode($rate->polygon_coordinates);
            $polygon_coordinates =$rate->polygon_coordinates;
            $page_heading              = "Edit  Fare";
        }
        return view('admin.fare_on_map.create', compact('page_heading','id', 'title', 'multiplied_value',  'status','polygon_coordinates'));
    }

    public function store(Request $request){
        $rateID  = $request->input('id');
        $validator = Validator::make($request->all(), [
            'multiplied_value'        => 'required',
            'polygon_coordinates' => 'required'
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
                $rate    = PolgonModel::find($rateID);
            } else {
                $rate    = new PolgonModel();
                $rate->created_at = gmdate('Y-m-d H:i:s');
            }
            $rate->title        = $request->input('title');
            $rate->multiplied_value            = $request->input('multiplied_value');
            $rate->status              = $request->input('status');
            $rate->polygon_coordinates    = $request->polygon_coordinates;
            
            $coordinates = json_decode($request->polygon_coordinates);

            // Ensure the first and last coordinates are the same to close the polygon
            if ($coordinates[0] !== end($coordinates)) {
                $coordinates[] = $coordinates[0]; // Close the polygon by adding the first coordinate at the end
            }
            
            $polygon_wkt = 'POLYGON((' . implode(', ', array_map(function ($coords) {
                return "{$coords[0]} {$coords[1]}";
            }, $coordinates)) . '))';
            
            $rate->polygon_coordinates_enc = DB::raw("ST_SetSRID(ST_GeomFromText('$polygon_wkt'), 4326)");
            
            
            $rate->updated_at = gmdate('Y-m-d H:i:s');
            $rate->save();
            $message = "New  Fare created successfully.";
            if(!empty($rateID)){
                $message = "Fare updated successfully.";
            }
            return response()->json(['status' => "success", "message" => $message], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => "error", "message" => "Something went wrong. Please try again later.".$e->getMessage()], 500);
        }

    }

    public function list(Request $request){
        $query = PolgonModel::query();
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('title', 'ILIKE', "%$search%");
        }
        $query->orderBy('id','desc');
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
                        <a href='" . route('admin.polygon_map.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.polygon_map.destroy', $row->id)."' data-id='" . $row->id . "'>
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
            $rate = PolgonModel::find($id);
            $rate->delete();
            $response['status'] = "success";
            $response['message'] = "Base Fare - {$rate->period_name}  deleted successfully.";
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
            $rate          = PolgonModel::find($request->id);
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
