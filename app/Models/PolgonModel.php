<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PolgonModel extends Model
{
    //
    use SoftDeletes;
    protected $appends = ['formatted_created_at'];
    public function getFormattedCreatedAtAttribute()
    {
        return web_date_in_timezone($this->created_at,'d M, Y, h:i A');
    }
}
