<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vendor;
use App\Models\Location;
use App\Models\Software;
use App\Models\SoftwareInventory;
use App\Models\Alert;
use Carbon\Carbon;

class SoftwareInventorySeeder extends Seeder
{
    public function run(): void
    {
        // Create Vendors
        $dckLtd = Vendor::create([
            'name' => 'DCK Ltd',
            'phone_number' => '2348033057788',
            'email' => 'aoyeyemi@dckng.com',
            'address' => 'Lagos, Nigeria',
        ]);

        $kamdiComputers = Vendor::create([
            'name' => 'Kamdi Computers',
            'phone_number' => '2348184295302',
            'email' => 'contact@kamdi.com',
            'address' => 'Lagos, Nigeria',
        ]);

        $adobe = Vendor::create([
            'name' => 'Adobe',
            'email' => 'adobeaccount@contecglobal.com',
        ]);

        // Create Locations
        $lagos = Location::create([
            'name' => 'Lagos',
            'country' => 'Nigeria',
            'address' => 'Lagos Office',
        ]);

        $abuja = Location::create([
            'name' => 'Abuja',
            'country' => 'Nigeria',
            'address' => 'Abuja Office',
        ]);

        $delhi = Location::create([
            'name' => 'Delhi',
            'country' => 'India',
            'address' => 'Delhi Office',
        ]);

        // Create Softwares
        $fortigate = Software::create([
            'name' => 'Fortigate Firewall',
            'oem' => 'Fortinet',
            'description' => 'Network firewall and security appliance',
        ]);

        $office365 = Software::create([
            'name' => 'Office 365 License',
            'oem' => 'Microsoft',
            'description' => 'Microsoft Office 365 productivity suite',
        ]);

        $photoshop = Software::create([
            'name' => 'Adobe Photoshop',
            'oem' => 'Adobe',
            'description' => 'Professional image editing software',
        ]);

        $illustrator = Software::create([
            'name' => 'Adobe Illustrator',
            'oem' => 'Adobe',
            'description' => 'Professional vector graphics software',
        ]);

        $bitdefender = Software::create([
            'name' => 'Bitdefender Antivirus',
            'oem' => 'Bitdefender',
            'description' => 'Comprehensive antivirus and malware protection',
        ]);

        // Create Software Inventories
        // 1. Fortigate Firewall - Lagos
        $inv1 = SoftwareInventory::create([
            'software_id' => $fortigate->id,
            'vendor_id' => $dckLtd->id,
            'location_id' => $lagos->id,
            'quantity' => 1,
            'unit_cost' => 2775639.53,
            'total_cost' => 2775639.53,
            'currency' => 'NGN',
            'renewal_date' => Carbon::parse('2026-04-06'),
            'purchase_date' => Carbon::parse('2024-04-06'),
            'license_key' => 'FG-FIREWALL-001',
            'remark' => 'Main firewall for Lagos office',
            'status' => 'active',
        ]);

        // 2. Office 365 - Lagos (5 licenses)
        $inv2 = SoftwareInventory::create([
            'software_id' => $office365->id,
            'vendor_id' => $kamdiComputers->id,
            'location_id' => $lagos->id,
            'quantity' => 5,
            'unit_cost' => 115000,
            'total_cost' => 575000,
            'currency' => 'NGN',
            'renewal_date' => Carbon::parse('2026-05-08'),
            'purchase_date' => Carbon::parse('2024-05-08'),
            'license_key' => 'O365-LAGOS-5',
            'remark' => '5 licenses for staff',
            'status' => 'active',
        ]);

        // 3. Adobe Photoshop - Lagos
        $inv3 = SoftwareInventory::create([
            'software_id' => $photoshop->id,
            'vendor_id' => $adobe->id,
            'location_id' => $lagos->id,
            'quantity' => 1,
            'unit_cost' => 733.96,
            'total_cost' => 733.96,
            'currency' => 'INR',
            'renewal_date' => Carbon::parse('2026-08-31'),
            'purchase_date' => Carbon::parse('2024-08-31'),
            'license_key' => 'ADOBE-PS-001',
            'remark' => 'Design team license',
            'status' => 'active',
        ]);

        // 4. Adobe Illustrator - Lagos
        $inv4 = SoftwareInventory::create([
            'software_id' => $illustrator->id,
            'vendor_id' => $adobe->id,
            'location_id' => $lagos->id,
            'quantity' => 1,
            'unit_cost' => 733.96,
            'total_cost' => 733.96,
            'currency' => 'INR',
            'renewal_date' => Carbon::parse('2026-08-31'),
            'purchase_date' => Carbon::parse('2024-08-31'),
            'license_key' => 'ADOBE-AI-001',
            'remark' => 'Design team license',
            'status' => 'active',
        ]);

        // 5. Bitdefender - Lagos (120 licenses)
        $inv5 = SoftwareInventory::create([
            'software_id' => $bitdefender->id,
            'vendor_id' => $dckLtd->id,
            'location_id' => $lagos->id,
            'quantity' => 120,
            'unit_cost' => 22037.50,
            'total_cost' => 2644500,
            'currency' => 'NGN',
            'renewal_date' => Carbon::parse('2026-11-13'),
            'purchase_date' => Carbon::parse('2024-11-13'),
            'license_key' => 'BIT-ANTIVIRUS-120',
            'remark' => 'All workstations and servers',
            'status' => 'active',
        ]);

        // 6. Office 365 - Abuja (3 licenses)
        $inv6 = SoftwareInventory::create([
            'software_id' => $office365->id,
            'vendor_id' => $kamdiComputers->id,
            'location_id' => $abuja->id,
            'quantity' => 3,
            'unit_cost' => 115000,
            'total_cost' => 345000,
            'currency' => 'NGN',
            'renewal_date' => Carbon::parse('2026-05-08'),
            'purchase_date' => Carbon::parse('2024-05-08'),
            'license_key' => 'O365-ABUJA-3',
            'remark' => '3 licenses for Abuja office',
            'status' => 'active',
        ]);

        // 7. Adobe Photoshop - Delhi (2 licenses)
        $inv7 = SoftwareInventory::create([
            'software_id' => $photoshop->id,
            'vendor_id' => $adobe->id,
            'location_id' => $delhi->id,
            'quantity' => 2,
            'unit_cost' => 733.96,
            'total_cost' => 1467.92,
            'currency' => 'INR',
            'renewal_date' => Carbon::parse('2026-08-31'),
            'purchase_date' => Carbon::parse('2024-08-31'),
            'license_key' => 'ADOBE-PS-DELHI',
            'remark' => 'Design team licenses',
            'status' => 'active',
        ]);

        // Create alerts for each inventory
        $alertDays = [90, 60, 30, 15, 1];
        
        $inventories = [
            $inv1, $inv2, $inv3, $inv4, $inv5, $inv6, $inv7
        ];

        foreach ($inventories as $inventory) {
            foreach ($alertDays as $day) {
                Alert::create([
                    'software_inventory_id' => $inventory->id,
                    'days_before' => $day,
                    'status' => 'pending',
                ]);
            }
        }

        $this->command->info('✓ Sample data seeded successfully!');
        $this->command->info('  - 3 Vendors created');
        $this->command->info('  - 3 Locations created');
        $this->command->info('  - 5 Software created');
        $this->command->info('  - 7 Inventory records created');
        $this->command->info('  - 35 Alert records created (5 alerts per inventory)');
    }
}