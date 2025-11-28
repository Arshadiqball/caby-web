<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pages;
class PagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            ['identifier' => 'about-us', 'content' => 'Content for About Us', 'status' => 1],
            ['identifier' => 'terms-and-conditions', 'content' => 'Content for Terms and Conditions', 'status' => 1],
            ['identifier' => 'privacy-policy',  'content' => 'Content for Privacy Policy', 'status' => 1],
            ['identifier' => 'contact-details',  'content' => 'Content for Contact Details', 'status' => 1],
            ['identifier' => 'faqs',  'content' => 'Content for FAQs', 'status' => 1],
        ];

        foreach ($pages as $page) {
            Pages::updateOrCreate(['identifier' => $page['identifier']], $page);
        }
    }
}
