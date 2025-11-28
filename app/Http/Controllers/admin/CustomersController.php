<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use \Exception;
use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Support\Facades\DB;
class CustomersController extends Controller
{

    public function index(){

        $page_heading = "Customers";
        return view('admin.customers.list',compact('page_heading'));

    }

    public function create($id = null){
        $page_heading = "Add Customer";
        $user_code    = config('global.user_prefix').rand(1,20).time();
        $dial_code    = "";
        $phone        = "";
        $first_name   = "";
        $last_name    = "";
        $email        = "";
        $dob          = "";
        $gender       = "";
        $user_image   = "";
        $status       = "";
        $today        = date("Y-m-d");
        if(!empty($id)) {
            $page_heading = "Edit Customer";
            $user = User::find($id);
            $user_code = $user->user_code;
            $dial_code = $user->dial_code;
            $phone = $user->phone;
            $first_name = $user->first_name;
            $last_name = $user->last_name;
            $email = $user->email;
            $dob = $user->dob;
            $gender = $user->gender;
            $user_image = $user->user_image_url;
            $status = $user->status;
        }
        return view('admin.customers.create',compact('page_heading', 'id', 'user_code', 'dial_code', 'phone', 'first_name', 'last_name', 'email', 'dob', 'gender', 'user_image', 'status', 'today'));
    }

    public function store(Request $request){
        $response['status']    = "error";
        $response['message']   = "Request failed";
        $userId                = $request->id;
        $rules = [
            'user_image'            => 'required|mimes:jpg,jpeg,png',
            'dial_code'             => 'required',
            'phone'                 => 'required',
            'first_name'            => 'required|max:255',
            'last_name'             => 'required|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
            'password_confirmation' => 'required',
            'dob'                   => 'required|date',
            'gender'                => 'required',
            'status'                => 'required',
        ];

        if(!empty($userId)){
            $rules['user_image']            = 'mimes:jpg,jpeg,png';
            $rules['email']                 = [
                'required',
                'email',
                Rule::unique('users')->ignore($userId),
            ];
            $rules['password']              = [
                'confirmed'
            ];
            $rules['password_confirmation'] = '';
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'errors'  => $validator->errors(),
                'message' => 'Please fix the form errors.',
            ], 422);
        }

        DB::beginTransaction();
        try {
            if(!empty($userId)){
                $user    = User::findOrFail($userId);
                if (!empty($request->input('password'))) {
                    $user->password = bcrypt($request->input('password'));
                }

            } else {
                $user            = new User();
                $user->user_code = $request->input("user_code");
                $user->password  = bcrypt($request->input("password"));
                $user->role      = USER_ROLE;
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
            // Save company logo if uploaded
            if ($request->hasFile('user_image')) {
                $file             = $request->file('user_image');
                $file_name        = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $user->user_image = $file_name;
            }

            $user->save();
            DB::commit();
            $message  = "New customer created successfully.";
            if(!empty($userId)){
                $message  = "Update customer successfully.";
            }
            return response()->json(['status' => "success", "message" => $message], 200);
        } catch (\Exception $e) {
            // If anything goes wrong, roll back the transaction
            DB::rollBack();
            return response()->json(['status' => "error", 'message' => 'There was an error saving the data. Please try again.']);
        }
    }
    public function list(Request $request){

        $query = User::query();
        $query->where("role", USER_ROLE);
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'ILIKE', "%$search%");
            $query->orWhere('email', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('status_html', function($row) {
                return '<div class="form-check form-switch">
                                            <input class="form-check-input customer-status" data-id="'.$row->id.'" type="checkbox" role="switch" id="SwitchCheck1" '.($row->status?'checked':'').'>
                                            <label class="form-check-label" for="SwitchCheck1">Active</label>
                                        </div>';
            })
            ->addColumn('action', function($row) {
                return "
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.customers.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.customers.destroy', $row->id)."' data-id='" . $row->id . "'>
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
            $response['message'] = "Customer deleted successfully.";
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
            $response['message']  = "Customer status Changed successfully.";
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Customer not found'], 404);
        }catch(Exception $e){
            $response['message']  = $e->getMessage();
            return response()->json($response, $e->getCode());
        }
    }
}
