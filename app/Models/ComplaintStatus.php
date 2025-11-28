<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintStatus extends Model
{
    protected $table = 'complaints_status';
    protected $fillable = ['name', 'code'];

    public function complaints()
    {
        return $this->hasMany(Complaints::class, 'status_id');
    }
}
