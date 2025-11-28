<?php

namespace Database\Seeders;

use App\Models\DiscountTypes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DiscountTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DiscountTypes::create(['name' => 'Free Ride', 'code' => 'free_ride']);
        DiscountTypes::create(['name' => '% Discount', 'code' => 'percent_discount']);
        DiscountTypes::create(['name' => 'Amount Discount', 'code' => 'amount_discount']);
    }
}
