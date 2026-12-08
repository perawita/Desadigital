<?php

namespace Database\Seeders;

use App\Models\PerangkatDesa;
use App\Models\User;
use Illuminate\Database\Seeder;

class PerangkatDesaSeeder extends Seeder
{
    public function run(): void
    {
        $kepalaDesa = PerangkatDesa::firstOrCreate(
            [
                'kelompok' => PerangkatDesa::KELOMPOK_PIMPINAN,
                'jabatan'  => 'Kepala Desa',
            ],
            [
                'wilayah'      => null,
                'nama_pegawai' => null,
                'foto'         => null,
                'parent_id'    => null,
                'urutan'       => 1,
                'aktif'        => true,
            ]
        );

        User::where('role', 'kepala_desa')
            ->whereNull('id_perangkat')
            ->update(['id_perangkat' => $kepalaDesa->id_perangkat]);

        $sekretarisDesa = PerangkatDesa::firstOrCreate(
            [
                'kelompok' => PerangkatDesa::KELOMPOK_SEKRETARIAT,
                'jabatan'  => 'Sekretaris Desa',
            ],
            [
                'wilayah'      => null,
                'nama_pegawai' => null,
                'foto'         => null,
                'parent_id'    => $kepalaDesa->id_perangkat,
                'urutan'       => 1,
                'aktif'        => true,
            ]
        );

        PerangkatDesa::firstOrCreate(
            [
                'kelompok' => PerangkatDesa::KELOMPOK_STAF,
                'jabatan'  => 'Staf Desa',
            ],
            [
                'wilayah'      => null,
                'nama_pegawai' => null,
                'foto'         => null,
                'parent_id'    => $sekretarisDesa->id_perangkat,
                'urutan'       => 1,
                'aktif'        => true,
            ]
        );

        PerangkatDesa::where('aktif', true)
            ->orderBy('id_perangkat')
            ->get()
            ->each(static fn (PerangkatDesa $perangkat) => $perangkat->ensureLoginAccount());
    }
}
