<?php

namespace Database\Seeders;

use App\Models\Inventories;
use Illuminate\Database\Seeder;

class InventoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Assuming broiler_id 1 and 2 already exist in broilers table

        // Feed inventory (C1 Starter Feed = category_id 1)
        Inventories::create([
            'broiler_id' => 1,
            'category_id' => 1, // C1 Starter Feed
            'quantity' => 100,
            'unit' => 'sacks',
        ]);

        // Medicine inventory (Antibiotic = category_id 5)
        Inventories::create([
            'broiler_id' => 1,
            'category_id' => 5, // Antibiotic
            'quantity' => 20,
            'unit' => 'bottles',
        ]);

        // Feed inventory for another broiler (C2 Grower Feed = category_id 2)
        Inventories::create([
            'broiler_id' => 2,
            'category_id' => 2, // C2 Grower Feed
            'quantity' => 200,
            'unit' => 'sacks',
        ]);

        // Equipment inventory (Drinkers = category_id 10)
        Inventories::create([
            'broiler_id' => 2,
            'category_id' => 10, // Drinkers
            'quantity' => 15,
            'unit' => 'pieces',
        ]);
    }
}
