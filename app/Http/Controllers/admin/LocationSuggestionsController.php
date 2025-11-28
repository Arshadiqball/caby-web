<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use App\Models\LocationSuggestions;
use Illuminate\Support\Facades\Validator;

class LocationSuggestionsController extends Controller
{
    public function index(){
        $page_heading = "Location Suggestions";
        return view('admin.location_suggestions.list', compact('page_heading'));
    }

    public function create($id = null){
        $page_heading = "Create Location Suggestion";
        $type         = "";
        $title        = "";
        $latitude     = "";
        $longitude    = "";
        $status       = "";
        if(!empty($id)) {
            $location = LocationSuggestions::find($id);
            $type = $location->type;
            $title = $location->title;
            $latitude = $location->latitude;
            $longitude = $location->longitude;
            $status = $location->status;
            $page_heading = "Edit Location Suggestion";
        }
        return view('admin.location_suggestions.create', compact('page_heading', 'id', 'type', 'title', 'latitude', 'longitude', 'status'));
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'type'      => 'required',
            'title'     => 'required|string|max:255',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'status'    => 'required'

        ], [
            'latitude.numeric' => 'Latitude needs to be a valid number',
            'longitude.numeric' => 'Longitude needs to be a valid number',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'errors'  => $validator->errors(),
                'message' => 'Please fix the form errors.',
            ], 422);
        }
        try{
            $id = $request->input('id');
            if(!empty($id)){
                $suggestion = LocationSuggestions::find($id);
            } else {
                $suggestion = new LocationSuggestions();
            }
            $suggestion->type      = $request->input('type');
            $suggestion->title     = $request->input('title');
            $suggestion->latitude  = $request->input('latitude');
            $suggestion->longitude = $request->input('longitude');
            $suggestion->status    = $request->input('status');
            $suggestion->save();
            if(!empty($id)){
                $message = "Location Suggestion updated successfully.";
            } else {
                $message = "Location Suggestion saved successfully.";
            }
            return response()->json(['status' => "success", "message" => $message], 200);
        } catch (\Exception $e) {
            // If anything goes wrong, roll back the transaction
            //dd($e->getMessage());
            return response()->json(['status' => "error", 'message' => 'There was an error saving the data. Please try again.']);
        }




    }

    public function list(Request $request){
        $query = LocationSuggestions::query();
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('title', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('status_html', function($row) {
                return '<div class="form-check form-switch">
                                            <input class="form-check-input suggestion-status" data-id="'.$row->id.'" type="checkbox" role="switch" id="SwitchCheck1" '.($row->status?'checked':'').'>
                                            <label class="form-check-label" for="SwitchCheck1">Active</label>
                                        </div>';
            })
            ->addColumn('action', function($row) {
                return "
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.location_suggestions.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.location_suggestions.destroy', $row->id)."' data-id='" . $row->id . "'>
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
            $location = LocationSuggestions::find($id);
            $location->delete();
            $response['status'] = "success";
            $response['message'] = "Location Suggestion deleted successfully.";
            return response()->json($response, 200);

        }catch(\Exception $e){;
            return response()->json($response, 404);
        }
    }

    public function changeStatus(Request $request){
        $response['status']  = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            $user          = LocationSuggestions::find($request->id);
            $user->status  = (integer)$request->status;
            $user->save();
            $response['status']   = "success";
            $response['message']  = "Location Suggestion status changed successfully.";
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Location Suggestion not found'], 404);
        }catch(\Exception $e){
            return response()->json($response, $e->getCode());
        }
    }

}
