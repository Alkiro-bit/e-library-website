<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->string('isbn', 30)->primary();
            $table->string('judul', 255);
            $table->string('cover', 500);
            $table->string('edisi', 100)->nullable();
            $table->string('deskripsi_fisik', 255)->nullable();
            $table->string('bahasa', 50)->nullable();
            $table->boolean('tersedia')->default(true);
            $table->string('id_jenis', 10);
            $table->string('id_penulis', 10);
            $table->string('id_penerbit', 10);
            $table->timestamps();

            $table->foreign('id_jenis')->references('id_jenis')->on('jenis')->onDelete('restrict');
            $table->foreign('id_penulis')->references('id_penulis')->on('penulis')->onDelete('restrict');
            $table->foreign('id_penerbit')->references('id_penerbit')->on('penerbit')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};