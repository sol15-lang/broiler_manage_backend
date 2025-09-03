<?php

namespace Database\Seeders;

use App\Models\Broiler;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BroilerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Broiler::create([
            'farm_id' => 1,
            'batch_name' => 'Batch A',
            'quantity' => 500,
            'arrival_date' => '2025-08-01',
            'age_in_days' => 30,
            'status' => 'active',
            'total_sales' => 0,
        ]);

        Broiler::create([
            'farm_id' => 2,
            'batch_name' => 'Batch B',
            'quantity' => 300,
            'arrival_date' => '2025-07-20',
            'age_in_days' => 45,
            'status' => 'active',
            'total_sales' => 0,
        ]);

        Broiler::create([
            'farm_id' => 1,
            'batch_name' => 'Batch C',
            'quantity' => 200,
            'arrival_date' => '2025-06-15',
            'age_in_days' => 75,
            'status' => 'sold',
            'total_sales' => 150000.00,
        ]);
    }
}
