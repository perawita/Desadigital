<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mading_desas', function (Blueprint $table) {
            $table->id('id_mading');
            $table->string('judul', 200);
            $table->string('kategori', 80)->default('Informasi');
            $table->string('ringkasan', 400)->nullable();
            $table->text('konten');
            $table->string('gambar', 255)->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->string('penulis', 120)->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mading_desas');
    }
};
