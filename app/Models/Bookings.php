<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bookings extends Model
{
    use HasFactory;
    //
    public $appends = ['payment_type_text', 'format_created_at', 'booking_status_text'];

    public function getPaymentTypeTextAttribute(){
        return get_payment_type_text($this->payment_type);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function vehicle_type()
    {
        return $this->belongsTo(VehicleTypes::class, 'vehicle_type_id');
    }

    public function getFormatCreatedAtAttribute()
    {
        return web_date_in_timezone($this->created_at,'d M, Y, h:i A');
        //return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }

    public function getBookingStatusTextAttribute(){
        return booking_status_text($this->booking_status);
    }

    /**
     * Relationship with the Complaint model.
     */
    public function complaints()
    {
        return $this->hasMany(Complaints::class, 'bookings_id');
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleTypes::class, 'vehicle_type_id');
    }

}
