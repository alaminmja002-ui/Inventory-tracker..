<?php

namespace Database\Seeders;

use App\Models\Software;
use App\Models\Vendor;
use App\Models\Location;
use Illuminate\Database\Seeder;

class SoftwareDataSeeder extends Seeder
{
    public function run()
    {
        // Create Software (without version column)
        Software::create([
            'name' => 'Microsoft Office',
            'oem' => 'Microsoft',
            'description' => 'Office productivity suite',
        ]);

        Software::create([
            'name' => 'Adobe Acrobat Pro',
            'oem' => 'Adobe',
            'description' => 'PDF creation and editing software',
        ]);

        // Create Vendors
        Vendor::create([
            'name' => 'Microsoft Inc',
            'email' => 'sales@microsoft.com',
            'phone_number' => '+1-425-882-8080',
            'address' => 'One Microsoft Way, Redmond, WA 98052',
        ]);

        Vendor::create([
            'name' => 'Adobe Systems',
            'email' => 'sales@adobe.com',
            'phone_number' => '+1-800-833-6687',
            'address' => '345 Park Avenue, San Jose, CA 95110',
        ]);

        // Create Locations
        Location::create([
            'name' => 'Lagos',
            'country' => 'Nigeria',
        ]);

        Location::create([
            'name' => 'Abuja',
            'country' => 'Nigeria',
        ]);
    }
}