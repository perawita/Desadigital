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
        $isPartial = empty($ktpMember['nama']) || empty($ktpMember['no_nik']);

        $checkedFields = ['no_nik', 'nama', 'tempat_lahir', 'tgl_lahir', 'jenis_kelamin', 'alamat', 'desa', 'kecamatan', 'agama', 'status_perkawinan', 'pekerjaan'];
        $filledCount = 0;
        foreach ($checkedFields as $cf) {
            if (!empty($ktpMember[$cf])) {
                $filledCount++;
            }
        }
        $accuracyPercent = (int) round(($filledCount / count($checkedFields)) * 100);

        return [
            'document_type'    => $isKk ? 'KK' : 'KTP',
            'partial'          => $isPartial,
            'accuracy_percent' => $accuracyPercent,
            'raw_ocr_text'     => $rawText,
            'members'          => [$ktpMember],
        ];
    }

    private function parseKtpLines(array $lines, string $rawText): array
    {
        $nik = '';
        if (preg_match('/\b(?:NIK|N1K|HIK)\b\s*[:;\.\-]?\s*([0-9OlIBSGZzq|\s\-]{14,24})/i', $rawText, $m)) {
            $nik = $this->fixOcrDigits($m[1]);
        }
        if (strlen($nik) !== 16 && preg_match('/([0-9OlIBSG|]{4}[\s\-]?[0-9OlIBSG|]{4}[\s\-]?[0-9OlIBSG|]{4}[\s\-]?[0-9OlIBSG|]{4})/', $rawText, $m)) {
            $cand = $this->fixOcrDigits($m[1]);
            if (strlen($cand) === 16) {
                $nik = $cand;
            }
        }
        if (strlen($nik) !== 16 && preg_match('/([0-9OlIBSG|]{14,18})/', $rawText, $m)) {
            $nik = $this->fixOcrDigits($m[1]);
        }

        $nama = $this->extractAfterLabel($lines, ['Nama', 'Narna', 'Nana', 'Nema']);
        $ttlRaw = $this->extractAfterLabel($lines, [
            'Tempat/Tgl Lahir', 'Tempat/Tgi Lahir', 'Tempat / Tgl Lahir',
            'Tempat Tgl Lahir', 'Tgl Lahir', 'TempatLahir',
        ]);
        [$tempatLahir, $tglLahir] = $this->parseTempatTanggalLahir($ttlRaw);

        $jkRaw = $this->extractAfterLabel($lines, ['Jenis Kelamin', 'Jenis kelamin', 'Kelamin']);
        if ($jkRaw === '' && preg_match('/\b(LAKI[\s\-]*LAKI|PEREMPUAN)\b/i', $rawText, $m)) {
            $jkRaw = $m[1];
        }

        // Derive tgl_lahir & jenis_kelamin from valid 16-digit Indonesian NIK if OCR missed them
        if (strlen($nik) === 16) {
            [$nikTgl, $nikJk] = $this->deriveFromNik($nik);
            if (!$tglLahir && $nikTgl) {
                $tglLahir = $nikTgl;
            }
            if ($jkRaw === '' && $nikJk !== '') {
                $jkRaw = $nikJk;
            }
        }

        $golDarah = '-';
        if (preg_match('/Gol\.?\s*Darah\s*[:;\.\-]?\s*(AB|A|B|O|-)/i', $rawText, $m)) {
            $golDarah = strtoupper($m[1]);
        }

        $alamat = $this->cleanOcrFieldText($this->extractAfterLabel($lines, ['Alamat', 'Alarnat']));
        $rtRw = $this->extractAfterLabel($lines, ['RT/RW', 'RT / RW', 'RTIRW']);
        if ($rtRw !== '' && $alamat !== '' && !str_contains($alamat, $rtRw)) {
            $alamat .= ' RT/RW ' . preg_replace('/[^0-9\/]/', '', $rtRw);
        }
        $desa = $this->cleanOcrFieldText($this->extractAfterLabel($lines, ['Kel/Desa', 'Kel / Desa', 'Desa/Kelurahan', 'Kelurahan']));
        $kecamatan = $this->cleanOcrFieldText($this->extractAfterLabel($lines, ['Kecamatan', 'Kecamalan']));
        $agama = $this->extractAfterLabel($lines, ['Agama', 'Aqama']);
        $statusKawin = $this->extractAfterLabel($lines, ['Status Perkawinan', 'Status Kawin', 'Perkawinan']);
        $pekerjaan = $this->cleanPekerjaan($this->extractAfterLabel($lines, ['Pekerjaan', 'Pekeriaan']));
        $kwnRaw = strtoupper($this->extractAfterLabel($lines, ['Kewarganegaraan', 'Warganegara']));
        $kwn = str_contains($kwnRaw, 'WNA') ? 'WNA' : 'WNI';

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
        foreach ($lines as $idx => $line) {
            foreach ($labels as $label) {
                $pattern = '/(?:^|[\s\|\.\-\*])' . preg_quote($label, '/') . '\s*[:;\.\-]?\s*(.*)$/i';
                if (preg_match($pattern, $line, $m)) {
                    $val = trim($m[1], " :;.-|");
                    if ($val !== '') {
                        return $val;
                    }
                    // Fallback: jika nilai berada di baris berikutnya
                    $next = trim((string) ($lines[$idx + 1] ?? ''));
                    if ($next !== '' && !str_contains($next, ':')) {
                        return $next;
                    }
                }
            }
        }
        return '';
    }

    private function deriveFromNik(string $nik): array
    {
        if (strlen($nik) !== 16 || !ctype_digit($nik)) {
            return [null, ''];
        }
        $day = (int) substr($nik, 6, 2);
        $month = (int) substr($nik, 8, 2);
        $year2 = (int) substr($nik, 10, 2);
        $jk = 'Laki-laki';
        if ($day > 40) {
            $day -= 40;
            $jk = 'Perempuan';
        }
        if ($day < 1 || $day > 31 || $month < 1 || $month > 12) {
            return [null, ''];
        }
        $curYear2 = (int) date('y');
        $year = $year2 <= $curYear2 ? (2000 + $year2) : (1900 + $year2);
        if (!checkdate($month, $day, $year)) {
            return [null, $jk];
        }
        return [sprintf('%04d-%02d-%02d', $year, $month, $day), $jk];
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
        $map = [
            'O' => '0', 'o' => '0', 'D' => '0',
            'I' => '1', 'l' => '1', '|' => '1',
            'Z' => '2', 'z' => '2',
            'S' => '5', 's' => '5',
            'G' => '6',
            'B' => '8',
            'q' => '9',
        ];
        $replaced = strtr($val, $map);
        return preg_replace('/\D+/', '', $replaced) ?? '';
    }

    private function cleanPersonName(string $name): string
    {
        $clean = preg_replace('/[^A-Za-z\s\.,\'\-]/', '', $name) ?? '';
        return trim(preg_replace('/\s+/', ' ', $clean));
    }

    private function cleanOcrFieldText(string $val): string
    {
        $clean = preg_replace('/[=~"\|\*_]+/', ' ', $val) ?? '';
        $clean = preg_replace('/\s+/', ' ', $clean) ?? '';
        return trim($clean, " :-.,;");
    }

    private function cleanPekerjaan(string $val): string
    {
        $clean = strtoupper($this->cleanOcrFieldText($val));
        if ($clean === '') {
            return '';
        }
        $known = [
            'KONSULTAN', 'WIRASWASTA', 'KARYAWAN SWASTA', 'PEGAWAI SWASTA',
            'PNS', 'PEGAWAI NEGERI SIPIL', 'PETANI/PEKEBUN', 'PETANI',
            'NELAYAN', 'PELAJAR/MAHASISWA', 'MENGURUS RUMAH TANGGA',
            'BELUM/TIDAK BEKERJA', 'BURUH HARIAN LEPAS', 'PEDAGANG',
            'GURU', 'DOSEN', 'DOKTER', 'PERAWAT', 'BIDAN', 'TNI', 'POLRI', 'PENSIUNAN',
        ];
        foreach ($known as $job) {
            if (str_contains($clean, $job)) {
                return $job;
            }
            similar_text($clean, $job, $pct);
            if ($pct >= 68) {
                return $job;
            }
        }
        return preg_replace('/[^A-Z\s\/\-]/', '', $clean) ?: '';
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
