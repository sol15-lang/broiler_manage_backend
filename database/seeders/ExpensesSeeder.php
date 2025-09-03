<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Expenses;

class ExpensesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Example 1: Feed expense
        Expenses::create([
            'broiler_id' => 1,               // assumes a broiler batch exists
            'category_id' => 1,              // C1 Starter Feed (from CategoriesSeeder)
            'amount' => 5000.00,
            'quantity' => 100,
            'unit' => 'kg',
            'expense_date' => '2025-09-01',
            'notes' => 'Purchased starter feed for week 1',
        ]);

        // Example 2: Medicine expense
        Expenses::create([
            'broiler_id' => 1,
            'category_id' => 5,              // Antibiotic
            'amount' => 1200.00,
            'quantity' => 10,
            'unit' => 'bottles',
            'expense_date' => '2025-09-02',
            'notes' => 'Antibiotic for broiler vaccination program',
        ]);

        // Example 3: General expense
        Expenses::create([
            'broiler_id' => 2,
            'category_id' => 13,             // Electricity (from CategoriesSeeder)
            'amount' => 3000.00,
            'quantity' => 0,
            'unit' => null,
            'expense_date' => '2025-09-03',
            'notes' => 'Electricity bill for broiler house',
        ]);
    }
}
