<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class VehicleMakes extends Model
{
    //
    use SoftDeletes;

    protected $dates    = ['deleted_at'];

    protected $fillable = ['name', 'image', 'status'];

    protected $appends  = ['formatted_created_at', 'image_url'];

    public function getFormattedCreatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }

    public function vehicleModels()
    {
        return $this->hasMany(VehicleModels::class, 'vehicle_make_id');
    }

    public function getImageUrlAttribute(){
        if(!empty($this->image)){
            $fileExists = Storage::disk(config('global.upload_bucket'))->exists(config('global.vehicle_make_image_upload_dir') . '/' . $this->image);

            return $fileExists
                ? get_uploaded_image_url($this->image,'vehicle_make_image_upload_dir')
                : asset('admin_assets/assets/img/placeholder.jpg');
        } else {
            return asset('admin_assets/assets/img/placeholder.jpg');
        }
    }
}
