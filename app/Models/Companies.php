<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Companies extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    public $appends = ['format_created_at', 'document_front_view_url', 'document_back_view_url'];
    public function getFormatCreatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }
    public function driver()
    {
        return $this->hasMany(User::class, 'company_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getDocumentFrontViewUrlAttribute(){
        return get_uploaded_image_url($this->document_frond_view,'user_image_upload_dir');
    }
    public function getDocumentBackViewUrlAttribute(){
        return  get_uploaded_image_url($this->document_back_view, 'user_image_upload_dir');
    }

    /**
     * Get all the users for the company.
     */
    public function users()
    {
        return $this->hasMany(User::class, 'company_id', 'id');
    }
}
