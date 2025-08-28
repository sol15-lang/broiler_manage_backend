<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Location::create(['name' => 'Baringo']);
        Location::create(['name' => 'Bomet']);
        Location::create(['name' => 'Bungoma']);
        Location::create(['name' => 'Busia']);
        Location::create(['name' => 'Elgeyo-Marakwet']);
        Location::create(['name' => 'Embu']);
        Location::create(['name' => 'Garissa']);
        Location::create(['name' => 'Homa Bay']);
        Location::create(['name' => 'Isiolo']);
        Location::create(['name' => 'Kajiado']);
        Location::create(['name' => 'Kakamega']);
        Location::create(['name' => 'Kericho']);
        Location::create(['name' => 'Kiambu']);
        Location::create(['name' => 'Kilifi']);
        Location::create(['name' => 'Kirinyaga']);
        Location::create(['name' => 'Kisii']);
        Location::create(['name' => 'Kisumu']);
        Location::create(['name' => 'Kitui']);
        Location::create(['name' => 'Kwale']);
        Location::create(['name' => 'Laikipia']);
        Location::create(['name' => 'Lamu']);
        Location::create(['name' => 'Machakos']);
        Location::create(['name' => 'Makueni']);
        Location::create(['name' => 'Mandera']);
        Location::create(['name' => 'Marsabit']);
        Location::create(['name' => 'Meru']);
        Location::create(['name' => 'Migori']);
        Location::create(['name' => 'Mombasa']);
        Location::create(['name' => "Murang'a"]);
        Location::create(['name' => 'Nairobi']);
        Location::create(['name' => 'Nakuru']);
        Location::create(['name' => 'Nandi']);
        Location::create(['name' => 'Narok']);
        Location::create(['name' => 'Nyamira']);
        Location::create(['name' => 'Nyandarua']);
        Location::create(['name' => 'Nyeri']);
        Location::create(['name' => 'Samburu']);
        Location::create(['name' => 'Siaya']);
        Location::create(['name' => 'Taita-Taveta']);
        Location::create(['name' => 'Tana River']);
        Location::create(['name' => 'Tharaka-Nithi']);
        Location::create(['name' => 'Trans Nzoia']);
        Location::create(['name' => 'Turkana']);
        Location::create(['name' => 'Uasin Gishu']);
        Location::create(['name' => 'Vihiga']);
        Location::create(['name' => 'Wajir']);
        Location::create(['name' => 'West Pokot']);
    }
}
