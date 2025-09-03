<?php


namespace Database\Seeders;


use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'super_admin@example.com',
            'phone' => '0711222333',
            'password' => '12345678',
            'farm_id' => null,
            'role_id' => 1,
        ]);


        User::create([
            'name' => 'Test Owner',
            'email' => 'test_owner@example.com',
            'phone' => '0711222333',
            'password' => '12345678',
            'farm_id' => 1,
            'role_id' => 2,
        ]);

        User::create([
            'name' => 'Test Manager',
            'email' => 'test_manager@example.com',
            'phone' => '0711222333',
            'password' => '12345678',
            'farm_id' => 1,
            'role_id' => 3,
        ]);
    }
}
