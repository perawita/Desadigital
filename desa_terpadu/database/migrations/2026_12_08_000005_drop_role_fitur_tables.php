<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('catatan_perangkats');
        Schema::dropIfExists('disposisi_pimpinans');
    }

    public function down(): void
    {
        // Tabel fitur tugas dan ruang jabatan telah dihapus permanen.
    }
};
