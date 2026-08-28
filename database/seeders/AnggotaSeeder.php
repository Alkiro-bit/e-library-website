<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $anggota = [
            ['nis' => '14146', 'nama_lengkap' => 'Altaf Azka Aviantara', 'kelas' => 'XII RPL 1', 'password' => 'password'],
            ['nis' => '14156', 'nama_lengkap' => 'Gazhy Arkana Pramudito', 'kelas' => 'XII RPL 1', 'password' => 'password'],
            ['nis' => '14144', 'nama_lengkap' => 'Ahmad Aliffansyah', 'kelas' => 'XII RPL 1', 'password' => 'password'],
            ['nis' => '14145', 'nama_lengkap' => 'Aidhil Fahim Mubarraq', 'kelas' => 'XII RPL 1', 'password' => 'password'],
            ['nis' => '14169', 'nama_lengkap' => 'Neina Khairani', 'kelas' => 'XII RPL 1', 'password' => 'password'],
        ];

        foreach ($anggota as $a) {
            Anggota::create([
                'nis'           => $a['nis'],
                'nama_lengkap'  => $a['nama_lengkap'],
                'kelas'         => $a['kelas'],
                'password'      => bcrypt($a['password']),
            ]);
        }
    }
}