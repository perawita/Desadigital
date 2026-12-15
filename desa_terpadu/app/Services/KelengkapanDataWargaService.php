<?php

namespace App\Services;

use App\Models\Penduduk;
use Illuminate\Support\Collection;

class KelengkapanDataWargaService
{
    /**
     * Evaluasi kelengkapan data penduduk, validasi No. KK, dan anggota keluarga 1 KK.
     *
     * @return array{
     *     is_complete: bool,
     *     persyaratan_otomatis: bool,
     *     no_kk: string,
     *     no_kk_valid: bool,
     *     missing_fields: array<int, array{key: string, label: string, detail: string}>,
     *     checks: array<int, array{key: string, label: string, ok: bool, value: string}>,
     *     family_members: Collection<int, Penduduk>,
     *     family_issues: array<int, string>,
     *     summary_status: string
     * }
     */
    public function check(?Penduduk $penduduk, ?string $overrideNoKk = null): array
    {
        if (!$penduduk) {
            return [
                'is_complete'          => false,
                'persyaratan_otomatis' => false,
                'no_kk'                => '',
                'no_kk_valid'          => false,
                'missing_fields'       => [
                    ['key' => 'penduduk', 'label' => 'Data Penduduk', 'detail' => 'Akun belum tertaut dengan data NIK penduduk.'],
                ],
                'checks'               => [],
                'family_members'       => collect(),
                'family_issues'        => ['Data penduduk belum tertaut.'],
                'summary_status'       => 'Perlu Pelengkapan Data',
            ];
        }

        $noKk = trim((string) ($overrideNoKk !== null ? $overrideNoKk : $penduduk->no_kk));
        $noKkDigits = preg_replace('/\D/', '', $noKk) ?? '';
        $noKkValid = strlen($noKkDigits) === 16;

        $nikDigits = preg_replace('/\D/', '', (string) $penduduk->no_nik) ?? '';
        $hasAlamat = !empty(trim((string) $penduduk->alamat))
            || !empty(trim((string) $penduduk->dusun))
            || $penduduk->alamat_lengkap !== '-';

        $checks = [
            [
                'key'   => 'no_nik',
                'label' => 'NIK (16 Digit)',
                'ok'    => strlen($nikDigits) === 16,
                'value' => $penduduk->no_nik ?: '-',
            ],
            [
                'key'   => 'no_kk',
                'label' => 'Nomor KK (16 Digit)',
                'ok'    => $noKkValid,
                'value' => $noKk !== '' ? $noKk : '-',
            ],
            [
                'key'   => 'nama',
                'label' => 'Nama Lengkap',
                'ok'    => !empty(trim((string) $penduduk->nama)),
                'value' => $penduduk->nama ?: '-',
            ],
            [
                'key'   => 'ttl',
                'label' => 'Tempat & Tanggal Lahir',
                'ok'    => !empty(trim((string) $penduduk->tempat_lahir)) && !empty($penduduk->tgl_lahir),
                'value' => trim(($penduduk->tempat_lahir ?: '-') . ' / ' . ($penduduk->tgl_lahir?->format('d-m-Y') ?? '-')),
            ],
            [
                'key'   => 'jenis_kelamin',
                'label' => 'Jenis Kelamin',
                'ok'    => !empty(trim((string) $penduduk->jenis_kelamin)),
                'value' => $penduduk->jenis_kelamin ?: '-',
            ],
            [
                'key'   => 'agama',
                'label' => 'Agama',
                'ok'    => !empty(trim((string) $penduduk->agama)),
                'value' => $penduduk->agama ?: '-',
            ],
            [
                'key'   => 'status_perkawinan',
                'label' => 'Status Perkawinan',
                'ok'    => !empty(trim((string) $penduduk->status_perkawinan)),
                'value' => $penduduk->status_perkawinan ?: '-',
            ],
            [
                'key'   => 'pekerjaan',
                'label' => 'Pekerjaan',
                'ok'    => !empty(trim((string) $penduduk->pekerjaan)),
                'value' => $penduduk->pekerjaan ?: '-',
            ],
            [
                'key'   => 'alamat',
                'label' => 'Alamat / Dusun',
                'ok'    => $hasAlamat,
                'value' => $penduduk->alamat_lengkap !== '-' ? $penduduk->alamat_lengkap : '-',
            ],
        ];

        $familyMembers = collect();
        $familyIssues = [];

        if ($noKkValid) {
            $familyMembers = Penduduk::where('no_kk', $noKkDigits)
                ->orderBy('no_urut')
                ->orderBy('id_penduduk')
                ->get();

            if ($familyMembers->isEmpty()) {
                $familyIssues[] = "Tidak ditemukan anggota keluarga terdaftar dengan Nomor KK {$noKkDigits}.";
            } else {
                foreach ($familyMembers as $member) {
                    $memberNik = preg_replace('/\D/', '', (string) $member->no_nik) ?? '';
                    if (strlen($memberNik) !== 16 || empty(trim((string) $member->status_dalam_keluarga))) {
                        $familyIssues[] = "Data anggota keluarga \"{$member->nama}\" belum lengkap (NIK / status hubungan keluarga).";
                    }
                }
            }
        } else {
            $familyIssues[] = 'Nomor KK harus 16 digit angka untuk memverifikasi daftar anggota keluarga.';
        }

        $checks[] = [
            'key'   => 'anggota_keluarga',
            'label' => 'Verifikasi Anggota Keluarga (1 KK)',
            'ok'    => $noKkValid && $familyMembers->isNotEmpty() && empty($familyIssues),
            'value' => $familyMembers->isNotEmpty() ? $familyMembers->count() . ' anggota tercatat' : 'Belum terverifikasi',
        ];

        $missingFields = [];
        foreach ($checks as $item) {
            if (!$item['ok']) {
                $missingFields[] = [
                    'key'    => $item['key'],
                    'label'  => $item['label'],
                    'detail' => "{$item['label']} belum lengkap atau belum valid ({$item['value']}).",
                ];
            }
        }

        $isComplete = count($missingFields) === 0;

        return [
            'is_complete'          => $isComplete,
            'persyaratan_otomatis' => $isComplete,
            'no_kk'                => $noKkDigits !== '' ? $noKkDigits : $noKk,
            'no_kk_valid'          => $noKkValid,
            'missing_fields'       => $missingFields,
            'checks'               => $checks,
            'family_members'       => $familyMembers,
            'family_issues'        => $familyIssues,
            'summary_status'       => $isComplete ? 'Lengkap & Terverifikasi' : 'Perlu Pelengkapan Data',
        ];
    }
}
