<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bookings;
class FeedbacksController extends Controller
{
    public function customer(){
        $page_heading = "Customer Feedbacks";
        return view('admin.feedbacks.customer', compact('page_heading'));
    }

    public function customerList(Request $request){
        $query = Bookings::query();
        $query->where("booking_status", BOOKING_COMPLETED);
        $query->with(['user', 'driver']);
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('booking_code', 'ILIKE', "%$search%");
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->toJson();
    }

    public function driver(){
        $page_heading = "Driver Feedbacks";
        return view('admin.feedbacks.driver', compact('page_heading'));
    }

    public function cabby(){
        $page_heading = "Cabby Feedbacks";
        return view('admin.feedbacks.cabby', compact('page_heading'));
    }
}
