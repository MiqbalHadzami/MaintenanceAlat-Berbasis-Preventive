<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil WilayahSeeder di sini bersama seeder lainnya jika ada
        $this->call([
            WilayahSeeder::class,
            AlatSeeder::class,
            UserSeeder::class,
        ]);
    }
}
