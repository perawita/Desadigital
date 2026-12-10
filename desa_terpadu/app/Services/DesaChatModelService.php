<?php

namespace App\Services;

use App\Models\KontakDarurat;
use App\Models\MadingDesa;
use App\Models\Pariwisata;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\TemplateSurat;
use App\Models\Umkm;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DesaChatModelService
{
    /**
     * Kata kunci permintaan data sensitif / tersembunyi yang wajib ditolak.
     *
     * @var array<int, string>
     */
    private const SENSITIVE_PATTERNS = [
        'password',
        'kata sandi',
        'sandi',
        'pin',
        'nik',
        'no_nik',
        'nomor induk',
        'no_kk',
        'kartu keluarga',
        'kk warga',
        'data pribadi',
        'privasi',
        'rahasia',
        'disembunyikan',
        'tidak dipublikasikan',
        'yang di hide',
        'di hide',
        'hidden',
        'unpublished',
        'draft',
        'token',
        'remember_token',
        'tabel users',
        'tabel admins',
        'database password',
    ];

    public function reply(string $question): string
    {
        $normalized = mb_strtolower(trim($question));

        if ($normalized === '') {
            return 'Silakan ketik pertanyaan Anda seputar informasi desa, UMKM, pariwisata, mading desa, layanan surat, atau kontak darurat.';
        }

        if ($this->isSensitiveQuery($normalized)) {
            return 'Maaf, saya tidak dapat memberikan informasi sensitif seperti password, PIN, NIK, nomor KK, data pribadi warga, maupun data yang disembunyikan/tidak dipublikasikan.';
        }

        $portal = PortalSetting::getSettings();
        $sections = [];

        if ($this->matchesAny($normalized, ['darurat', 'babinsa', 'bhabin', 'kamtibmas', 'kamntipnas', 'ambulan', 'ambulans', 'damkar', 'pemadam', 'polisi', 'tni', 'telepon darurat'])) {
            $sections[] = $this->answerKontakDarurat($normalized);
        }

        if ($this->matchesAny($normalized, ['umkm', 'usaha', 'produk', 'toko', 'jualan', 'jual', 'penjual', 'dagang', 'kuliner', 'warung'])) {
            $sections[] = $this->answerUmkm($normalized);
        }

        if ($this->matchesAny($normalized, ['wisata', 'pariwisata', 'parawisata', 'destinasi', 'liburan', 'tiket', 'objek'])) {
            $sections[] = $this->answerPariwisata($normalized);
        }

        if ($this->matchesAny($normalized, ['mading', 'berita', 'pengumuman', 'kegiatan', 'agenda', 'artikel'])) {
            $sections[] = $this->answerMading();
        }

        if ($this->matchesAny($normalized, ['struktur', 'pengurus', 'perangkat', 'kades', 'kepala desa', 'sekdes', 'staf'])) {
            $sections[] = $this->answerStruktur($portal);
        }

        if ($this->matchesAny($normalized, ['geografis', 'luas', 'batas', 'wilayah', 'letak'])) {
            $sections[] = $this->answerGeografis($portal);
        }

        if ($this->matchesAny($normalized, ['visi', 'misi'])) {
            $sections[] = $this->answerVisiMisi($portal);
        }

        if ($this->matchesAny($normalized, ['potensi', 'unggulan'])) {
            $sections[] = $this->answerPotensi($portal);
        }

        if ($this->matchesAny($normalized, ['ekonomi', 'perekonomian', 'mata pencaharian'])) {
            $sections[] = $this->answerPerekonomian($portal);
        }

        if ($this->matchesAny($normalized, ['tentang', 'profil', 'sejarah', 'alamat', 'jam', 'operasional', 'surat', 'layanan'])) {
            $sections[] = $this->answerProfilDanLayanan($portal);
        }

        $sections = array_values(array_filter($sections));

        if (empty($sections)) {
            return $this->defaultHelpMessage($portal);
        }

        return implode("\n\n", $sections);
    }

    private function isSensitiveQuery(string $text): bool
    {
        foreach (self::SENSITIVE_PATTERNS as $pattern) {
            if (preg_match('/\b' . preg_quote($pattern, '/') . '\b/iu', $text) === 1 || str_contains($text, $pattern)) {
                // Hindari false-positive kata umum seperti "pinjam" saat mengecek "pin"
                if ($pattern === 'pin' && preg_match('/\bpin\b/iu', $text) !== 1) {
                    continue;
                }
                if ($pattern === 'nik' && preg_match('/\bnik\b/iu', $text) !== 1) {
                    continue;
                }

                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, string>  $keywords
     */
    private function matchesAny(string $text, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (str_contains($text, $keyword)) {
                return true;
            }
        }

        return false;
    }

    private function answerKontakDarurat(string $query): string
    {
        if (!Schema::hasTable('kontak_darurats')) {
            return 'Data kontak darurat belum tersedia.';
        }

        $items = KontakDarurat::published()
            ->orderBy('urutan')
            ->orderBy('id_kontak_darurat')
            ->get();

        if ($items->isEmpty()) {
            return 'Saat ini belum ada kontak darurat yang dipublikasikan.';
        }

        $lines = ['📞 **Kontak Darurat Desa (Publik):**'];
        foreach ($items as $item) {
            $label = $item->kategori_label;
            $petugas = $item->nama_petugas ? " ({$item->nama_petugas})" : '';
            $pos = $item->alamat_pos ? " — {$item->alamat_pos}" : '';
            $lines[] = "- **{$label}** — {$item->nama_instansi}{$petugas}: `{$item->nomor_telepon}`{$pos}";
        }

        return implode("\n", $lines);
    }

    private function answerUmkm(string $query): string
    {
        if (!Schema::hasTable('umkms')) {
            return 'Data UMKM belum tersedia.';
        }

        $items = Umkm::published()->latest('id_umkm')->take(10)->get();

        if ($items->isEmpty()) {
            return 'Saat ini belum ada data UMKM yang dipublikasikan.';
        }

        $lines = ['🛍️ **Informasi UMKM Desa (Publik):**'];
        foreach ($items as $umkm) {
            $produkList = collect($umkm->produk ?? [])
                ->map(fn ($p) => is_array($p) ? ($p['nama'] ?? '') : (string) $p)
                ->filter()
                ->implode(', ');
            $produkText = $produkList !== '' ? " | Produk: {$produkList}" : '';
            $lines[] = "- **{$umkm->nama_usaha}** (Pemilik: {$umkm->pemilik_nama}) — Lokasi: {$umkm->lokasi} | Kontak: {$umkm->kontak_penjual}{$produkText}";
        }

        return implode("\n", $lines);
    }

    private function answerPariwisata(string $query): string
    {
        if (!Schema::hasTable('pariwisatas')) {
            return 'Data pariwisata belum tersedia.';
        }

        $items = Pariwisata::published()->latest('id_pariwisata')->take(10)->get();

        if ($items->isEmpty()) {
            return 'Saat ini belum ada data pariwisata yang dipublikasikan.';
        }

        $lines = ['🏞️ **Informasi Pariwisata Desa (Publik):**'];
        foreach ($items as $wisata) {
            $tiket = $wisata->harga_tiket ? " | Tiket: {$wisata->harga_tiket}" : '';
            $jam = $wisata->jam_buka ? " | Jam: {$wisata->jam_buka}" : '';
            $lines[] = "- **{$wisata->nama_wisata}** (Pengelola: {$wisata->pengelola_nama}) — Lokasi: {$wisata->lokasi}{$jam}{$tiket}";
        }

        return implode("\n", $lines);
    }

    private function answerMading(): string
    {
        if (!Schema::hasTable('mading_desas')) {
            return 'Data mading desa belum tersedia.';
        }

        $items = MadingDesa::published()
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id_mading')
            ->take(5)
            ->get();

        if ($items->isEmpty()) {
            return 'Belum ada informasi mading desa yang dipublikasikan.';
        }

        $lines = ['📰 **Mading Desa Terbaru:**'];
        foreach ($items as $mading) {
            $tgl = $mading->tanggal_terbit ? $mading->tanggal_terbit->format('d/m/Y') : '-';
            $ringkasan = $mading->ringkasan ?: Str::limit(strip_tags((string) $mading->konten), 120);
            $lines[] = "- **[{$mading->kategori}] {$mading->judul}** ({$tgl}): {$ringkasan}";
        }

        return implode("\n", $lines);
    }

    private function answerStruktur(PortalSetting $portal): string
    {
        if (!Schema::hasTable('perangkat_desas')) {
            return 'Data struktural pengurus desa belum tersedia.';
        }

        $perangkats = PerangkatDesa::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('id_perangkat')
            ->get();

        if ($perangkats->isEmpty()) {
            return 'Data struktural pengurus desa belum tersedia.';
        }

        $lines = ["🏛️ **Struktural Pengurus {$portal->nama_desa}:**"];
        foreach ($perangkats as $p) {
            $nama = $p->nama_pegawai ?: '(Belum diisi)';
            $wilayah = $p->wilayah ? " ({$p->wilayah})" : '';
            $lines[] = "- **{$p->jabatan}**{$wilayah}: {$nama}";
        }

        return implode("\n", $lines);
    }

    private function answerGeografis(PortalSetting $portal): string
    {
        if (!$portal->geografis_aktif) {
            return 'Informasi geografis desa saat ini tidak dipublikasikan.';
        }

        $lines = ["🗺️ **{$portal->geografis_judul} ({$portal->nama_desa}):**"];
        if ($portal->geografis_konten) {
            $lines[] = $portal->geografis_konten;
        }
        if ($portal->geografis_luas) {
            $lines[] = "- Luas Wilayah: {$portal->geografis_luas}";
        }
        $batas = array_filter([
            $portal->geografis_batas_utara ? "Utara: {$portal->geografis_batas_utara}" : null,
            $portal->geografis_batas_selatan ? "Selatan: {$portal->geografis_batas_selatan}" : null,
            $portal->geografis_batas_timur ? "Timur: {$portal->geografis_batas_timur}" : null,
            $portal->geografis_batas_barat ? "Barat: {$portal->geografis_batas_barat}" : null,
        ]);
        if (!empty($batas)) {
            $lines[] = '- Batas Wilayah: ' . implode(' | ', $batas);
        }

        return implode("\n", $lines);
    }

    private function answerVisiMisi(PortalSetting $portal): string
    {
        if (!$portal->visi_misi_aktif) {
            return 'Informasi visi & misi desa saat ini tidak dipublikasikan.';
        }

        return "🎯 **Visi & Misi {$portal->nama_desa}:**\n**Visi:** {$portal->visi}\n**Misi:**\n{$portal->misi}";
    }

    private function answerPotensi(PortalSetting $portal): string
    {
        if (!$portal->potensi_aktif) {
            return 'Informasi potensi desa saat ini tidak dipublikasikan.';
        }

        return "🌱 **{$portal->potensi_judul}:**\n{$portal->potensi_konten}";
    }

    private function answerPerekonomian(PortalSetting $portal): string
    {
        if (!$portal->perekonomian_aktif) {
            return 'Informasi perekonomian desa saat ini tidak dipublikasikan.';
        }

        return "💼 **{$portal->perekonomian_judul}:**\n{$portal->perekonomian_konten}";
    }

    private function answerProfilDanLayanan(PortalSetting $portal): string
    {
        $lines = ["🏡 **{$portal->nama_desa}**"];

        if ($portal->tentang_aktif && $portal->tentang_konten_kiri) {
            $lines[] = Str::limit($portal->tentang_konten_kiri, 300);
        }

        if ($portal->footer_alamat) {
            $lines[] = "📍 Alamat Kantor: {$portal->footer_alamat}";
        }

        if ($portal->pengumuman_aktif && ($portal->pengumuman_hari || $portal->pengumuman_waktu)) {
            $lines[] = "🕒 Jam Operasional: {$portal->pengumuman_hari} ({$portal->pengumuman_waktu})";
        }

        if ($portal->layanan_aktif && Schema::hasTable('template_surats')) {
            $surats = TemplateSurat::where('status', 'Aktif')->pluck('nama_template')->all();
            if (!empty($surats)) {
                $lines[] = '📄 Layanan Surat Aktif: ' . implode(', ', $surats);
            }
        }

        return implode("\n", $lines);
    }

    private function defaultHelpMessage(PortalSetting $portal): string
    {
        return "Halo! Saya Asisten Model **{$portal->nama_desa}**. Saya hanya dapat memberikan informasi publik desa dari database, antara lain:\n"
            . "- **Profil Desa** (Tentang, Struktural, Geografis, Visi Misi, Potensi, Perekonomian, Mading)\n"
            . "- **UMKM Desa** (produk, lokasi, kontak penjual)\n"
            . "- **Pariwisata Desa** (lokasi, pengelola, jam buka, tiket)\n"
            . "- **Kontak Darurat** (Babinsa, Bhabinkamtibmas, Ambulan, Damkar)\n"
            . "- **Layanan Surat & Jam Operasional**\n\n"
            . "Jika membutuhkan bantuan langsung dari petugas, Anda dapat beralih ke mode **Operator** pada halaman chat ini.";
    }
}
