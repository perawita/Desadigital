<?php

use App\Models\PerangkatDesa;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('perangkat_desas') || !Schema::hasTable('users')) {
            return;
        }

        $allowedJabatans = ['Kepala Desa', 'Sekretaris Desa', 'Staf Desa'];

        $extraIds = DB::table('perangkat_desas')
            ->whereNotIn('jabatan', $allowedJabatans)
            ->pluck('id_perangkat')
            ->all();

        if (!empty($extraIds)) {
            if (Schema::hasTable('disposisi_pimpinans')) {
                DB::table('disposisi_pimpinans')
                    ->whereIn('tujuan_perangkat_id', $extraIds)
                    ->update(['tujuan_perangkat_id' => null]);
            }

            if (Schema::hasTable('catatan_perangkats')) {
                DB::table('catatan_perangkats')
                    ->whereIn('id_perangkat', $extraIds)
                    ->delete();
            }

            DB::table('users')
                ->where('role', 'staf_desa')
                ->whereIn('id_perangkat', $extraIds)
                ->delete();

            DB::table('perangkat_desas')
                ->whereIn('id_perangkat', $extraIds)
                ->delete();
        }

        // Pastikan hanya 3 jabatan kantor desa + akun loginnya (Kades, Sekdes, Staf Desa) serta Warga
        $kades = PerangkatDesa::firstOrCreate(
            ['kelompok' => PerangkatDesa::KELOMPOK_PIMPINAN, 'jabatan' => 'Kepala Desa'],
            ['wilayah' => null, 'parent_id' => null, 'urutan' => 1, 'aktif' => true]
        );

        $sekdes = PerangkatDesa::firstOrCreate(
            ['kelompok' => PerangkatDesa::KELOMPOK_SEKRETARIAT, 'jabatan' => 'Sekretaris Desa'],
            ['wilayah' => null, 'parent_id' => $kades->id_perangkat, 'urutan' => 1, 'aktif' => true]
        );

        $staf = PerangkatDesa::firstOrCreate(
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Staf Desa'],
            ['wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 1, 'aktif' => true]
        );

        User::updateOrCreate(
            ['email' => 'kades@desa.com'],
            [
                'name'         => $kades->nama_pegawai ?: 'Kepala Desa Karombo',
                'password'     => Hash::make('password123'),
                'role'         => 'kepala_desa',
                'id_perangkat' => $kades->id_perangkat,
            ]
        );

        $sekdes->ensureLoginAccount();
        $staf->ensureLoginAccount();
    }

    public function down(): void
    {
        // Penghapusan role/jabatan tambahan bersifat permanen.
    }
};
