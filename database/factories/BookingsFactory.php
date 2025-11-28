<?php

namespace Database\Factories;

use App\Models\Bookings;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bookings>
 */
class BookingsFactory extends Factory
{
    protected $model = Bookings::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => $this->faker->numberBetween(9, 13),
            'booking_status' => $this->faker->numberBetween(0, 4),
            'booking_code' => config('global.booking_prefix').rand(1,20).time(),
            'pickup_latitude' => $this->faker->latitude,
            'pickup_longitude' => $this->faker->longitude,
            'dropoff_latitude' => $this->faker->latitude,
            'dropoff_longitude' => $this->faker->longitude,
            'pickup_location_name' => $this->faker->address,
            'dropoff_location_name' => $this->faker->address,
            'vehicle_type_id' => $this->faker->numberBetween(1, 4),
            'payment_type' => $this->faker->numberBetween(1,6),
            'base_fare' => $this->faker->randomFloat(2, 50, 200),
            'rta_commssion' => $this->faker->randomFloat(2, 10, 50),
            'rate_per_km' => $this->faker->randomFloat(2, 5, 20),
            'total_km_charge' => $this->faker->randomFloat(2, 50, 500),
            'total_charge' => $this->faker->randomFloat(2, 100, 1000),
            'amount_to_pay' => $this->faker->randomFloat(2, 100, 900),
            'wallet_amount_used' => $this->faker->randomFloat(2, 0, 100),
            'rate_id' => $this->faker->numberBetween(1, 2),
            'distance_km' => $this->faker->randomFloat(2, 1, 500),
            'needed_date' => $this->faker->date,
            'need_time' => $this->faker->time,
            'time_needed' => $this->faker->word,
            'currency_code' => $this->faker->currencyCode,
            'driver_instructions' => $this->faker->sentence,
            'friend_name' => $this->faker->name,
            'friend_phone_number' => $this->faker->phoneNumber,
            'driver_id' => $this->faker->numberBetween(6, 8),
            'driver_commission' => $this->faker->randomFloat(2, 10, 100),
            'caby_commission' => $this->faker->randomFloat(2, 10, 50),
            'salik' => $this->faker->randomFloat(2, 0, 10),
            'surcharge' => $this->faker->randomFloat(2, 0, 50),
            'city_crossing_fee' => $this->faker->randomFloat(2, 0, 30),
            'created_at' => now(),
            'updated_at' => now(),
            'cancell_title' => null,
            'cancell_reason' => null,
            'is_rated' => $this->faker->numberBetween(0, 1),
            'overall_rating' => $this->faker->numberBetween(1,5),
            'driver_rating' => $this->faker->numberBetween(1,5),
            'refer_friend_rating' => $this->faker->numberBetween(1,5),
        ];
    }
}
