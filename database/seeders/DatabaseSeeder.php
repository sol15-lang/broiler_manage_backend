<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\LocationsSeeder as SeedersLocationsSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use LocationsSeeder;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    $this->call(RolesSeeder::class);
    $this->call(LocationSeeder::class);
    $this->call(FarmSeeder::class);
    $this->call(UsersSeeder::class);
    $this->call(CategoriesSeeder::class);
    $this->call(BroilerSeeder::class);
    $this->call(InventoriesSeeder::class);
    $this->call(DailyReportsSeeder::class);
    $this->call(ExpensesSeeder::class);
    $this->call(SalesSeeder::class);
    $this->call(LocalsaleSeeder::class);
  }
}
