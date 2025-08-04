<?php

namespace Database\Seeders;

use App\Models\feed_types;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeedTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        feed_types::create([
           'type'=>'C1(Starters Feed)'
       ]);
       feed_types::create([
           'type'=>'C2(Growers Feed)'
       ]);
       feed_types::create([
           'type'=>'C3(Finishers Feed)'
       ]);
    }
}
