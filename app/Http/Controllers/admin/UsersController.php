<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UsersController extends Controller
{
    public function index(){
        $page_heading = "Users";
        return view('admin.users.list',compact('page_heading'));
    }
    public function create($id = null){
        $page_heading = "Create User";
        $dial_code    = "";
        $phone        = "";
        $first_name   = "";
        $last_name    = "";
        $email        = "";
        $dob          = "";
        $gender       = "";
        $status       = "";
        $today        = date("Y-m-d");
        $roles        = Role::whereNotIn('id', [USER_ROLE, DRIVER_ROLE, COMPANY_ROLE])->pluck('name');
        $userRoles    = [];
        if(!empty($id)) {
            $page_heading = "Edit User";
            $user = User::find($id);
            $dial_code = $user->dial_code;
            $phone = $user->phone;
            $first_name = $user->first_name;
            $last_name = $user->last_name;
            $email = $user->email;
            $dob = $user->dob;
            $gender = $user->gender;
            $status = $user->status;
            $userRoles   = $user->roles->pluck('name')->all();
        }
        return view('admin.users.create',compact('page_heading','id', 'dial_code', 'phone', 'first_name', 'last_name', 'email', 'dob', 'gender', 'status', 'today', 'roles', 'userRoles'));
    }
    public function store(Request $request){
        $response['status']    = "error";
        $response['message']   = "Request failed";
        $userId                = $request->id;
        $rules = [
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
            $rules['email']         = [
                'required',
                'email',
                Rule::unique('users')->ignore($userId),
            ];
            $rules['password']      = [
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
                $user    = User::find($userId);
                if (!empty($request->input('password'))) {
                    $user->password = bcrypt($request->input('password'));
                }

            } else {
                $user            = new User();
                $user->password  = bcrypt($request->input("password"));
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
            $roleId = Role::where('name', $request->role)->value('id');
            $user->role       = $roleId;
            $user->save();
            $user->syncRoles([$request->role]);
            DB::commit();
            $message  = "New user created successfully.";
            if(!empty($userId)){
                $message  = "Update user successfully.";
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
        $query->with('roles');
        $query->whereNotIn("role",[COMPANY_ROLE, DRIVER_ROLE, USER_ROLE]);
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'ILIKE', "%$search%");
            $query->orWhere('email', 'ILIKE', "%$search%");
            $query->orWhere('phone', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('action', function($row) {
                return "
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.users.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.users.destroy', $row->id)."' data-id='" . $row->id . "'>
                            <i class='ri-delete-bin-5-fill fs-16'></i>
                        </a>
                    </li>
                </ul>
            ";
            })
            ->rawColumns(['action']) // Allow HTML in these columns
            ->toJson();

    }
    public function destroy($id){
        try {
            $user = User::findOrFail($id);
            $user->delete();
            $message = 'User is deleted successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        }catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle the exception if the model is not found
            return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
        }
        catch (\Exception $exception){
            return response()->json(['status' => 'error', 'message' => "Something went wrong. Please try later."], 500);
        }
    }
}
