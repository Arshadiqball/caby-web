<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DriverDetails extends Model
{
    //
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    public $appends = ['vehicle_front_view_url','vehicle_back_view_url','driving_licence_front_view_url','driving_licence_back_view_url','rta_permit_front_view_url','rta_permit_back_view_url','emirates_id_front_view_url','emirates_id_back_view_url','ownership_certifcate_front_view_url','ownership_certifcate_back_view_url'];

    public function getVehicleFrontViewUrlAttribute(){
        return get_uploaded_image_url($this->vehicle_front_view,'driver_docs_upload_dir');
    }
    public function getVehicleBackViewUrlAttribute(){
        return get_uploaded_image_url($this->vehicle_back_view,'driver_docs_upload_dir');
    }
    public function getDrivingLicenceFrontViewUrlAttribute(){
        return get_uploaded_image_url($this->driving_licence_front_view,'driver_docs_upload_dir');
    }
    public function getDrivingLicenceBackViewUrlAttribute(){
        return get_uploaded_image_url($this->driving_licence_back_view,'driver_docs_upload_dir');
    }
    public function getEmiratesIdFrontViewUrlAttribute(){
        return get_uploaded_image_url($this->emirates_id_front_view,'driver_docs_upload_dir');
    }
    public function getEmiratesIdBackViewUrlAttribute(){
        return get_uploaded_image_url($this->emirates_id_back_view,'driver_docs_upload_dir');
    }

    public function getRtaPermitFrontViewUrlAttribute(){
        return get_uploaded_image_url($this->rta_permit_front_view,'driver_docs_upload_dir');
    }
    public function getRtaPermitBackViewUrlAttribute(){
        return get_uploaded_image_url($this->rta_permit_back_view,'driver_docs_upload_dir');
    }

    public function getOwnershipCertifcateFrontViewUrlAttribute(){
        return get_uploaded_image_url($this->ownership_certifcate_front_view,'driver_docs_upload_dir');
    }
    public function getOwnershipCertifcateBackViewUrlAttribute(){
        return get_uploaded_image_url($this->ownership_certifcate_back_view,'driver_docs_upload_dir');
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleTypes::class, 'vehicle_type_id');
    }

    public function vehicleMake()
    {
        return $this->belongsTo(VehicleMakes::class, 'vechicle_make_id');
    }

    public function vehicleModel()
    {
        return $this->belongsTo(VehicleModels::class, 'vehicle_model_id');
    }

}
