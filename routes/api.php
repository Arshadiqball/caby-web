<?php
namespace App\Http\Controllers\api\v1;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->name('v1')->group(function () {
    Route::post("sign_up",[AuthController::class,'sign_up']);
    Route::post("verify_otp",[AuthController::class,'verify_otp']);
    Route::post("update_basic_details",[AuthController::class,'update_basic_details']);




    Route::post("get_companies",[DriverController::class,'get_companies']);
    Route::post("get_vehicle_types",[DriverController::class,'get_vehicle_types']);
    Route::post("get_vehicle_makes",[DriverController::class,'get_vehicle_makes']);
    Route::post("get_vehicle_models",[DriverController::class,'get_vehicle_models']);

    Route::post("driver_sign_up",[DriverController::class,'driver_sign_up']);
    Route::post("driver_verify_otp",[DriverController::class,'driver_verify_otp']);
    Route::post("driver_update_basic_details",[DriverController::class,'driver_update_basic_details']);
    Route::post("driver_update_vechicle_details",[DriverController::class,'driver_update_vechicle_details']);
    Route::post("driver_update_document_details",[DriverController::class,'driver_update_document_details']);
    Route::post("accept_booking",[DriverController::class,'accept_booking']);
    Route::post("reached_pickup_point",[DriverController::class,'reached_pickup_point']);
    Route::post("start_jurney",[DriverController::class,'start_jurney']);
    Route::post("complete_jurney",[DriverController::class,'complete_jurney']);
    Route::post("driver_get_bookings",[DriverController::class,'driver_get_bookings']);
    Route::post("driver_get_booking_details",[DriverController::class,'driver_get_booking_details']);
    Route::post("hide_unhide_profile",[DriverController::class,'hide_unhide_profile']);
    Route::post("rate_rider",[DriverController::class,'rate_rider']);
    Route::post("driver_cancel_booking",[DriverController::class,'driver_cancel_booking']);

    Route::post("get_driver_profile",[DriverController::class,'get_driver_profile']);
    Route::post("driver_profile_update_basic_details",[DriverController::class,'driver_profile_update_basic_details']);
    Route::post("driver_profile_update_vechicle_details",[DriverController::class,'driver_profile_update_vechicle_details']);
    Route::post("driver_profile_update_document_details",[DriverController::class,'driver_profile_update_document_details']);

    Route::post("todays_summary",[DriverController::class,'todays_summary']);
    Route::post("wallet_history_list",[DriverController::class,'wallet_history_list']);




    Route::post("get_drivers",[HomeController::class,'get_drivers']);
    Route::post("booking_checkout",[HomeController::class,'booking_checkout']);
    Route::post("payment_init",[HomeController::class,'payment_init']);
    Route::post("complete_booking",[HomeController::class,'complete_booking']);
    Route::post("cancel_booking",[HomeController::class,'cancel_booking']);
    Route::post("get_location_suggestions",[HomeController::class,'get_location_suggestions']);
    Route::post("get_bookings",[HomeController::class,'get_bookings']);
    Route::post("get_booking_details",[HomeController::class,'get_booking_details']);
    Route::post("tip_chekout",[HomeController::class,'tip_chekout']);
    Route::post("tip_complet_payment",[HomeController::class,'tip_complet_payment']);
    Route::post("rate_booking",[HomeController::class,'rate_booking']);
    


    Route::post("get_profile",[HomeController::class,'get_profile']);
    Route::post("update_profile",[HomeController::class,'update_profile']);


    Route::post("get_page",[CmsController::class,'get_page']);
});