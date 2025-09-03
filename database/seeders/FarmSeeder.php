<?php

namespace Database\Seeders;

use App\Models\Farms;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FarmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Farms::create([
            'name' => 'GreenField Farm',
            'location_id'=> 13
        ]);
        Farms::create([
            'name' => 'Sunrise Poultry',
            'location_id'=> 2
        ]);
        Farms::create([
            'name' => 'Highland Agro',
            'location_id'=> 3
        ]);
    }
}
