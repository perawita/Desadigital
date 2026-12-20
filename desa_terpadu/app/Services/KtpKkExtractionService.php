<?php

namespace App\Services;

use Carbon\Carbon;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class KtpKkExtractionService
{
    /**
     * Ekstrak data warga dari foto/PDF KTP atau Kartu Keluarga (KK) secara in-memory,
     * lalu langsung menghapus file upload sementara demi privasi warga.
     *
     * @return array{document_type: string, members: array<int, array<string, mixed>>}
     */
    public function extractAndPurge(UploadedFile $file): array
    {
        $realPath = $file->getRealPath();
        $mimeType = $file->getMimeType() ?: 'image/jpeg';

        try {
            if (!$realPath || !is_file($realPath)) {
                throw new Exception('Berkas upload tidak ditemukan atau sudah kedaluwarsa.');
            }

            $rawBytes = file_get_contents($realPath);
            if ($rawBytes === false || $rawBytes === '') {
                throw new Exception('Gagal membaca isi berkas KTP/KK.');
            }

            $base64Data = base64_encode($rawBytes);
            unset($rawBytes);
        } finally {
            if ($realPath && is_file($realPath)) {
                @unlink($realPath);
            }
        }

        $apiKey = trim((string) config('services.gemini.key', ''));
        if ($apiKey === '') {
            throw new Exception('GEMINI_API_KEY belum dikonfigurasi pada environment server (.env). Tambahkan GEMINI_API_KEY agar fitur scan otomatis KTP/KK aktif.');
        }

        $model = trim((string) config('services.gemini.model', 'gemini-2.5-flash'));
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $prompt = <<<'PROMPT'
Anda adalah sistem ekstraksi dokumen kependudukan Indonesia (e-KTP dan Kartu Keluarga / KK).
Baca dokumen terlampir dan kembalikan HANYA JSON valid sesuai struktur berikut:
{
  "document_type": "KTP" atau "KK",
  "members": [
    {
      "no_kk": "16 digit nomor KK jika ada, atau null",
      "no_nik": "16 digit NIK jika ada, atau null",
      "nama": "Nama lengkap sesuai dokumen",
      "tempat_lahir": "Kota/Kabupaten tempat lahir atau null",
      "tgl_lahir": "YYYY-MM-DD atau null",
      "jenis_kelamin": "Laki-laki" atau "Perempuan",
      "agama": "ISLAM|KRISTEN|KATHOLIK|HINDU|BUDDHA|KHONGHUCU|LAINNYA",
      "pendidikan": "TIDAK/BELUM SEKOLAH|SD/SEDERAJAT|SLTP/SEDERAJAT|SLTA/SEDERAJAT|DIPLOMA I / II|AKADEMI/ DIPLOMA III/S. MUDA|DIPLOMA IV/ STRATA I|STRATA II|STRATA III|LAINNYA",
      "golongan_darah": "-|A|B|AB|O",
      "status_perkawinan": "Belum Kawin|Kawin|Cerai Hidup|Cerai Mati",
      "tanggal_perkawinan": "YYYY-MM-DD atau null",
      "kewarganegaraan": "WNI atau WNA",
      "pekerjaan": "Jenis pekerjaan sesuai dokumen atau null",
      "status_dalam_keluarga": "KEPALA KELUARGA|ISTRI|ANAK|LAINNYA",
      "ayah": "Nama ayah jika tercantum di KK, atau null",
      "ibu": "Nama ibu jika tercantum di KK, atau null",
      "dusun": "Nama dusun/lingkungan jika ada, atau null",
      "desa": "Nama desa/kelurahan atau null",
      "kecamatan": "Nama kecamatan atau null",
      "alamat": "Alamat lengkap (Jalan/Dusun/RT/RW) atau null"
    }
  ]
}
Aturan ketat:
- Jika dokumen adalah KK, ekstrak SEMUA anggota keluarga pada tabel KK (cocokkan baris atas dan baris bawah berdasarkan nomor urut).
- Jika dokumen adalah KTP, kembalikan 1 item di dalam "members".
- Jangan mengarang angka NIK/No. KK jika tidak terbaca; isi null bila tidak terlihat jelas.
- Format tanggal wajib YYYY-MM-DD.
PROMPT;

        $response = Http::timeout(45)->post($endpoint, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                        [
                            'inline_data' => [
                                'mime_type' => $mimeType,
                                'data'      => $base64Data,
                            ],
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature'      => 0.1,
                'responseMimeType' => 'application/json',
            ],
        ]);

        if (!$response->successful()) {
            $errMsg = $response->json('error.message') ?: ('HTTP ' . $response->status());
            throw new Exception('Gagal memanggil layanan AI ekstraksi dokumen: ' . $errMsg);
        }

        $text = (string) ($response->json('candidates.0.content.parts.0.text') ?? '');
        $decoded = json_decode($text, true);
        if (!is_array($decoded) || !isset($decoded['members']) || !is_array($decoded['members'])) {
            throw new Exception('Format respons ekstraksi dokumen tidak valid. Pastikan foto KTP/KK jelas dan tidak terpotong.');
        }

        $members = [];
        foreach ($decoded['members'] as $row) {
            if (!is_array($row)) {
                continue;
            }
            $normalized = $this->normalizeMember($row);
            if (!empty($normalized['nama']) || !empty($normalized['no_nik'])) {
                $members[] = $normalized;
            }
        }

        if (empty($members)) {
            throw new Exception('Tidak ada data warga yang berhasil dibaca dari dokumen. Gunakan foto yang lebih terang dan fokus.');
        }

        return [
            'document_type' => strtoupper((string) ($decoded['document_type'] ?? 'KTP')) === 'KK' ? 'KK' : 'KTP',
            'members'       => $members,
        ];
    }

    private function normalizeMember(array $row): array
    {
        $digitsOnly = static fn ($val): string => preg_replace('/\D+/', '', (string) ($val ?? ''));

        $jkRaw = mb_strtolower(trim((string) ($row['jenis_kelamin'] ?? '')));
        $jk = str_contains($jkRaw, 'perempuan') || $jkRaw === 'p' ? 'Perempuan' : 'Laki-laki';

        $tglLahir = $this->normalizeDate($row['tgl_lahir'] ?? null);
        $tglKawin = $this->normalizeDate($row['tanggal_perkawinan'] ?? null);
        $umur = null;
        if ($tglLahir) {
            try {
                $umur = Carbon::parse($tglLahir)->age;
            } catch (Exception) {
                $umur = null;
            }
        }

        $agama = strtoupper(trim((string) ($row['agama'] ?? 'ISLAM')));
        if ($agama === 'KATOLIK') {
            $agama = 'KATHOLIK';
        }
        $allowedAgama = ['ISLAM', 'KRISTEN', 'KATHOLIK', 'HINDU', 'BUDDHA', 'KHONGHUCU', 'LAINNYA'];
        if (!in_array($agama, $allowedAgama, true)) {
            $agama = 'LAINNYA';
        }

        $statusKawinRaw = mb_strtolower(trim((string) ($row['status_perkawinan'] ?? 'belum kawin')));
        $statusKawin = match (true) {
            str_contains($statusKawinRaw, 'belum')       => 'Belum Kawin',
            str_contains($statusKawinRaw, 'cerai hidup') => 'Cerai Hidup',
            str_contains($statusKawinRaw, 'cerai mati')  => 'Cerai Mati',
            str_contains($statusKawinRaw, 'kawin')       => 'Kawin',
            default                                      => 'Belum Kawin',
        };

        $shdkRaw = strtoupper(trim((string) ($row['status_dalam_keluarga'] ?? '')));
        $shdk = match (true) {
            str_contains($shdkRaw, 'KEPALA') => 'KEPALA KELUARGA',
            str_contains($shdkRaw, 'ISTRI')  => 'ISTRI',
            str_contains($shdkRaw, 'ANAK')   => 'ANAK',
            default                          => 'LAINNYA',
        };

        return [
            'no_kk'                 => $digitsOnly($row['no_kk'] ?? ''),
            'no_nik'                => $digitsOnly($row['no_nik'] ?? ''),
            'nama'                  => trim((string) ($row['nama'] ?? '')),
            'tempat_lahir'          => trim((string) ($row['tempat_lahir'] ?? '')),
            'tgl_lahir'             => $tglLahir,
            'umur'                  => $umur,
            'jenis_kelamin'         => $jk,
            'agama'                 => $agama,
            'pendidikan'            => strtoupper(trim((string) ($row['pendidikan'] ?? 'SLTA/SEDERAJAT'))),
            'golongan_darah'        => strtoupper(trim((string) ($row['golongan_darah'] ?? '-'))) ?: '-',
            'status_perkawinan'     => $statusKawin,
            'tanggal_perkawinan'    => $tglKawin,
            'kewarganegaraan'       => strtoupper(trim((string) ($row['kewarganegaraan'] ?? 'WNI'))) ?: 'WNI',
            'pekerjaan'             => trim((string) ($row['pekerjaan'] ?? '')),
            'status_dalam_keluarga' => $shdk,
            'ayah'                  => trim((string) ($row['ayah'] ?? '')),
            'ibu'                   => trim((string) ($row['ibu'] ?? '')),
            'dusun'                 => trim((string) ($row['dusun'] ?? '')),
            'desa'                  => strtoupper(trim((string) ($row['desa'] ?? ''))),
            'kecamatan'             => strtoupper(trim((string) ($row['kecamatan'] ?? ''))),
            'alamat'                => trim((string) ($row['alamat'] ?? '')),
        ];
    }

    private function normalizeDate($val): ?string
    {
        $raw = trim((string) ($val ?? ''));
        if ($raw === '' || strtolower($raw) === 'null') {
            return null;
        }
        try {
            return Carbon::parse($raw)->format('Y-m-d');
        } catch (Exception) {
            return null;
        }
    }
}
