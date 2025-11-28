<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LocationSuggestions extends Model
{
    //
    use SoftDeletes;
    public $appends = ['type_name', 'formatted_created_at'];
    public function getTypeNameAttribute(){
        return match ($this->type) {
            MALS_CODE => "Malls",
            ATTRACTION_CODE => "Attractions",
            BUSINESS_CODE => 'Business Centers',
            MEDICAL_CODE => 'Hospitals',
            default => "No Type"

        };
    }

    public function getFormattedCreatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }
}
