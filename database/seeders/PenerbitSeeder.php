<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penerbit;

class PenerbitSeeder extends Seeder
{
    public function run(): void
    {
        $penerbit = [
            ['id_penerbit' => 'PNB-001', 'nama_penerbit' => 'Yayasan Pustaka Obor'],
            ['id_penerbit' => 'PNB-002', 'nama_penerbit' => 'Self Published'],
            ['id_penerbit' => 'PNB-003', 'nama_penerbit' => 'Gramedia'],
            ['id_penerbit' => 'PNB-004', 'nama_penerbit' => 'HarperOne'],
            ['id_penerbit' => 'PNB-005', 'nama_penerbit' => 'Faber & Faber'],
        ];

        foreach ($penerbit as $p) {
            Penerbit::create($p);
        }
    }
}