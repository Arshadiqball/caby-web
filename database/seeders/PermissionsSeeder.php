<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'dashboard',
            'livemap',
            'rides',
            'rides-all',
            'rides-active',
            'rides-completed',
            'rides-canceled',
            'rides-ongoing',
            'customers',
            'customers-create',
            'customers-save',
            'customers-edit',
            'customers-delete',
            'drivers',
            'drivers-create',
            'drivers-save',
            'drivers-edit',
            'drivers-delete',
            'companies',
            'companies-create',
            'companies-save',
            'companies-edit',
            'companies-delete',
            'vehicle-types',
            'vehicle-types-create',
            'vehicle-types-save',
            'vehicle-types-edit',
            'vehicle-types-delete',
            'vehicle-makes',
            'vehicle-makes-create',
            'vehicle-makes-save',
            'vehicle-makes-edit',
            'vehicle-makes-delete',
            'vehicle-models',
            'vehicle-models-create',
            'vehicle-models-save',
            'vehicle-models-edit',
            'vehicle-models-delete',
            'rates',
            'rates-create',
            'rates-save',
            'rates-edit',
            'rates-delete',
            'location-suggestions',
            'location-suggestions-create',
            'location-suggestions-save',
            'location-suggestions-edit',
            'location-suggestions-delete',
            'feedbacks',
            'feedbacks-customer',
            'feedbacks-driver',
            'feedbacks-cabby',
            'livechat',
            'discounts',
            'discounts-create',
            'discounts-save',
            'discounts-edit',
            'discounts-delete',
            'tasks',
            'tasks-create',
            'tasks-save',
            'tasks-edit',
            'tasks-delete',
            'complaints',
            'complaints-from-customer',
            'complaints-from-driver',
            'accounts',
            'accounts-driver',
            'accounts-customer',
            'payment-history',
            'reports',
            'reports-driver',
            'reports-customer',
            'reports-rides',
            'reports-companies',
            'reports-driver-excel-export',
            'reports-customer-excel-export',
            'reports-rides-excel-export',
            'reports-companies-excel-export',
            'cabby-pages',
            'cabby-pages-about-us',
            'cabby-pages-terms-and-conditions',
            'cabby-pages-privacy-policy',
            'cabby-pages-contact-details',
            'cabby-pages-faqs',
            'cabby-pages-emergency-assistance',
            'cabby-pages-report-safety-issues',
            'cabby-pages-share-my-trip',
            'cabby-pages-safety-center',
            'roles',
            'roles-create',
            'roles-save',
            'roles-edit',
            'roles-delete',
            'users',
            'users-create',
            'users-save',
            'users-edit',
            'users-delete',
        ];

        // Looping and Inserting Array's Permissions into Permission Table
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
}
