<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rates extends Model
{
    //
    use SoftDeletes;

    protected $dates = ['deleted_at'];
    protected $appends  = ['formatted_created_at'];
    public function vehicleType()
    {
        return $this->belongsTo(VehicleTypes::class, 'vehicle_type_id');
    }
    public function getFormattedCreatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }
}
