<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;
use App\Models\Buku;
use Carbon\Carbon;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure buku exists
        $buku1 = Buku::where('isbn', '978-602-0000-01-1')->first(); // Perempuan di Titik Nol
        $buku2 = Buku::where('isbn', '978-602-0000-05-5')->first(); // The Alchemist

        if (!$buku1 || !$buku2) {
            $this->command->warn('Required books not found, skipping PeminjamanSeeder');
            return;
        }

        $peminjaman = [
            [
                'nis'             => '14146',
                'isbn'            => '978-602-0000-01-1',
                'id_pegawai'      => null,
                'kode_unik'       => 'ABC123XY',
                'waktu_pengajuan' => Carbon::now()->subDays(2),
                'batas_waktu'     => null,
                'durasi_hari'     => 7,
                'status'          => 'menunggu',
            ],
            [
                'nis'             => '14156',
                'isbn'            => '978-602-0000-05-5',
                'id_pegawai'      => 'PGW-001',
                'kode_unik'       => 'DEF456ZW',
                'waktu_pengajuan' => Carbon::now()->subDays(5),
                'batas_waktu'     => Carbon::now()->addDays(2),
                'durasi_hari'     => 7,
                'status'          => 'aktif',
            ],
            [
                'nis'             => '14144',
                'isbn'            => '978-602-0000-01-1',
                'id_pegawai'      => 'PGW-001',
                'kode_unik'       => 'GHI789QP',
                'waktu_pengajuan' => Carbon::now()->subDays(12),
                'batas_waktu'     => Carbon::now()->subDays(5),
                'durasi_hari'     => 7,
                'status'          => 'terlambat',
            ],
        ];

        foreach ($peminjaman as $p) {
            Peminjaman::create($p);
        }

        // Update buku availability based on active loans
        Buku::where('isbn', '978-602-0000-01-1')->update(['tersedia' => false]);
        Buku::where('isbn', '978-602-0000-05-5')->update(['tersedia' => false]);
    }
}