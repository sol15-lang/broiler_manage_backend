<?php

namespace Database\Seeders;

use App\Models\medicine_types;
use App\Models\medicine_types_types;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicineTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        medicine_types::create([
            'type' => 'Antibiotic'
        ]);
        medicine_types::create([
            'type' => 'Dewormer'
        ]);
        medicine_types::create([
            'type' => 'Vaccine'
        ]);
        medicine_types::create([
            'type' => 'Coccidiostats '
        ]);
    }
}
