<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class VehicleTypes extends Model
{
    //
    use SoftDeletes;

    protected $table = 'vehicle_types';

    protected $dates = ['deleted_at'];

    protected $fillable = ['position', 'name', 'image', 'map_icon', 'status'];

    protected $appends = ['formatted_created_at', 'image_url', 'map_icon_url'];
    public function getFormattedCreatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }

    public function getImageUrlAttribute(){
        if(!empty($this->image)){
            $fileExists = Storage::disk(config('global.upload_bucket'))->exists(config('global.vehicle_type_image_upload_dir') . '/' . $this->image);

            return $fileExists
                ? get_uploaded_image_url($this->image,'vehicle_type_image_upload_dir')
                : asset('admin_assets/assets/img/placeholder.jpg');
        } else {
            return asset('admin_assets/assets/img/placeholder.jpg');
        }


    }
    public function getMapIconUrlAttribute(){
        if($this->map_icon) {
            $fileExists = Storage::disk(config('global.upload_bucket'))->exists(config('global.vehicle_type_image_upload_dir') . '/' . $this->map_icon);
            return $fileExists
                ? get_uploaded_image_url($this->map_icon,'vehicle_type_image_upload_dir')
                : asset('admin_assets/assets/img/placeholder.jpg');
        } else {
            return asset('admin_assets/assets/img/placeholder.jpg');
        }

    }

    public function rates()
    {
        return $this->hasMany(Rates::class, 'vehicle_type_id');
    }

    public function discounts()
    {
        return $this->hasMany(Discounts::class, 'vehicle_type_id');
    }

    public function bookings()
    {
        return $this->hasMany(Bookings::class, 'vehicle_type_id');
    }

}
