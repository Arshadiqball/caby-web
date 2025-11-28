<?php

namespace App\Http\Controllers\admin;

use App\Exports\CompanyExport;
use App\Exports\CustomerExport;
use App\Exports\RiderExport;
use App\Http\Controllers\Controller;
use App\Models\Bookings;
use App\Models\Companies;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DriverExport;
use Barryvdh\DomPDF\Facade\Pdf;
class ReportsController extends Controller
{
    public function drivers() {
        $page_heading = "Driver Reports";
        $companies    = Companies::all();
        $today       = date("Y-m-d");
        return view('admin.reports.drivers', compact('page_heading', 'companies', 'today'));
    }
    public function driversList(Request $request){
        $query = User::query()->where("role", "=", DRIVER_ROLE);
        $query->with(['driverCompany', 'driver_details']);
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'ILIKE', "%$search%");
            $query->orWhere('email', 'ILIKE', "%$search%");
            $query->orWhere('user_code', 'ILIKE', "%$search%");
        }
        if($request->has('company') && $request->get('company') != "all"){
            $query->where('company_id', $request->get('company'));
        }
        if($request->has('gender') && $request->get('gender') != "all"){
            $query->where('gender', $request->get('gender'));
        }
        if($request->has('status') && $request->get('status') != "all"){
            $query->where('status', $request->get('status'));
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->toJson();
    }
    public function exportToExcel(Request $request)
    {
        return Excel::download(new DriverExport($request->all()), 'drivers.xlsx');
    }

    public function exportToPdf(Request $request)
    {
        $query = User::with('driverCompany', 'driver_details');
        $query->where("role", "=", DRIVER_ROLE);
        $query->with(['driverCompany', 'driver_details']);
        if ($request->has('company_id') && $request->company_id) {
            $query->where('company_id', $request->company_id);
        }

        /*if ($request->has('vehicle_type') && $request->vehicle_type) {
            $query->whereHas('vehicleDetails', function ($q) use ($request) {
                $q->where('vehicle_type_id', $request->vehicle_type);
            });
        }*/

        $drivers = $query->get();
        $pdf = Pdf::loadView('admin.reports.drivers-pdf', compact('drivers'));
        return $pdf->download('drivers.pdf');
    }

    public function customers() {
        $page_heading = "Customer Reports";
        $today        = date("Y-m-d");
        return view('admin.reports.customers', compact('page_heading', 'today'));
    }
    public function customersList(Request $request){
        $messages = [
            'start_date.before_or_equal' => 'The start date cannot be after the end date.',
            'end_date.before_or_equal' => 'The end date cannot be after today.',
        ];
        $validator = Validator::make($request->all(), [
            'start_date' => [
                'nullable',
                'date',
            ],
            'end_date' => [
                'nullable',
                'date',
                'before_or_equal:today', // Ensure end_date is not after today
            ],

        ], $messages);
        $validator->sometimes('start_date', 'before_or_equal:end_date', function ($input) {
            return !empty($input->end_date); // Only apply if end_date is filled
        });
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors occurred.',
                'errors' => $validator->errors(), // Return error messages
            ], 422);
        }
        $query = User::query()->where("role", "=", USER_ROLE);
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'ILIKE', "%$search%");
            $query->orWhere('email', 'ILIKE', "%$search%");
            $query->orWhere('user_code', 'ILIKE', "%$search%");

        }

        if($request->has("status") && $request->get("status") != "all"){
            $query->where("status", $request->get("status"));
        }

        if($request->has("gender") && $request->input("gender") != "all"){
            $query->where("gender", $request->input("gender"));
        }
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [date("Y-m-d", strtotime($request->start_date)), date("Y-m-d", strtotime($request->end_date))]);
        } elseif ($request->start_date) {
            $query->whereDate('created_at', '>=', date("Y-m-d", strtotime($request->start_date)));
        } elseif ($request->end_date) {
            $query->whereDate('created_at', '<=', date("Y-m-d", strtotime($request->end_date)));
        }
        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->toJson();
    }

    public function customersExportToExcel(Request $request)
    {
        return Excel::download(new CustomerExport($request->all()), 'customers.xlsx');
    }


    public function companies(){
        $page_heading = "Limousine Reports";
        $today        = date("Y-m-d");
        return view('admin.reports.companies', compact('page_heading', 'today'));
    }

    public function companiesList(Request $request){
        $query = Companies::query();
        $query->with('user');
        $query->whereHas('user', function ($query) {
            $query->where('role', COMPANY_ROLE); // Filter by user role
        });
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('company_name', 'ILIKE', "%$search%");
            $query->orWhere('contact_person', 'ILIKE', "%$search%");
            $query->orWhereHas('user', function ($query) use ($search) {
                $query->where('email', 'ILIKE', "%$search%");
                $query->orWhere('user_code', 'ILIKE', "%$search%");
            });
        }

        if($request->has("status") && $request->get("status") != "all"){
            $query->WhereHas('user', function ($query) use ($request) {
                $query->where("status", $request->get("status"));
            });
        }

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('companies.created_at', [date("Y-m-d", strtotime($request->start_date)), date("Y-m-d", strtotime($request->end_date))]);
        } elseif ($request->start_date) {
            $query->whereDate('companies.created_at', '>=', date("Y-m-d", strtotime($request->start_date)));
        } elseif ($request->end_date) {
            $query->whereDate('companies.created_at', '<=', date("Y-m-d", strtotime($request->end_date)));
        }

        return datatables()
            ->of($query)
            ->addIndexColumn()
            ->toJson();

    }

    public function companiesExportToExcel(Request $request){
        return Excel::download(new CompanyExport($request->all()), 'companies.xlsx');
    }

    public function rides()
    {
        $page_heading = "Ride Reports";
        $today        = date("Y-m-d");
        return view('admin.reports.rides', compact('page_heading', 'today'));
    }

    public function ridesList(Request $request){
        $query = Bookings::query();
        $query->with(['user', 'driver', 'vehicleType']);
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('booking_code', 'ILIKE', "%$search%");
            $query->orWhereHas('user', function ($query) use ($search) {
                $query->where('name', 'ILIKE', "%$search%");
            });
        }

        if($request->has("status") && $request->get("status") != "all"){
            $query->WhereHas('user', function ($query) use ($request) {
                $query->where("status", $request->get("status"));
            });
        }

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [date("Y-m-d 00:00:00", strtotime($request->start_date)), date("Y-m-d 23:59:59", strtotime($request->end_date))]);
        } elseif ($request->start_date) {
            $query->whereDate('created_at', '>=', date("Y-m-d", strtotime($request->start_date)));
        } elseif ($request->end_date) {
            $query->whereDate('created_at', '<=', date("Y-m-d", strtotime($request->end_date)));
        }

        if($request->has("payment_status") && $request->get("payment_status") != "all"){
            $query->Where('payment_type', $request->get("payment_status"));
        }

        if($request->has("booking_status") && $request->get("booking_status") != "all"){
            $query->Where('booking_status', $request->get("booking_status"));
        }

        return datatables()
            ->of($query)
            ->addIndexColumn()
            ->toJson();

    }

    public function rideExportToExcel(Request $request){
        return Excel::download(new RiderExport($request->all()), 'rides.xlsx');
    }

}
