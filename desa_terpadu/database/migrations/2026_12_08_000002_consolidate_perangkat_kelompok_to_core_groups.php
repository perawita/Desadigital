<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('perangkat_desas')) {
            DB::table('perangkat_desas')
                ->where('kelompok', 'urusan')
                ->update(['kelompok' => 'sekretariat']);
        }

        if (Schema::hasTable('catatan_perangkats')) {
            DB::table('catatan_perangkats')
                ->where('kategori_role', 'urusan')
                ->update(['kategori_role' => 'sekretariat']);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('perangkat_desas')) {
            DB::table('perangkat_desas')
                ->where('kelompok', 'sekretariat')
                ->where('jabatan', 'like', 'Kepala Urusan%')
                ->update(['kelompok' => 'urusan']);
        }

        if (Schema::hasTable('catatan_perangkats')) {
            // Cannot distinguish original sekretariat vs urusan catatan safely on rollback.
        }
    }
};
