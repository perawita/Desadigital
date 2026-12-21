<?php

namespace App\Services;

use Carbon\Carbon;
use Exception;

class KtpKkExtractionService
{
    /**
     * Parsing teks hasil OCR lokal (Tesseract.js) untuk KTP & KK Indonesia
     * tanpa API eksternal (tanpa Gemini). Tidak ada gambar yang disimpan ke server.
     *
     * @return array{document_type: string, members: array<int, array<string, mixed>>}
     */
    public function parseOcrText(string $ocrText): array
    {
        $rawText = str_replace(["\r\n", "\r"], "\n", trim($ocrText));
        if ($rawText === '') {
            throw new Exception('Teks OCR kosong. Pastikan foto KTP/KK terang, fokus, dan tidak terpotong.');
        }

        $lines = array_values(array_filter(array_map(
            static fn ($l) => trim(preg_replace('/\s+/', ' ', $l)),
            explode("\n", $rawText)
        ), static fn ($l) => $l !== ''));

        $upperAll = mb_strtoupper($rawText);
        $isKk = str_contains($upperAll, 'KARTU KELUARGA')
            || str_contains($upperAll, 'KEPALA KELUARGA')
            || str_contains($upperAll, 'HUBUNGAN DALAM KELUARGA');

        if ($isKk) {
            $members = $this->parseKkLines($lines, $rawText);
            if (!empty($members)) {
                return [
                    'document_type' => 'KK',
                    'members'       => $members,
                ];
            }
        }

        $ktpMember = $this->parseKtpLines($lines, $rawText);
        if (empty($ktpMember['nama']) && empty($ktpMember['no_nik'])) {
            throw new Exception('Field KTP/KK tidak terbaca dengan jelas. Coba foto ulang dengan pencahayaan lebih merata.');
        }

        return [
            'document_type' => $isKk ? 'KK' : 'KTP',
            'members'       => [$ktpMember],
        ];
    }

    private function parseKtpLines(array $lines, string $rawText): array
    {
        $nik = '';
        if (preg_match('/\bNIK\b\s*[:;\.\-]?\s*([0-9OlIBSG\s]{14,22})/i', $rawText, $m)) {
            $nik = $this->fixOcrDigits($m[1]);
        }
        if (strlen($nik) !== 16 && preg_match('/\b([0-9OlIBSG]{16})\b/', $rawText, $m)) {
            $nik = $this->fixOcrDigits($m[1]);
        }

        $nama = $this->extractAfterLabel($lines, ['Nama', 'Narna']);
        $ttlRaw = $this->extractAfterLabel($lines, ['Tempat/Tgl Lahir', 'Tempat/Tgi Lahir', 'Tempat / Tgl Lahir', 'Tgl Lahir']);
        [$tempatLahir, $tglLahir] = $this->parseTempatTanggalLahir($ttlRaw);

        $jkRaw = $this->extractAfterLabel($lines, ['Jenis Kelamin', 'Jenis kelamin']);
        if ($jkRaw === '' && preg_match('/\b(LAKI[\s\-]*LAKI|PEREMPUAN)\b/i', $rawText, $m)) {
            $jkRaw = $m[1];
        }

        $golDarah = '-';
        if (preg_match('/Gol\.?\s*Darah\s*[:;\.\-]?\s*(AB|A|B|O|-)/i', $rawText, $m)) {
            $golDarah = strtoupper($m[1]);
        }

        $alamat = $this->extractAfterLabel($lines, ['Alamat']);
        $rtRw = $this->extractAfterLabel($lines, ['RT/RW', 'RT / RW']);
        if ($rtRw !== '' && $alamat !== '' && !str_contains($alamat, $rtRw)) {
            $alamat .= ' RT/RW ' . $rtRw;
        }
        $desa = $this->extractAfterLabel($lines, ['Kel/Desa', 'Kel / Desa', 'Desa/Kelurahan']);
        $kecamatan = $this->extractAfterLabel($lines, ['Kecamatan']);
        $agama = $this->extractAfterLabel($lines, ['Agama']);
        $statusKawin = $this->extractAfterLabel($lines, ['Status Perkawinan', 'Status Kawin']);
        $pekerjaan = $this->extractAfterLabel($lines, ['Pekerjaan']);
        $kwn = $this->extractAfterLabel($lines, ['Kewarganegaraan']);

        return $this->normalizeMember([
            'no_nik'                => substr($nik, 0, 16),
            'nama'                  => $this->cleanPersonName($nama),
            'tempat_lahir'          => $tempatLahir,
            'tgl_lahir'             => $tglLahir,
            'jenis_kelamin'         => $jkRaw,
            'golongan_darah'        => $golDarah,
            'alamat'                => $alamat,
            'desa'                  => $desa,
            'kecamatan'             => $kecamatan,
            'agama'                 => $agama,
            'status_perkawinan'     => $statusKawin,
            'pekerjaan'             => $pekerjaan,
            'kewarganegaraan'       => $kwn ?: 'WNI',
            'status_dalam_keluarga' => 'KEPALA KELUARGA',
        ]);
    }

    private function parseKkLines(array $lines, string $rawText): array
    {
        $noKk = '';
        if (preg_match('/(?:No\.?|Nomor)\s*[:;\.\-]?\s*([0-9OlIBSG\s]{14,22})/i', $rawText, $m)) {
            $cand = $this->fixOcrDigits($m[1]);
            if (strlen($cand) >= 16) {
                $noKk = substr($cand, 0, 16);
            }
        }

        $alamat = $this->extractAfterLabel($lines, ['Alamat']);
        $desa = $this->extractAfterLabel($lines, ['Desa/Kelurahan', 'Desa / Kelurahan', 'Kel/Desa']);
        $kecamatan = $this->extractAfterLabel($lines, ['Kecamatan']);

        // Cari semua NIK 16 digit pada baris-baris tabel KK
        $members = [];
        $seenNiks = [];
        foreach ($lines as $idx => $line) {
            if (!preg_match('/\b([0-9OlIBSG]{16})\b/', $line, $m)) {
                continue;
            }
            $nik = $this->fixOcrDigits($m[1]);
            if (strlen($nik) !== 16 || $nik === $noKk || isset($seenNiks[$nik])) {
                continue;
            }
            $seenNiks[$nik] = true;

            $before = trim(str_replace($m[1], '', substr($line, 0, (int) strpos($line, $m[1]))));
            $after = trim(substr($line, (int) strpos($line, $m[1]) + strlen($m[1])));
            $nama = $this->cleanPersonName(preg_replace('/^\d+[\.\)]\s*/', '', $before));

            $jk = str_contains(mb_strtoupper($after), 'PEREMPUAN') ? 'Perempuan' : 'Laki-laki';
            $tglLahir = null;
            $tempatLahir = '';
            if (preg_match('/([A-Z\s]+?)\s+(\d{2}[-\/]\d{2}[-\/]\d{4})/i', $after, $tm)) {
                $tempatLahir = trim($tm[1]);
                $tglLahir = $this->normalizeDate(str_replace('/', '-', $tm[2]));
            } elseif (preg_match('/(\d{2}[-\/]\d{2}[-\/]\d{4})/', $after, $tm)) {
                $tglLahir = $this->normalizeDate(str_replace('/', '-', $tm[1]));
            }

            // Cek apakah baris bawah pada tabel KK menyimpan status/pekerjaan untuk urutan yang sama
            $nextLine = $lines[$idx + 1] ?? '';
            $combined = $after . ' ' . $nextLine;

            $shdk = 'ANAK';
            if (count($members) === 0 || stripos($combined, 'KEPALA KELUARGA') !== false) {
                $shdk = 'KEPALA KELUARGA';
            } elseif (stripos($combined, 'ISTRI') !== false) {
                $shdk = 'ISTRI';
            }

            $members[] = $this->normalizeMember([
                'no_kk'                 => $noKk,
                'no_nik'                => $nik,
                'nama'                  => $nama ?: ('Warga ' . (count($members) + 1)),
                'tempat_lahir'          => $tempatLahir,
                'tgl_lahir'             => $tglLahir,
                'jenis_kelamin'         => $jk,
                'alamat'                => $alamat,
                'desa'                  => $desa,
                'kecamatan'             => $kecamatan,
                'status_dalam_keluarga' => $shdk,
                'kewarganegaraan'       => 'WNI',
            ]);
        }

        return $members;
    }

    private function extractAfterLabel(array $lines, array $labels): string
    {
        foreach ($lines as $line) {
            foreach ($labels as $label) {
                $pattern = '/^' . preg_quote($label, '/') . '\s*[:;\.\-]?\s*(.+)$/i';
                if (preg_match($pattern, $line, $m)) {
                    return trim($m[1]);
                }
            }
        }
        return '';
    }

    private function parseTempatTanggalLahir(string $raw): array
    {
        if ($raw === '') {
            return ['', null];
        }
        if (preg_match('/^(.+?)[,\s]+(\d{2}[-\/\.]\d{2}[-\/\.]\d{4})/', $raw, $m)) {
            $tempat = trim($m[1], " ,.-:");
            $tgl = $this->normalizeDate(str_replace(['/', '.'], '-', $m[2]));
            return [$tempat, $tgl];
        }
        return [trim($raw), null];
    }

    private function fixOcrDigits(string $val): string
    {
        $map = ['O' => '0', 'o' => '0', 'I' => '1', 'l' => '1', 'B' => '8', 'S' => '5', 'G' => '6'];
        $replaced = strtr($val, $map);
        return preg_replace('/\D+/', '', $replaced) ?? '';
    }

    private function cleanPersonName(string $name): string
    {
        $clean = preg_replace('/[^A-Za-z\s\.,\'\-]/', '', $name) ?? '';
        return trim(preg_replace('/\s+/', ' ', $clean));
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
            $agama = 'ISLAM';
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
