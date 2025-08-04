<?php

namespace Database\Seeders;

use App\Models\UnitKerja;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UnitKerjaSeeder extends Seeder
{
    public function run(): void
    {
        UnitKerja::create([
            'nama_unit_kerja' => 'Dinas Lingkungan Hidup Kota Bandar Lampung',
            'deskripsi' => 'Unit kerja induk.'
        ]);

        UnitKerja::create([
            'nama_unit_kerja' => 'UPT Pengelolaan Sampah Kecamatan Panjang',
            'deskripsi' => 'Unit Pelaksana Teknis di Kecamatan Panjang.'
        ]);
    }
}
