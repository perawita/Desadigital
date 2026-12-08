<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disposisi_pimpinans', function (Blueprint $table) {
            $table->id('id_disposisi');
            $table->unsignedBigInteger('pengirim_id')->index();
            $table->string('pengirim_jabatan', 120);
            $table->unsignedBigInteger('tujuan_perangkat_id')->nullable()->index();
            $table->string('judul', 200);
            $table->text('instruksi');
            $table->string('prioritas', 20)->default('Normal'); // Normal, Penting, Segera
            $table->date('batas_waktu')->nullable();
            $table->string('status', 20)->default('Menunggu'); // Menunggu, Diproses, Selesai
            $table->text('catatan_tindak_lanjut')->nullable();
            $table->unsignedBigInteger('ditindaklanjuti_oleh')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();
        });

        Schema::create('catatan_perangkats', function (Blueprint $table) {
            $table->id('id_catatan');
            $table->unsignedBigInteger('id_user')->index();
            $table->unsignedBigInteger('id_perangkat')->nullable()->index();
            $table->string('kategori_role', 40)->index(); // sekretariat, urusan, pelaksana_teknis, kewilayahan, staf
            $table->string('jenis_aktivitas', 100);
            $table->string('wilayah', 100)->nullable();
            $table->string('judul', 200);
            $table->text('deskripsi');
            $table->date('tanggal');
            $table->string('status', 20)->default('Berjalan'); // Direncanakan, Berjalan, Selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_perangkats');
        Schema::dropIfExists('disposisi_pimpinans');
    }
};
