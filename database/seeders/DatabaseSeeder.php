<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            /*SEHARUSNYA BEGINI, TAPI DIUBAH CHATGPT
            RolePermissionSeeder::class,
            LocationSeeder::class,
            */

            LocationSeeder::class,
            RolePermissionSeeder::class,
        ]);
    }
}
