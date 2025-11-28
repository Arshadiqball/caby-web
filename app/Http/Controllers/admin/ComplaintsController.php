<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaints;
class ComplaintsController extends Controller
{
    public function customer(){
        $page_heading = "Customer Complaints";
        return view('admin.complaints.customers', compact('page_heading'));
    }

    public function driver(){
        $page_heading = "Driver Complaints";
        return view('admin.complaints.drivers', compact('page_heading'));
    }

    public function customerList(Request $request){
        $query = Complaints::query();
        $query->with(['booking', 'complainant', 'booking.driver', 'status', 'booking.driver.driver_details.vehicleType', 'booking.driver.driver_details.vehicleMake', 'booking.driver.driver_details.vehicleModel']);
        $query->whereHas('complainant', function ($query) {
            $query->where('role', USER_ROLE);
        })->get();

        /*if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->whereHas('booking', function ($query) use ($search) {
                $query->where("booking_code", 'ILIKE', "%$search%");
            });
            $query->orWhereHas('complainant', function ($query) use ($search) {
                $query->where("name", 'ILIKE', "%$search%");
            });
        }*/

        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];

            // Group conditions for searching
            $query->where(function ($q) use ($search) {
                // Search in the booking's booking_code
                $q->whereHas('booking', function ($q) use ($search) {
                    $q->where('booking_code', 'ILIKE', "%$search%");
                });

                // Search in the complainant's name
                $q->orWhereHas('complainant', function ($q) use ($search) {
                    $q->where('name', 'ILIKE', "%$search%");
                });
            });
        }
        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->toJson();
    }

    public function driverList(Request $request){
        $query = Complaints::query();
        $query->with(['booking', 'complainant', 'booking.user', 'status', 'booking.driver.driver_details.vehicleType', 'booking.driver.driver_details.vehicleMake', 'booking.driver.driver_details.vehicleModel']);
        $query->whereHas('complainant', function ($query) {
            $query->where('role', DRIVER_ROLE);
        })->get();

        /*if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->whereHas('booking', function ($query) use ($search) {
                $query->where("booking_code", 'ILIKE', "%$search%");
            });
            $query->orWhereHas('complainant', function ($query) use ($search) {
                $query->where("name", 'ILIKE', "%$search%");
            });
        }*/

        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];

            // Group conditions for searching
            $query->where(function ($q) use ($search) {
                // Search in the booking's booking_code
                $q->whereHas('booking', function ($q) use ($search) {
                    $q->where('booking_code', 'ILIKE', "%$search%");
                });

                // Search in the complainant's name
                $q->orWhereHas('complainant', function ($q) use ($search) {
                    $q->where('name', 'ILIKE', "%$search%");
                });
            });
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->toJson();

    }
}
