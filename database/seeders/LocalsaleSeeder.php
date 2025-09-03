<?php

namespace Database\Seeders;

use App\Models\Localsale;
use Illuminate\Database\Seeder;

class LocalsaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Localsale::create([
            'broiler_id' => 1,
            'date_of_sale' => '2025-08-18',
            'number_of_birds_sold' => 50,
            'cost_per_bird' => 400.00,
        ]);

        Localsale::create([
            'broiler_id' => 2,
            'date_of_sale' => '2025-08-25',
            'number_of_birds_sold' => 80,
            'cost_per_bird' => 380.00,
        ]);

        Localsale::create([
            'broiler_id' => 1,
            'date_of_sale' => '2025-09-02',
            'number_of_birds_sold' => 120,
            'cost_per_bird' => 390.00,
        ]);
    }
}
