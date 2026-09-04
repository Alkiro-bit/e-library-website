<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->string('penulis')->nullable();
            $table->string('penerbit')->nullable();
        });

        DB::statement("UPDATE buku SET penulis = (SELECT nama_penulis FROM penulis WHERE penulis.id_penulis = buku.id_penulis)");
        DB::statement("UPDATE buku SET penerbit = (SELECT nama_penerbit FROM penerbit WHERE penerbit.id_penerbit = buku.id_penerbit)");

        Schema::table('buku', function (Blueprint $table) {
            $table->dropForeign(['id_penulis']);
            $table->dropForeign(['id_penerbit']);
            $table->dropColumn(['id_penulis', 'id_penerbit']);
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->string('id_penulis', 10)->nullable();
            $table->string('id_penerbit', 10)->nullable();
            $table->foreign('id_penulis')->references('id_penulis')->on('penulis')->onDelete('restrict');
            $table->foreign('id_penerbit')->references('id_penerbit')->on('penerbit')->onDelete('restrict');
        });

        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn(['penulis', 'penerbit']);
        });
    }
};