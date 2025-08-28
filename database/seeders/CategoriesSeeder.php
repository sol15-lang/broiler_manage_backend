<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categories;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        // Feed types
        Categories::create(['category_type' => 'feed', 'name' => 'C1 Starter Feed']);
        Categories::create(['category_type' => 'feed', 'name' => 'C2 Grower Feed']);
        Categories::create(['category_type' => 'feed', 'name' => 'C3 Finisher Feed']);
        Categories::create(['category_type' => 'feed', 'name' => 'Supplements']);

        // Medicine types
        Categories::create(['category_type' => 'medicine', 'name' => 'Antibiotic']);
        Categories::create(['category_type' => 'medicine', 'name' => 'Vaccine']);
        Categories::create(['category_type' => 'medicine', 'name' => 'Vitamin']);
        Categories::create(['category_type' => 'medicine', 'name' => 'Dewormer']);

        // Equipment types
        Categories::create(['category_type' => 'equipment', 'name' => 'Feeders']);
        Categories::create(['category_type' => 'equipment', 'name' => 'Drinkers']);
        Categories::create(['category_type' => 'equipment', 'name' => 'Heater']);
        Categories::create(['category_type' => 'equipment', 'name' => 'Weghing Scale']);

        Categories::create(['category_type' => 'general', 'name' => 'Transport']);
        Categories::create(['category_type' => 'general', 'name' => 'Electricity']);
        Categories::create(['category_type' => 'general', 'name' => 'Water']);
        Categories::create(['category_type' => 'general', 'name' => 'Labor']);
        Categories::create(['category_type' => 'general', 'name' => 'Chicks']);
    }
}
