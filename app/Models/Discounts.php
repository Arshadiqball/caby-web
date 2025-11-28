<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Discounts extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'discounts';
    protected $fillable = [
        'title', 'vehicle_type_id', 'discount_type_id', 'description', 'value',
        'start_date', 'end_date', 'limit', 'per_person', 'daily_limit',
        'coupon_code', 'status'
    ];

    public $appends = ['format_created_at', 'value_text'];

    public function vehicleType()
    {
        return $this->belongsTo(VehicleTypes::class);
    }

    public function discountType()
    {
        return $this->belongsTo(DiscountTypes::class, 'discount_type_id');
    }
    public function getFormatCreatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }
    public function getValueTextAttribute() {
        return $this->value ?? '---';
    }
}
