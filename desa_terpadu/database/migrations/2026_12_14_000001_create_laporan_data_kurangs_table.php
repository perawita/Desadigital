<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_data_kurangs', function (Blueprint $table) {
            $table->id('id_laporan_data');
            $table->unsignedBigInteger('id_user')->nullable()->index();
            $table->unsignedBigInteger('id_penduduk')->nullable()->index();
            $table->unsignedBigInteger('id_pengajuan_surat')->nullable()->index();
            $table->string('no_kk', 16)->nullable();
            $table->json('field_kurang')->nullable();
            $table->json('data_usulan')->nullable();
            $table->text('catatan_warga')->nullable();
            $table->json('dokumen_pendukung')->nullable();
            $table->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_data_kurangs');
    }
};
