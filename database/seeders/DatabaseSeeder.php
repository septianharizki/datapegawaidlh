<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder

{
    public function run(): void
    {
        $this->call([
            UnitKerjaSeeder::class,
            RoleAndUserSeeder::class,
            PegawaiSeeder::class,
        ]);
    }
}