<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ComplaintStatus;
class ComplaintStatusesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ComplaintStatus::create(['name' => 'Pending', 'code'=> 'pending']);
        ComplaintStatus::create(['name' => 'In Progress', 'code'=> 'progress']);
        ComplaintStatus::create(['name' => 'Resolved', 'code'=> 'resolved']);

    }
}
