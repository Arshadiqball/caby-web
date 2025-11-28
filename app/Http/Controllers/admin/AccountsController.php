<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Companies;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Bookings;
use Carbon\Carbon;
class AccountsController extends Controller
{
    public function index(){

    }
    public function paymentHistory(){
        $page_heading = "Payment History";
        $today        = date("Y-m-d");
        return view('admin.accounts.payment-history', compact('page_heading', 'today'));

    }
    public function paymentHistoryList(Request $request){
        $query = Bookings::query();
        $query->where("booking_status", BOOKING_COMPLETED);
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

        return datatables()
            ->of($query)
            ->addIndexColumn()
            ->toJson();

    }

    public function driverAccounts(){
        $page_heading = "Driver Accounts";
        $companies    = Companies::all();
        $today       = date("Y-m-d");
        return view('admin.accounts.driver-accounts', compact('page_heading', 'companies', 'today'));
    }

    public function driverAccountsList(Request $request){
        $query = User::query()->where("role", "=", DRIVER_ROLE);
        $query->with(['driverCompany', 'driver_details', 'driver_details.vehicleType', 'driverBookings'])
            ->withSum(['driverBookings as total_driver_commission' => function ($query) {
                $query->where('booking_status', BOOKING_COMPLETED);
            }], 'driver_commission');
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'ILIKE', "%$search%");
            $query->orWhere('email', 'ILIKE', "%$search%");
            $query->orWhere('user_code', 'ILIKE', "%$search%");
        }
        if($request->has('company') && $request->get('company') != "all"){
            $query->where('company_id', $request->get('company'));
        }
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [Carbon::parse($request->get('start_date'))->startOfDay(), Carbon::parse($request->get('end_date'))->endOfDay()]);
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

    public function customerAccounts(){
        $page_heading = "Customer Accounts";
        $today        = date("Y-m-d");
        return view('admin.accounts.customer-accounts', compact('page_heading', 'today'));
    }

    public function customerAccountsList(Request $request){
        $query = User::query()->where("role", "=", USER_ROLE);
        $query->with(['userBookings'])
            ->withSum(['userBookings as total_spend' => function ($query) {
                $query->where('booking_status', BOOKING_COMPLETED);
            }], 'total_charge')
        ->withCount(['userBookings as total_rides' => function ($query) {
            $query->where('booking_status', BOOKING_COMPLETED);
        }], 'userBookings.id');
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'ILIKE', "%$search%");
            $query->orWhere('email', 'ILIKE', "%$search%");
            $query->orWhere('user_code', 'ILIKE', "%$search%");
        }
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [Carbon::parse($request->get('start_date'))->startOfDay(), Carbon::parse($request->get('end_date'))->endOfDay()]);
        } elseif ($request->start_date) {
            $query->whereDate('created_at', '>=', Carbon::parse($request->get('start_date'))->startOfDay());
        } elseif ($request->end_date) {
            $query->whereDate('created_at', '<=', Carbon::parse($request->get('end_date'))->endOfDay());
        }
        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->toJson();
    }
}
