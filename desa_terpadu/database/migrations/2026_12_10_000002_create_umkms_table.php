<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkms', function (Blueprint $table) {
            $table->id('id_umkm');
            $table->unsignedBigInteger('id_penduduk')->nullable()->index();
            $table->string('nama_usaha', 150);
            $table->string('kategori', 80)->nullable();
            $table->string('pemilik_nama', 150);
            $table->string('pemilik_nik', 32);
            $table->string('lokasi', 255);
            $table->string('kontak_penjual', 100);
            $table->text('deskripsi')->nullable();
            $table->json('produk')->nullable();
            $table->json('galeri')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkms');
    }
};
