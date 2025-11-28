<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Companies;
use App\Models\DriverDetails;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VehicleTypes;
use App\Models\VehicleModels;
use App\Models\VehicleMakes;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
class DriversController extends Controller
{
    public function index(){
        $page_heading = "All Drivers";
        return view('admin.drivers.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading                     = "Add New Driver";
        $user_code                        = config('global.driver_prefix').rand(1, 20).time();
        $dial_code                        = "";
        $phone                            = "";
        $first_name                       = "";
        $last_name                        = "";
        $email                            = "";
        $dob                              = "";
        $gender                           = "";
        $user_image                       = "";
        $status                           = "";
        $vehicle_types                    = VehicleTypes::where("status"         , 1)->get();
        $vehicle_makes                    = VehicleMakes::where("status"         , 1)->get();
        $vehicle_models                   = "";
        $vehicle_type_id                  = "";
        $vehicle_make_id                  = "";
        $vehicle_model_id                 = "";
        $vehicle_front_view               = "";
        $vehicle_back_view                = "";
        $driving_license_front_view       = "";
        $driving_license_back_view        = "";
        $driving_license_number           = "";
        $driving_license_expiry_date      = "";
        $rta_permit_front_view            = "";
        $rta_permit_back_view             = "";
        $rta_permit_number                = '';
        $rta_permit_expiry_date           = '';
        $emirates_id_front_view           = '';
        $emirates_id_back_view            = '';
        $emirates_id_number               = '';
        $emirates_id_expiry_date          = '';
        $ownership_certifcate_front_view  = '';
        $ownership_certifcate_back_view   = '';
        $ownership_certifcate_number      = '';
        $ownership_certifcate_expiry_date = '';
        $company_id                       = '';
        $companies                        = Companies::with('user')->whereHas('user', function ($query) {
            $query->where('status', 1);
        })->get();
        $today                            = date("Y-m-d");
        if(!empty($id)) {
            $user                             = User::find($id);
            $driver_details                   = DriverDetails::where('user_id', $id)->first();
            $vehicle_type_id                  = $driver_details->vehicle_type_id;
            $vehicle_make_id                  = $driver_details->vechicle_make_id;
            $vehicle_model_id                 = $driver_details->vehicle_model_id;
            $vehicle_models                   = VehicleModels::where("vehicle_make_id", $vehicle_make_id)->where("status", 1)->get();
            $user_code                        = $user->user_code;
            $dial_code                        = $user->dial_code;
            $phone                            = $user->phone;
            $first_name                       = $user->first_name;
            $last_name                        = $user->last_name;
            $email                            = $user->email;
            $dob                              = $user->dob;
            $gender                           = $user->gender;
            $user_image                       = $user->user_image_url;
            $status                           = $user->status;
            $vehicle_front_view               = $driver_details->vehicle_front_view_url;
            $vehicle_back_view                = $driver_details->vehicle_back_view_url;
            $driving_license_front_view       = $driver_details->driving_licence_front_view_url;
            $driving_license_back_view        = $driver_details->driving_licence_back_view_url;
            $driving_license_number           = $driver_details->driving_licence_number;
            $driving_license_expiry_date      = $driver_details->driving_licence_expiry_date;
            $rta_permit_front_view            = $driver_details->rta_permit_front_view_url;
            $rta_permit_back_view             = $driver_details->rta_permit_back_view_url;
            $rta_permit_number                = $driver_details->rta_permit_number;
            $rta_permit_expiry_date           = $driver_details->rta_permit_expiry_date;
            $emirates_id_front_view           = $driver_details->emirates_id_front_view_url;
            $emirates_id_back_view            = $driver_details->emirates_id_back_view_url;
            $emirates_id_number               = $driver_details->emirates_id_number;
            $emirates_id_expiry_date          = $driver_details->emirates_id_expiry_date;
            $ownership_certifcate_front_view  = $driver_details->ownership_certifcate_front_view_url;
            $ownership_certifcate_back_view   = $driver_details->ownership_certifcate_back_view_url;
            $ownership_certifcate_number      = $driver_details->ownership_certifcate_number;
            $ownership_certifcate_expiry_date = $driver_details->ownership_certifcate_expiry_date;
            $company_id                       = $user->company_id;
            $page_heading                     = "Edit Driver";
        }
        return view('admin.drivers.create', compact('page_heading', 'id', 'user_code', 'dial_code', 'phone', 'first_name', 'last_name', 'email', 'dob', 'gender', 'user_image', 'status', 'vehicle_types', 'vehicle_makes', 'vehicle_models', 'vehicle_type_id', 'vehicle_make_id', 'vehicle_model_id', 'vehicle_front_view', 'vehicle_back_view', 'driving_license_front_view', 'driving_license_back_view', 'driving_license_number', 'driving_license_expiry_date', 'rta_permit_front_view', 'rta_permit_back_view', 'rta_permit_number', 'rta_permit_expiry_date', 'emirates_id_front_view', 'emirates_id_back_view', 'emirates_id_number', 'emirates_id_expiry_date', 'ownership_certifcate_front_view', 'ownership_certifcate_back_view', 'ownership_certifcate_number', 'ownership_certifcate_expiry_date', 'company_id', 'companies', 'today'));

    }

    public function store(Request $request){
        $driverId  = $request->input('id');
        $driver    = '';


        $rules = [
            'user_image'                       => 'required|mimes:jpg,jpeg,png',
            'dial_code'                        => 'required',
            'phone'                            => 'required',
            'first_name'                       => 'required',
            'last_name'                        => 'required',
            'email'                            => 'required|email|unique:users,email',
            'password'                         => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
            'password_confirmation'            => 'required',
            'dob'                              => 'required|date|before:today',
            'gender'                           => 'required',

            'vehicle_front_view'               => 'required|mimes:jpg,jpeg,png',
            'vehicle_back_view'                => 'required|mimes:jpg,jpeg,png',
            'vehicle_type'                     => 'required',
            'vehicle_model'                    => 'required',
            'vehicle_make'                     => 'required',

            'driving_license_front_view'       => 'required|mimes:jpg,jpeg,png,pdf',
            'driving_license_back_view'        => 'required|mimes:jpg,jpeg,png,pdf',
            'driving_license_number'           => 'required',
            'driving_license_expiry_date'      => 'required|after_or_equal:' . now()->format('Y-m-d'),

            'rta_permit_front_view'            => 'required|mimes:jpg,jpeg,png,pdf',
            'rta_permit_back_view'             => 'required|mimes:jpg,jpeg,png,pdf',
            'rta_permit_number'                => 'required',
            'rta_permit_expiry_date'           => 'required|after_or_equal:' . now()->format('Y-m-d'),

            'emirates_id_front_view'           => 'required|mimes:jpg,jpeg,png,pdf',
            'emirates_id_back_view'            => 'required|mimes:jpg,jpeg,png,pdf',
            'emirates_id_number'               => 'required',
            'emirates_id_expiry_date'          => 'required|after_or_equal:' . now()->format('Y-m-d'),

            'ownership_certifcate_front_view'  => 'required|mimes:jpg,jpeg,png,pdf',
            'ownership_certifcate_back_view'   => 'required|mimes:jpg,jpeg,png,pdf',
            'ownership_certifcate_number'      => 'required',
            'ownership_certifcate_expiry_date' => 'required|after_or_equal:' . now()->format('Y-m-d'),
            'company'                          => 'required',
        ];

        if(!empty($driverId)){
            $rules['user_image']                       = 'mimes:jpg,jpeg,png';
            $rules['email']                            = [
                'required',
                'email',
                Rule::unique('users')->ignore($driverId),
            ];
            $rules['password']                         = [
                'confirmed'
            ];
            $rules['password_confirmation']            = '';

            $rules['vehicle_front_view']               = 'mimes:jpg,jpeg,png';
            $rules['vehicle_back_view']                = 'mimes:jpg,jpeg,png';

            $rules['driving_license_front_view']       = 'mimes:jpg,jpeg,png,pdf';
            $rules['driving_license_back_view']        = 'mimes:jpg,jpeg,png,pdf';

            $rules['rta_permit_front_view']            = 'mimes:jpg,jpeg,png,pdf';
            $rules['rta_permit_back_view']             = 'mimes:jpg,jpeg,png,pdf';


            $rules['emirates_id_front_view']           = 'mimes:jpg,jpeg,png,pdf';
            $rules['emirates_id_back_view']            = 'mimes:jpg,jpeg,png,pdf';

            $rules['ownership_certifcate_front_view']  = 'mimes:jpg,jpeg,png,pdf';
            $rules['ownership_certifcate_back_view']   = 'mimes:jpg,jpeg,png,pdf';
        }

        $validator = Validator::make($request->all(), $rules, [
            'dob.before'                                      => 'The Date of Birth must be a past date.',
            'driving_license_expiry_date.after_or_equal'      => 'The Driving License Expiry Date must be after or equal to date.',
            'rta_permit_expiry_date.after_or_equal'           => 'The RTA Permit Expiry Date must be after or equal to date.',
            'emirates_id_expiry_date.after_or_equal'          => 'The Emirates ID Expiry Date must be after or equal to date.',
            'ownership_certifcate_expiry_date.after_or_equal' => 'The Ownership Certificate Expiry Date must be after or equal to date.'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'errors'  => $validator->errors(),
                'message' => 'Please fix the form errors.',
            ], 422);
        }

        DB::beginTransaction();
        try {
            if(!empty($driverId)){
                $user    = User::find($driverId);
                if (!empty($request->input('password'))) {
                    $user->password = bcrypt($request->input('password'));
                }
                $driver_details = DriverDetails::where("user_id", $driverId)->first();

            } else {
                $user             = new User();
                $user->user_code  = $request->input("user_code");
                $user->password   = bcrypt($request->input("password"));
                $user->role       = DRIVER_ROLE;
                $driver_details   =  new DriverDetails();
            }
            $user->dial_code  = $request->input('dial_code');
            $user->phone      = $request->input('phone');
            $user->first_name = $request->input("first_name");
            $user->last_name  = $request->input("last_name");
            $user->name       = $request->input("first_name")." ".$request->input("last_name");
            $user->email      = $request->input('email');
            $user->dob        = $request->input('dob');
            $user->gender     = $request->input('gender');
            $user->status     = $request->input('status');
            $user->company_id = $request->input('company');
            if ($request->hasFile('user_image')) {
                $file             = $request->file('user_image');
                $file_name        = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $user->user_image = $file_name;
            }

            $user->save();
            $driver_details->user_id           = $user->id;
            $driver_details->vehicle_type_id   = $request->vehicle_type;
            $driver_details->vechicle_make_id  = $request->vehicle_make;
            $driver_details->vehicle_model_id  = $request->vehicle_model;


            if ($request->hasfile('vehicle_front_view')) {
                $file = $request->file('vehicle_front_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $driver_details->vehicle_front_view = $file_name;
            }
            if ($request->hasfile('vehicle_back_view')) {
                $file = $request->file('vehicle_back_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $driver_details->vehicle_back_view = $file_name;
            }


            if ($request->hasfile('driving_license_front_view')) {
                $file = $request->file('driving_license_front_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $driver_details->driving_licence_front_view = $file_name;
            }
            if ($request->hasfile('driving_license_back_view')) {
                $file = $request->file('driving_license_back_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $driver_details->driving_licence_back_view = $file_name;
            }

            $driver_details->driving_licence_number = $request->driving_license_number;
            if($request->driving_license_expiry_date){
                $driver_details->driving_licence_expiry_date = date('Y-m-d',strtotime($request->driving_license_expiry_date));
            }


            if ($request->hasfile('rta_permit_front_view')) {
                $file = $request->file('rta_permit_front_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $driver_details->rta_permit_front_view = $file_name;
            }
            if ($request->hasfile('rta_permit_back_view')) {
                $file = $request->file('rta_permit_back_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $driver_details->rta_permit_back_view = $file_name;
            }

            $driver_details->rta_permit_number = $request->rta_permit_number;
            if($request->rta_permit_expiry_date){
                $driver_details->rta_permit_expiry_date = date('Y-m-d',strtotime($request->rta_permit_expiry_date));
            }

            if ($request->hasfile('emirates_id_front_view')) {
                $file = $request->file('emirates_id_front_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $driver_details->emirates_id_front_view = $file_name;
            }
            if ($request->hasfile('emirates_id_back_view')) {
                $file = $request->file('emirates_id_back_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $driver_details->emirates_id_back_view = $file_name;
            }

            $driver_details->emirates_id_number = $request->emirates_id_number;
            if($request->emirates_id_expiry_date){
                $driver_details->emirates_id_expiry_date = date('Y-m-d',strtotime($request->emirates_id_expiry_date));
            }

            if ($request->hasfile('ownership_certifcate_front_view')) {
                $file = $request->file('ownership_certifcate_front_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $driver_details->ownership_certifcate_front_view = $file_name;
            }
            if ($request->hasfile('ownership_certifcate_back_view')) {
                $file = $request->file('ownership_certifcate_back_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.driver_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $driver_details->ownership_certifcate_back_view = $file_name;
            }

            $driver_details->ownership_certifcate_number = $request->ownership_certifcate_number;
            if($request->ownership_certifcate_expiry_date){
                $driver_details->ownership_certifcate_expiry_date = date('Y-m-d',strtotime($request->ownership_certifcate_expiry_date));
            }


            $driver_details->save();
            DB::commit();
            $message = "New Driver created successfully.";
            if(!empty($driverId)){
                $message = "Driver updated successfully.";
            }
            return response()->json(['status' => "success", "message" => $message], 200);
        } catch (\Exception $e) {
            // If anything goes wrong, roll back the transaction
            DB::rollBack();
            echo $e->getMessage();
            return response()->json(['status' => "error", 'message' => 'There was an error saving the data. Please try again.']);
        }

    }

    public function getVehicleModels(Request $request) {
        $response['status']  = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            DB::enableQueryLog(); // Enable query logging

            $models          = VehicleModels::where("vehicle_make_id", $request->input("make_id"))
                             ->where("status", 1)
                             ->get();
            $data                 = '<option value="">Select Model</option>';

            if(!empty($models)){
                foreach ($models as $model) {
                    $data .= '<option value="'.$model->id.'">'.$model->name.'</option>';
                }
            }
            $response['status']   = "success";
            $response['message']  = "vehicle Models retrieved successfully.";
            $response['data']     = $data;
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Vehicle Make not found'],
                404
            );
        }catch(Exception $e){
            $response['message']  = $e->getMessage();
            return response()->json($response, $e->getCode());
        }
    }

    public function list(Request $request){
        $query = User::query();
        $query->where("role", DRIVER_ROLE);
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'ILIKE', "%$search%");
            $query->orWhere('email', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('image', function($row) {
                return "<img src='" .  $row->user_image_url . "' alt='image' width='50'>";
            })
            ->addColumn('status_html', function($row) {
                return '<div class="form-check form-switch">
                                            <input class="form-check-input driver-status" data-id="'.$row->id.'" type="checkbox" role="switch" id="SwitchCheck1" '.($row->status?'checked':'').'>
                                            <label class="form-check-label" for="SwitchCheck1">Active</label>
                                        </div>';
            })
            ->addColumn('action', function($row) {
                return "
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.drivers.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.drivers.destroy', $row->id)."' data-id='" . $row->id . "'>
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
            $company = User::find($id);
            $company->delete();
            $response['status'] = "success";
            $response['message'] = "Driver deleted successfully.";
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
            $user          = User::find($request->id);
            $user->status  = (integer)$request->status;
            $user->save();
            $response['status']   = "success";
            $response['message']  = "Driver status Changed successfully.";
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Driver not found'], 404);
        }catch(Exception $e){
            $response['message']  = $e->getMessage();
            return response()->json($response, $e->getCode());
        }
    }
}
