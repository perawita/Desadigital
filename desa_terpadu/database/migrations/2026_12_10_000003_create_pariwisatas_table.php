<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pariwisatas', function (Blueprint $table) {
            $table->id('id_pariwisata');
            $table->unsignedBigInteger('id_penduduk')->nullable()->index();
            $table->string('nama_wisata', 150);
            $table->string('kategori', 80)->nullable();
            $table->string('pengelola_nama', 150);
            $table->string('pengelola_nik', 32);
            $table->string('lokasi', 255);
            $table->string('kontak_pengelola', 100)->nullable();
            $table->string('jam_buka', 100)->nullable();
            $table->string('harga_tiket', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->json('galeri')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pariwisatas');
    }
};
