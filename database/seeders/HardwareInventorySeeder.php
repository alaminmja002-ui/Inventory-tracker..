<?php

namespace Database\Seeders;

use App\Models\HardwareInventory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class HardwareInventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hardwareData = [
            [
                'hardware' => 'IBM Server XM3650 M4',
                'infra' => 'App/DC server',
                'serial_number' => '7915E3G/06TTAK6',
                'model' => 'XM3650 M4',
                'quantity' => 2,
                'available_in_stock' => 1,
                'warranty_upto' => '2024-01-30',
                'support_amc_valid_upto' => '2024-01-30',
                'location' => 'Dutse',
                'oem' => 'IBM',
                'vendor' => 'IBM',
                'product_cost' => 150000.00,
                'amc_support_cost' => 15000.00,
                'cost_paid_status' => 'Paid',
                'function_area_project' => 'CERPAC',
                'business_owner' => 'NIS',
                'tech_owner' => 'CTTL',
                'users' => 'NIS',
                'operational' => true,
                'uses' => 'SERVER',
                'life_span' => Carbon::parse('2025-01-30'),
                'comments' => 'Main production server',
            ],
            [
                'hardware' => 'CANON DS126291',
                'infra' => 'Camera',
                'serial_number' => '5161B009AA-K',
                'model' => 'Canon EOS 1200D',
                'quantity' => 5,
                'available_in_stock' => 3,
                'warranty_upto' => '2025-01-30',
                'support_amc_valid_upto' => '2025-01-30',
                'location' => 'Dutse',
                'oem' => 'Logitec',
                'vendor' => 'Logitec',
                'product_cost' => 45000.00,
                'amc_support_cost' => 5000.00,
                'cost_paid_status' => 'Paid',
                'function_area_project' => 'CERPAC',
                'business_owner' => 'NIS',
                'tech_owner' => 'CTTL',
                'users' => 'NIS',
                'operational' => true,
                'uses' => 'Biometric',
                'life_span' => Carbon::parse('2026-01-30'),
                'comments' => 'Biometric camera',
            ],
            [
                'hardware' => 'System Unit CPU',
                'infra' => 'CPU',
                'serial_number' => 'DF2DTS1',
                'model' => 'Lenovo Desktop',
                'quantity' => 20,
                'available_in_stock' => 15,
                'warranty_upto' => '2026-01-30',
                'support_amc_valid_upto' => '2026-01-30',
                'location' => 'Dutse',
                'oem' => 'Lenovo',
                'vendor' => 'Lenovo',
                'product_cost' => 80000.00,
                'amc_support_cost' => 8000.00,
                'cost_paid_status' => 'Paid',
                'function_area_project' => 'CERPAC',
                'business_owner' => 'NIS',
                'tech_owner' => 'CTTL',
                'users' => 'NIS',
                'operational' => true,
                'uses' => 'Data Entry',
                'life_span' => Carbon::parse('2027-01-30'),
                'comments' => 'Desktop computers for data entry',
            ],
            [
                'hardware' => 'System Unit CPU',
                'infra' => 'CPU',
                'serial_number' => '8M0DTS1',
                'model' => 'Lenovo Desktop',
                'quantity' => 10,
                'available_in_stock' => 8,
                'warranty_upto' => '2027-01-30',
                'support_amc_valid_upto' => '2027-01-30',
                'location' => 'Dutse',
                'oem' => 'Lenovo',
                'vendor' => 'Lenovo',
                'product_cost' => 80000.00,
                'amc_support_cost' => 8000.00,
                'cost_paid_status' => 'Paid',
                'function_area_project' => 'CERPAC',
                'business_owner' => 'NIS',
                'tech_owner' => 'CTTL',
                'users' => 'NIS',
                'operational' => true,
                'uses' => 'NIS Authorization',
                'life_span' => Carbon::parse('2028-01-30'),
                'comments' => 'NIS authorization systems',
            ],
            [
                'hardware' => 'System Unit CPU',
                'infra' => 'CPU',
                'serial_number' => 'FHXDTS1',
                'model' => 'Lenovo Desktop',
                'quantity' => 8,
                'available_in_stock' => 6,
                'warranty_upto' => '2028-01-30',
                'support_amc_valid_upto' => '2028-01-30',
                'location' => 'Dutse',
                'oem' => 'Lenovo',
                'vendor' => 'Lenovo',
                'product_cost' => 80000.00,
                'amc_support_cost' => 8000.00,
                'cost_paid_status' => 'Paid',
                'function_area_project' => 'CERPAC',
                'business_owner' => 'NIS',
                'tech_owner' => 'CTTL',
                'users' => 'NIS',
                'operational' => true,
                'uses' => 'CTTL Authorization',
                'life_span' => Carbon::parse('2029-01-30'),
                'comments' => 'CTTL authorization systems',
            ],
        ];

        foreach ($hardwareData as $data) {
            HardwareInventory::create($data);
        }
    }
}