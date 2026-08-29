<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $pegawai = [
            ['id_pegawai' => 'PGW-001', 'nama' => 'Admin Perpustakaan', 'password' => 'admin123'],
            ['id_pegawai' => 'PGW-002', 'nama' => 'Petugas 1', 'password' => 'admin123'],
        ];

        foreach ($pegawai as $p) {
            Pegawai::create([
                'id_pegawai' => $p['id_pegawai'],
                'nama'       => $p['nama'],
                'password'   => bcrypt($p['password']),
            ]);
        }
    }
}