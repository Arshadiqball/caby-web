<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Companies;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class CompaniesController extends Controller
{
    public function index(){
        $page_heading = "All Limousine Companies";
        return view('admin.companies.list', compact('page_heading'));
    }

    public function create($id = null){
        $page_heading        = "Create Limousine";
        $companyCode         = config('global.user_prefix').rand(1,20).time();
        $company_logo        = "";
        $dial_code           = '';
        $phone               = '';
        $company_name        = '';
        $contact_person      = '';
        $email               = '';
        $document_front_view = '';
        $document_back_view  = '';
        $document_number     = '';
        $expiry_date         = '';
        $account_number      = '';
        $bank_name           = '';
        $swift_code          = '';
        $iban_code           = '';
        $status              = '';
        $today               = date("Y-m-d");
        if(!empty($id)){
            $company             = Companies::find($id);
            $user                = User::find($company->user_id);
            $companyCode         = $user->user_code;
            $company_logo        = $user->user_image_url;
            $dial_code           = $user->dial_code;
            $phone               = $user->phone;
            $company_name        = $company->company_name;
            $contact_person      = $company->contact_person;
            $email               = $user->email;
            $document_front_view = $company->document_front_view_url;
            $document_back_view  = $company->document_back_view_url;
            $document_number     = $company->document_number;
            $expiry_date         = $company->expiry_date;
            $account_number      = $company->account_number;
            $bank_name           = $company->bank_name;
            $swift_code          = $company->swift_code;
            $iban_code           = $company->iban_code;
            $status              = $user->status;
            $page_heading        = "Edit Limousine";
        }


        return view('admin.companies.create', compact(
            'page_heading',
            'companyCode',
            'id',
            'company_logo',
            'dial_code',
            'phone',
            'company_name',
            'contact_person',
            'email',
            'document_front_view',
            'document_back_view',
            'document_number',
            'expiry_date',
            'account_number',
            'bank_name',
            'swift_code',
            'iban_code',
            'status',
            'today'
        ));
    }
    public function store(Request $request){
        $companyId = $request->id;
        $userId    = '';
        if(!empty($companyId)){
            $company   = Companies::find($companyId);
            $userId    = $company->user_id;
        }

        $rules = [
            'company_logo'        => 'required|mimes:jpg,jpeg,png',
            'dial_code'           => 'required',
            'phone'               => 'required',
            'company_name'        => 'required|max:255',
            'contact_person'      => 'required|max:255',
            'email'               => 'required|email|unique:users,email',
            'document_front_view' => 'required|mimes:jpg,jpeg,png,pdf',
            'document_back_view'  => 'required|mimes:jpg,jpeg,png,pdf',
            'document_number'     => 'required',
            'expiry_date'         => 'required|date|after_or_equal:' . now()->toDateString(),
            'account_number'      => 'required|integer',
            'bank_name'           => 'required',
            'swift_code'          => 'required',
            'iban_code'           => 'required|alpha_num',
            'status'              => 'required',
        ];

        if(!empty($companyId)){
            $rules['company_logo']        = 'mimes:jpg,jpeg,png';
            $rules['document_front_view'] = 'mimes:jpg,jpeg,png,pdf';
            $rules['document_back_view']  = 'mimes:jpg,jpeg,png,pdf';
            $rules['email']               = [
                'required',
                'email',
                Rule::unique('users')->ignore($userId),
            ];
        }
        $validator = Validator::make($request->all(), $rules, [
            'expiry_date.after_or_equal' => 'The Expiry date must be today or in the future.',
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
            if(!empty($companyId)){
                $user    = User::find($userId);
            } else {
                $user            = new User();
                $company         = new Companies();
                $user->user_code = $request->input("company_id");
                $user->password  = bcrypt(Str::random(15));
                $user->role      = COMPANY_ROLE;
            }
            $user->email     = $request->input('email');
            $user->name      = $request->input('company_name');
            $user->dial_code = $request->input('dial_code');
            $user->phone     = $request->input('phone');
            $user->status    = $request->input('status');
            // Save company logo if uploaded
            if ($request->hasFile('company_logo')) {
                $file             = $request->file('company_logo');
                $file_name        = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $user->user_image = $file_name;
            }

            $user->save();
            $company->user_id         = $user->id;
            $company->company_name    = $request->input('company_name');
            $company->contact_person  = $request->input('contact_person');
            $company->document_number = $request->input('document_number');
            $company->expiry_date     = $request->input('expiry_date');
            $company->account_number  = $request->input('account_number');
            $company->bank_name       = $request->input('bank_name');
            $company->swift_code      = $request->input('swift_code');
            $company->iban_code       = $request->input('iban_code');

            if ($request->hasFile('document_front_view')) {
                $file      = $request->file('document_front_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $company->document_frond_view = $file_name;
            }

            if ($request->hasFile('document_back_view')) {
                $file      = $request->file('document_back_view');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $company->document_back_view = $file_name;
            }

            $company->save();

            $user->company_id = $company->id;
            $user->save();

            DB::commit();
            $message = "New Company created successfully.";
            if(!empty($companyId)){
                $message = "Company updated successfully.";
            }
            return response()->json(['status' => "success", "message" => $message], 200);
        } catch (\Exception $e) {
            // If anything goes wrong, roll back the transaction
            DB::rollBack();
            // Return error message
            return response()->json(['status' => "error", 'message' => 'There was an error saving the data. Please try again.']);
        }

    }

    public function list(Request $request){
        $query = Companies::query();
        $query->with('user');
        $query->whereHas('user', function ($query) {
            $query->where('role', COMPANY_ROLE); // Filter by user role
        });
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('company_name', 'ILIKE', "%$search%");
            $query->orWhere('contact_person', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('image', function($row) {
                return "<img src='" .  $row->user_image_url . "' alt='image' width='50'>";
            })
            ->addColumn('status_html', function($row) {
                return '<div class="form-check form-switch">
                                            <input class="form-check-input company-status" data-id="'.$row->user->id.'" type="checkbox" role="switch" id="SwitchCheck1" '.($row->user->status?'checked':'').'>
                                            <label class="form-check-label" for="SwitchCheck1">Active</label>
                                        </div>';
            })
            ->addColumn('action', function($row) {
                return "
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.companies.edit', ['id'=>$row->id]) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.companies.destroy', $row->id)."' data-id='" . $row->id . "'>
                            <i class='ri-delete-bin-5-fill fs-16'></i>
                        </a>
                    </li>
                </ul>
            ";
            })
            ->rawColumns(['status_html', 'action']) // Allow HTML in these columns
            ->toJson();
    }
    public function edit($id){
        return view('admin.companies.edit');
    }
    public function update(Request $request, $id){

    }
    public function destroy($id){
        $response['status']  = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            $company = Companies::find($id);
            $company->delete();
            $response['status'] = "success";
            $response['message'] = "Company deleted successfully.";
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
            $response['message']  = "Company status Changed successfully.";
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Company not found'], 404);
        }catch(Exception $e){
            $response['message']  = $e->getMessage();
            return response()->json($response, $e->getCode());
        }
    }
}
