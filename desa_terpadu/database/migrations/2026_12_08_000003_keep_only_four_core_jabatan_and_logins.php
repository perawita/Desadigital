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

        $coreJabatans = [
            'Kepala Desa',
            'Sekretaris Desa',
            'Kepala Seksi (Pelaksana Teknis)',
            'Kepala Dusun (Pelaksana Kewilayahan)',
        ];

        $extraPerangkatIds = DB::table('perangkat_desas')
            ->whereNotIn('jabatan', $coreJabatans)
            ->pluck('id_perangkat')
            ->all();

        if (!empty($extraPerangkatIds)) {
            if (Schema::hasTable('disposisi_pimpinans')) {
                DB::table('disposisi_pimpinans')
                    ->whereIn('tujuan_perangkat_id', $extraPerangkatIds)
                    ->update(['tujuan_perangkat_id' => null]);
            }

            if (Schema::hasTable('catatan_perangkats')) {
                DB::table('catatan_perangkats')
                    ->whereIn('id_perangkat', $extraPerangkatIds)
                    ->delete();
            }

            DB::table('users')
                ->where('role', 'staf_desa')
                ->whereIn('id_perangkat', $extraPerangkatIds)
                ->delete();

            DB::table('perangkat_desas')
                ->whereIn('id_perangkat', $extraPerangkatIds)
                ->delete();
        }

        // Pastikan 4 jabatan inti tersedia beserta akun login masing-masing
        $kades = PerangkatDesa::firstOrCreate(
            ['kelompok' => PerangkatDesa::KELOMPOK_PIMPINAN, 'jabatan' => 'Kepala Desa'],
            ['wilayah' => null, 'parent_id' => null, 'urutan' => 1, 'aktif' => true]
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

        foreach (PerangkatDesa::defaultDefinitions() as $def) {
            if ($def['kelompok'] === PerangkatDesa::KELOMPOK_PIMPINAN) {
                continue;
            }

            $perangkat = PerangkatDesa::firstOrCreate(
                ['kelompok' => $def['kelompok'], 'jabatan' => $def['jabatan']],
                [
                    'wilayah'   => $def['wilayah'],
                    'parent_id' => $kades->id_perangkat,
                    'urutan'    => $def['urutan'],
                    'aktif'     => true,
                ]
            );

            $perangkat->ensureLoginAccount();
        }
    }

    public function down(): void
    {
        // Data perangkat tambahan yang dihapus tidak dapat dipulihkan secara otomatis.
    }
};
