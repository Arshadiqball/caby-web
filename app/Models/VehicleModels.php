<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleModels extends Model
{
    //
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = ['name', 'vehicle_make_id', 'status'];
    protected $appends  = ['formatted_created_at'];
    public function vehicleMake()
    {
        return $this->belongsTo(VehicleMakes::class, 'vehicle_make_id');
    }

    public function getFormattedCreatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }
}
