<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dateTime('kode_unik_expires_at')->nullable()->after('kode_unik');
            $table->dateTime('tanggal_kembali')->nullable()->after('batas_waktu');
        });

        DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('menunggu', 'aktif', 'terlambat', 'dikembalikan', 'ditolak', 'menunggu_kembali') NOT NULL DEFAULT 'menunggu'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('menunggu', 'aktif', 'terlambat', 'dikembalikan', 'ditolak') NOT NULL DEFAULT 'menunggu'");

        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['kode_unik_expires_at', 'tanggal_kembali']);
        });
    }
};