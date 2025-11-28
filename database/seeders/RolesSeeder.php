<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::create( [
            'id' => ADMIN_ROLE, // From config.php
            'name' => 'Administrator',
        ]);

        $user = Role::create([
                'id' => USER_ROLE, // From config.php
                'name' => 'User',
        ]);

        $driver = Role::create([
                'id' => DRIVER_ROLE, // From config.php
                'name' => 'Driver',
        ]);

        $company = Role::create([
                'id' => COMPANY_ROLE, // From config.php
                'name' => 'Company',
        ]);

        /*$agent = Role::create([
                'id' => AGENT_ROLE, // From config.php
                'name' => 'Agent',
        ]);*/
        $permissions = Permission::all();
        $admin->givePermissionTo($permissions);

        DB::statement("SELECT setval(pg_get_serial_sequence('roles', 'id'), (SELECT MAX(id) FROM roles));");

    }
}
