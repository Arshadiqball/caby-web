<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempUsers extends Model
{
    //
    public $appends = ['user_image_url','vehicle_front_view_url','vehicle_back_view_url'];

    public function getUserImageUrlAttribute(){
        return get_uploaded_image_url($this->user_image,'user_image_upload_dir');
    }
    public function getVehicleFrontViewUrlAttribute(){
        return get_uploaded_image_url($this->vehicle_front_view,'driver_docs_upload_dir');
    }
    public function getVehicleBackViewUrlAttribute(){
        return get_uploaded_image_url($this->vehicle_back_view,'driver_docs_upload_dir');
    }
}
