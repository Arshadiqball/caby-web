<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Complaints extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'complaints';

    protected $fillable = [
        'bookings_id',
        'complainant_id',
        'complaint_title',
        'complaint_description',
        'status_id',
    ];

    protected $appends = ['format_created_at'];
    /**
     * Relationship with the Booking model.
     */
    public function booking()
    {
        return $this->belongsTo(Bookings::class, 'bookings_id');
    }

    /**
     * Relationship with the User model for complainant.
     */
    public function complainant()
    {
        return $this->belongsTo(User::class, 'complainant_id');
    }
    public function getFormatCreatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }

    public function status()
    {
        return $this->belongsTo(ComplaintStatus::class, 'status_id');
    }
}
