<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('menunggu', 'aktif', 'menunggu_kembali', 'terlambat', 'dikembalikan', 'ditolak') NOT NULL DEFAULT 'menunggu'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('menunggu', 'aktif', 'terlambat', 'dikembalikan', 'ditolak') NOT NULL DEFAULT 'menunggu'");
    }
};
