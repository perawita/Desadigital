<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perangkat_desas', function (Blueprint $table) {
            $table->id('id_perangkat');
            $table->string('kelompok', 40)->index(); // pimpinan, sekretariat, urusan, pelaksana_teknis, kewilayahan
            $table->string('jabatan', 150);
            $table->string('wilayah', 100)->nullable();
            $table->string('nama_pegawai', 150)->nullable();
            $table->string('nipd', 50)->nullable();
            $table->string('foto', 255)->nullable();
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkat_desas');
    }
};
