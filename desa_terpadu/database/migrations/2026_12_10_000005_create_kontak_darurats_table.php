<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontak_darurats', function (Blueprint $table) {
            $table->id('id_kontak_darurat');
            $table->string('kategori', 50); // babinsa, bhabinkamtibmas, ambulan, damkar, lainnya
            $table->string('nama_instansi', 150);
            $table->string('nama_petugas', 150)->nullable();
            $table->string('nomor_telepon', 60);
            $table->string('alamat_pos', 255)->nullable();
            $table->string('keterangan', 255)->nullable();
            $table->unsignedInteger('urutan')->default(1);
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontak_darurats');
    }
};
