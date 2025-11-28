<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Bookings;
use Illuminate\Http\Request;

class RidesController extends Controller
{
    public function index(){
        $page_heading = "All Rides";
        $today        = date("Y-m-d");
        return view('admin.rides.all', compact('page_heading', 'today'));
    }

    public function allRidesList(Request $request){
        $query = Bookings::query();
        //$query->whereIn("booking_status",  [BOOKING_STATUS_PENDING, BOOKING_CABY_ON_THE_WAY, BOOKING_CABY_ARRIVED_ON_PICKUP_POINT]);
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

    public function completedRides(){
        $page_heading = "Completed Rides";
        $today        = date("Y-m-d");
        return view('admin.rides.completed', compact('page_heading', 'today'));
    }


    public function completedRidesList(Request $request){
        $query = Bookings::query();
        $query->where("booking_status", "=", BOOKING_COMPLETED);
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

    public function cancelledRides(){
        $page_heading = "Cancelled Rides";
        $today        = date("Y-m-d");
        return view('admin.rides.cancelled', compact('page_heading', 'today'));
    }

    public function cancelledRidesList(Request $request){
        $query = Bookings::query();
        $query->where("booking_status", "=", BOOKING_CANCELLED);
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


    public function ongoingRides(){
        $page_heading = "Ongoing Rides";
        $today        = date("Y-m-d");
        return view('admin.rides.ongoing', compact('page_heading', 'today'));
    }

    public function ongoingRidesList(Request $request){
        $query = Bookings::query();
        $query->where("booking_status", "=", BOOKING_CABY_STARTED_JURNEY);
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

    public function activeRides(){
        $page_heading = "Active Rides";
        $today        = date("Y-m-d");
        return view('admin.rides.active', compact('page_heading', 'today'));
    }

    public function activeRidesList(Request $request){
        $query = Bookings::query();
        $query->whereIn("booking_status",  [BOOKING_STATUS_PENDING, BOOKING_CABY_ON_THE_WAY, BOOKING_CABY_ARRIVED_ON_PICKUP_POINT]);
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

}
