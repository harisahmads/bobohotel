<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //SEHARUSNYA BEGINI TAPI DIUBAH CHATGPT
        /*
        City::factory()->count(300)->create();
        Country::factory()->count(120)->create();
        */

        Country::factory()->count(120)->create();
        City::factory()->count(300)->create();
        
    }
}
