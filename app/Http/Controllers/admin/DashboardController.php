<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Bookings;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller
{
    //
    public function dashboard(){
        $page_heading    = "Dashboard";
        $activeCustomers = User::where('role', USER_ROLE)->where("status", 1)->count();
        $activeDrivers   = User::where('role', DRIVER_ROLE)->where("status", 1)->where("is_verified",1)->count();
        $completedRides  = Bookings::where('booking_status', BOOKING_COMPLETED)->count();
        $cancelledRides  = Bookings::where('booking_status', BOOKING_CANCELLED)->count();
        $onGoingRides    = Bookings::where('booking_status', BOOKING_CABY_STARTED_JURNEY)->count();
        $unAssignedRides = Bookings::where('booking_status', BOOKING_STATUS_PENDING)->count();
        $latestBookings  = Bookings::where('booking_status', BOOKING_CABY_STARTED_JURNEY)
                         ->orderBy('created_at', 'desc')
                         ->take(5)
                         ->get();
        return view('admin.dashboard',compact('page_heading', 'activeCustomers', 'activeDrivers', 'completedRides', 'cancelledRides', 'onGoingRides', 'unAssignedRides', 'latestBookings'));
    }

    public function live_map(){
        $page_heading    = "Live Map";
        $driver_list = User::where(['role'=>4])->where('latitude','!=','')->where('longitude','!=','')->get();
        $drivers =[];
        // foreach($driver_list as $k){
        //     $drivers[] = [
        //         'id'=>$k->id,
        //         'name'=>$k->name,
        //         'lat'=>$k->latitude,
        //         'lng'=>$k->longitude
        //     ];
        // }
        return view('admin.live_map',compact('page_heading','drivers'));
    }

    public function get_driver_list(){
        $driver_list = User::where(['role'=>4])->where('latitude','!=','')->where('longitude','!=','')->get();
        $drivers =[];
        foreach($driver_list as $k){
            $drivers[] = [
                'id'=>$k->id,
                'name'=>$k->name,
                'lat'=>$k->latitude,
                'lng'=>$k->longitude
            ];
        }
        echo json_encode($drivers);
    }
}
