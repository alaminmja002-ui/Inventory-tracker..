<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateSoftwareLocationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = ['Dutse', 'Abuja', 'Delhi', 'Lagos', 'Kano'];
        
        $softwareItems = DB::table('software_inventories')->get();
        
        foreach ($softwareItems as $index => $item) {
            DB::table('software_inventories')
                ->where('id', $item->id)
                ->update([
                    'location' => $locations[$index % count($locations)]
                ]);
        }
    }
}