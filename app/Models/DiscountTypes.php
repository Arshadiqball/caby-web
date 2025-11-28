<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountTypes extends Model
{
    protected $fillable = ['name', 'code'];

    public function discounts()
    {
        return $this->hasMany(Discounts::class, 'discount_type_id');
    }
}
