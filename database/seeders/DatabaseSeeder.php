<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            JenisSeeder::class,
            PenulisSeeder::class,
            PenerbitSeeder::class,
            BukuSeeder::class,
            AnggotaSeeder::class,
            PegawaiSeeder::class,
            PeminjamanSeeder::class,
        ]);
    }
}