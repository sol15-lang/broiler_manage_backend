<?php

namespace Database\Seeders;

use App\Models\Sales;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sales::create([
            'broiler_id' => 1,
            'date_of_sale' => '2025-08-15',
            'number_of_birds_sold' => 100,
            'number_of_birds_per_crate' => 10,
            'total_weight' => 250.50,
            'mortality' => 2,
            'weight_of_mortality' => 5.20,
            'weight_of_crate' => 1.20,
            'cost_per_bird' => 350.00,
        ]);

        Sales::create([
            'broiler_id' => 2,
            'date_of_sale' => '2025-08-20',
            'number_of_birds_sold' => 150,
            'number_of_birds_per_crate' => 15,
            'total_weight' => 360.75,
            'mortality' => 3,
            'weight_of_mortality' => 7.50,
            'weight_of_crate' => 1.25,
            'cost_per_bird' => 340.00,
        ]);

        Sales::create([
            'broiler_id' => 1,
            'date_of_sale' => '2025-09-01',
            'number_of_birds_sold' => 200,
            'number_of_birds_per_crate' => 20,
            'total_weight' => 480.00,
            'mortality' => 5,
            'weight_of_mortality' => 12.00,
            'weight_of_crate' => 1.30,
            'cost_per_bird' => 360.00,
        ]);
    }
}
