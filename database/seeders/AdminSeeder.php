<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::find(ADMIN_ROLE);

        // Create the Admin user if it doesn't exist
        $adminUser = User::find(1);

        // Assign the 'Administrator' role to the admin user
        $adminUser->assignRole($adminRole);
    }
}
