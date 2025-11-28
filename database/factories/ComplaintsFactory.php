<?php

namespace Database\Factories;

use App\Models\Bookings;
use App\Models\Complaints;
use App\Models\ComplaintStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Complaints>
 */
class ComplaintsFactory extends Factory
{
    protected $model = Complaints::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bookings_id' => Bookings::factory(), // Assumes a Booking factory exists
            'complainant_id' => $this->faker->numberBetween(6,8), // Assumes a User factory exists
            'complaint_title' => $this->faker->sentence, // Random title
            'complaint_description' => $this->faker->paragraph, // Random description
            'status_id' => $this->faker->numberBetween(1,3), // Assumes statuses exist or use default ID 1
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
