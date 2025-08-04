<?php

namespace Database\Seeders;

use App\Models\equipment_types;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EquipmentTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        equipment_types::create([
            'type' => 'Brooders/Heaters'
        ]);
        equipment_types::create([
            'type' => 'Chick trays'
        ]);
        equipment_types::create([
            'type' => 'Bell Feeders'
        ]);
        equipment_types::create([
            'type' => 'Trough Feeders'
        ]);
        equipment_types::create([
            'type' => 'Automatic Feeders'
        ]);
        equipment_types::create([
            'type' => 'Bell Feeders'
        ]);
        equipment_types::create([
            'type' => 'Nipple Feeders'
        ]);
        equipment_types::create([
            'type' => 'Sprayer'
        ]);
        equipment_types::create([
            'type' => ' Weighing Scale'
        ]);
        equipment_types::create([
            'type' => 'Generator/Solar Backup'
        ]);
    }
}
