import {
  Activity,
  BarChart3,
  BellRing,
  ClipboardCheck,
  Database,
  FileCheck2,
  FileDown,
  FileSpreadsheet,
  FileText,
  FolderCog,
  History,
  LayoutDashboard,
  LucideIcon,
  MapPinned,
  PenTool,
  QrCode,
  Search,
  Send,
  Settings,
  UserCog,
  Users,
  Wallet,
} from 'lucide-react';

export type FilterKey =
  | 'all'
  | 'unggulan'
  | 'kependudukan'
  | 'administrasi'
  | 'keamanan'
  | 'manajemen'
  | 'mendatang';

export interface FeatureDocItem {
  id: string;
  slug: string;
  title: string;
  desc: string;
  functionExplanation: string;
  benefits: string[];
  roles: string[];
  categoryKey: Exclude<FilterKey, 'all' | 'unggulan' | 'mendatang'>;
  categoryLabel: string;
  icon: LucideIcon;
  screenshotUrl?: string;
  isHighlight?: boolean;
  isUpcoming?: boolean;
}

export const FEATURES_DOCS: FeatureDocItem[] = [
  // 6 Fitur Unggulan Utama
  {
    id: 'db-penduduk',
    slug: 'database-penduduk-terpadu',
    title: 'Database Penduduk Terpadu',
    desc: 'Pengelolaan data kependudukan secara terpusat dengan informasi penduduk yang terintegrasi.',
    functionExplanation:
      'Menyimpan dan mengelola data induk kependudukan desa secara terpusat sehingga dapat digunakan lintas modul layanan surat, statistik demografi, dan verifikasi identitas warga tanpa duplikasi NIK.',
    benefits: [
      'Menjaga konsistensi data penduduk sebagai acuan tunggal layanan desa.',
      'Mendukung penandaan status penduduk aktif maupun pindah keluar wilayah.',
      'Akses lihat-saja (read-only) untuk Admin dan Kepala Desa, serta pengelolaan penuh oleh Staf Desa berizin.',
    ],
    roles: ['Staf Desa (kelola penuh)', 'Admin (lihat & ekspor)', 'Kepala Desa (lihat & ekspor)'],
    categoryKey: 'kependudukan',
    categoryLabel: 'Data Kependudukan',
    icon: Database,
    isHighlight: true,
  },
  {
    id: 'pengajuan-online',
    slug: 'pengajuan-surat-online',
    title: 'Pengajuan Surat Online',
    desc: 'Masyarakat dapat mengajukan permohonan surat administrasi desa tanpa harus melakukan proses pengajuan secara manual.',
    functionExplanation:
      'Memfasilitasi warga untuk memilih jenis surat, mengecek kelayakan persyaratan secara otomatis, melihat pratinjau template, serta mengunggah 1–5 berkas persyaratan (PDF/JPG/PNG maks 5 MB) dari portal layanan mandiri.',
    benefits: [
      'Login mandiri warga menggunakan NIK 16 digit dan PIN 6 digit.',
      'Validasi kelayakan penduduk sebelum pengajuan dikirim.',
      'Mendukung perbaikan dan pengiriman ulang bila pengajuan dikembalikan.',
    ],
    roles: ['Masyarakat / Warga'],
    categoryKey: 'administrasi',
    categoryLabel: 'Administrasi Digital',
    icon: Send,
    isHighlight: true,
  },
  {
    id: 'verifikasi-berjenjang',
    slug: 'verifikasi-surat-berjenjang',
    title: 'Verifikasi Surat Berjenjang',
    desc: 'Proses pemeriksaan administrasi oleh Sekretaris Desa dan persetujuan akhir oleh Kepala Desa.',
    functionExplanation:
      'Mengatur alur pemeriksaan pengajuan surat secara terstruktur: pengajuan berstatus Menunggu diperiksa oleh Sekretariat Desa untuk diteruskan ke Kepala Desa (Menunggu Kades), dikembalikan untuk perbaikan, atau ditolak dengan alasan jelas.',
    benefits: [
      'Pemisahan kewenangan yang jelas antara pemeriksa berkas dan pemberi persetujuan akhir.',
      'Sekretariat tidak dapat menerbitkan surat tanpa persetujuan Kepala Desa atau Admin.',
      'Catatan perbaikan dan alasan penolakan tercatat rapi untuk pemohon.',
    ],
    roles: ['Sekretariat Desa (verifikasi)', 'Kepala Desa (persetujuan akhir)', 'Admin (verifikasi penuh)'],
    categoryKey: 'administrasi',
    categoryLabel: 'Administrasi Digital',
    icon: ClipboardCheck,
    isHighlight: true,
  },
  {
    id: 'dashboard-multi-role',
    slug: 'dashboard-multi-role',
    title: 'Dashboard Multi-Role',
    desc: 'Dashboard khusus untuk Administrator, Sekretaris Desa, Staf Desa, Kepala Desa, dan Masyarakat.',
    functionExplanation:
      'Menyediakan tampilan ringkasan dan navigasi yang disesuaikan dengan peran masing-masing pengguna agar setiap pihak hanya melihat informasi dan tindakan yang menjadi kewenangannya.',
    benefits: [
      'Admin memantau total penduduk, total pengajuan, disetujui, dan menunggu.',
      'Kepala Desa memantau surat menunggu TTD dan 5 pengajuan terbaru.',
      'Staf Desa menggunakan permission granular sesuai kelompok (sekretariat atau staf).',
    ],
    roles: ['Admin', 'Kepala Desa', 'Staf Desa', 'Masyarakat'],
    categoryKey: 'manajemen',
    categoryLabel: 'Manajemen Desa',
    icon: LayoutDashboard,
    isHighlight: true,
  },
  {
    id: 'ttd-qr',
    slug: 'tanda-tangan-digital-qr-code',
    title: 'Tanda Tangan Digital & QR Code',
    desc: 'Dukungan tanda tangan digital pejabat berwenang serta QR Code untuk memeriksa keaslian dokumen.',
    functionExplanation:
      'Menyematkan gambar tanda tangan pejabat desa dan QR Code verifikasi unik pada setiap surat resmi yang diterbitkan setelah disetujui oleh Kepala Desa atau Admin.',
    benefits: [
      'Konfigurasi nama pejabat, NIPD, dan gambar TTD/QR oleh Admin.',
      'Kode verifikasi unik sulit ditebak (bukan sekadar ID database).',
      'Dapat dipindai publik tanpa login untuk memastikan keaslian dokumen.',
    ],
    roles: ['Admin (pengaturan TTD & QR)', 'Kepala Desa (penerbitan)', 'Akses Publik (verifikasi)'],
    categoryKey: 'keamanan',
    categoryLabel: 'Keamanan Dokumen',
    icon: QrCode,
    isHighlight: true,
  },
  {
    id: 'statistik-demografi',
    slug: 'statistik-demografi',
    title: 'Statistik Demografi',
    desc: 'Visualisasi data penduduk berdasarkan jenis kelamin, umur, pekerjaan, pendidikan, dan kategori lainnya.',
    functionExplanation:
      'Menyajikan ringkasan statistik dan grafik demografi penduduk desa secara terstruktur untuk mendukung perencanaan dan pelaporan pemerintahan desa.',
    benefits: [
      'Rekapitulasi berdasarkan dusun, kelompok usia, pekerjaan, dan pendidikan.',
      'Menampilkan status dataset kependudukan terkini.',
      'Membantu pengambilan keputusan berbasis data desa.',
    ],
    roles: ['Staf Desa (dashboard kependudukan)', 'Admin', 'Kepala Desa'],
    categoryKey: 'kependudukan',
    categoryLabel: 'Data Kependudukan',
    icon: BarChart3,
    isHighlight: true,
  },

  // Fitur Kependudukan lainnya
  {
    id: 'kartu-keluarga',
    slug: 'manajemen-kartu-keluarga',
    title: 'Manajemen Kartu Keluarga',
    desc: 'Pengelolaan data keluarga, anggota keluarga, dan hubungan dalam satu kartu keluarga.',
    functionExplanation:
      'Mengelompokkan data penduduk berdasarkan nomor Kartu Keluarga dan status hubungan dalam keluarga sehingga pencarian dan validasi administrasi warga lebih akurat.',
    benefits: [
      'Memudahkan identifikasi kepala keluarga dan anggota keluarga.',
      'Mendukung kelengkapan data saat pengajuan surat kependudukan.',
    ],
    roles: ['Staf Desa (kelola data warga)'],
    categoryKey: 'kependudukan',
    categoryLabel: 'Data Kependudukan',
    icon: Users,
  },
  {
    id: 'import-export-excel',
    slug: 'import-export-data-excel',
    title: 'Import & Export Data Excel',
    desc: 'Mempermudah pengelolaan data penduduk melalui fitur unggah dan unduh file Excel.',
    functionExplanation:
      'Menyediakan fitur unggah dataset Excel beserta pratinjau dan sinkronisasi ke database (khusus Staf Desa berizin `warga_upload`), serta ekspor data penduduk ke Excel untuk Admin, Kepala Desa, dan Staf.',
    benefits: [
      'Validasi format file, struktur kolom, dan pencegahan duplikasi NIK saat impor.',
      'Pratinjau dataset sebelum disinkronkan ke database.',
      'Ekspor Excel tersedia sesuai kewenangan masing-masing role.',
    ],
    roles: ['Staf Desa (impor & ekspor)', 'Admin (ekspor saja)', 'Kepala Desa (ekspor saja)'],
    categoryKey: 'kependudukan',
    categoryLabel: 'Data Kependudukan',
    icon: FileSpreadsheet,
  },
  {
    id: 'pencarian-penduduk',
    slug: 'pencarian-data-penduduk',
    title: 'Pencarian Data Penduduk',
    desc: 'Pencarian data penduduk berdasarkan NIK, Nomor KK, atau nama secara cepat.',
    functionExplanation:
      'Memungkinkan perangkat desa mencari dan memfilter data penduduk dengan cepat pada tabel kependudukan tanpa membuka berkas fisik.',
    benefits: [
      'Pencarian instan berdasarkan NIK atau nama penduduk.',
      'Filter data untuk mempercepat layanan administrasi harian.',
    ],
    roles: ['Admin', 'Kepala Desa', 'Staf Desa'],
    categoryKey: 'kependudukan',
    categoryLabel: 'Data Kependudukan',
    icon: Search,
  },

  // Fitur Administrasi Digital lainnya
  {
    id: 'monitoring-status',
    slug: 'monitoring-status-pengajuan',
    title: 'Monitoring Status Pengajuan',
    desc: 'Masyarakat dapat memantau perkembangan pengajuan surat mulai dari pemeriksaan hingga penerbitan.',
    functionExplanation:
      'Menampilkan status terkini setiap permohonan surat secara konsisten (`Menunggu`, `Menunggu Kades`, `Perbaikan`, `Disetujui`, `Ditolak`) beserta catatan petugas.',
    benefits: [
      'Warga dapat membaca catatan perbaikan atau alasan penolakan langsung dari akunnya.',
      'Mengurangi kebutuhan warga datang berulang kali hanya untuk menanyakan status surat.',
    ],
    roles: ['Masyarakat / Warga'],
    categoryKey: 'administrasi',
    categoryLabel: 'Administrasi Digital',
    icon: Activity,
  },
  {
    id: 'template-surat',
    slug: 'template-surat-otomatis',
    title: 'Template Surat Otomatis',
    desc: 'Pembuatan dokumen surat berdasarkan template yang telah disediakan sehingga proses administrasi menjadi lebih efisien.',
    functionExplanation:
      'Mengelola format isi surat dan pratinjau dokumen secara terstandar sehingga data pemohon otomatis terisi saat surat diterbitkan.',
    benefits: [
      'Dikelola oleh Staf Desa yang memiliki izin `template_surat`.',
      'Admin dan Kepala Desa dapat melihat daftar serta pratinjau dokumen (read-only).',
    ],
    roles: ['Staf Desa (kelola template)', 'Admin (lihat & pratinjau)', 'Kepala Desa (lihat & pratinjau)'],
    categoryKey: 'administrasi',
    categoryLabel: 'Administrasi Digital',
    icon: FileText,
  },
  {
    id: 'penerbitan-pdf',
    slug: 'penerbitan-surat-pdf',
    title: 'Penerbitan Surat PDF',
    desc: 'Dokumen surat yang telah disetujui dapat diterbitkan dan diunduh dalam format PDF.',
    functionExplanation:
      'Menghasilkan dokumen PDF resmi lengkap dengan kop surat, nomor surat otomatis, tanda tangan pejabat, dan QR Code verifikasi saat pengajuan disetujui.',
    benefits: [
      'Proses penerbitan menggunakan database transaction agar nomor surat dan status tetap konsisten.',
      'Masyarakat dapat mengunduh PDF resmi langsung setelah berstatus Disetujui.',
    ],
    roles: ['Kepala Desa (penerbitan akhir)', 'Admin (penerbitan langsung)', 'Masyarakat (unduh PDF)'],
    categoryKey: 'administrasi',
    categoryLabel: 'Administrasi Digital',
    icon: FileDown,
  },

  // Fitur Keamanan & Validasi Dokumen lainnya
  {
    id: 'tanda-tangan-digital',
    slug: 'tanda-tangan-digital',
    title: 'Tanda Tangan Digital',
    desc: 'Dukungan tanda tangan digital sesuai mekanisme dan kewenangan pejabat desa.',
    functionExplanation:
      'Menyediakan pengaturan identitas pejabat penandatangan, NIPD, dan gambar tanda tangan resmi yang disematkan pada dokumen terbitan.',
    benefits: [
      'Mencatat identitas pejabat yang menyetujui dan waktu penerbitan.',
      'Perubahan tanda tangan dan kop surat otomatis berlaku pada surat berikutnya.',
    ],
    roles: ['Admin (pengaturan TTD)', 'Kepala Desa (persetujuan)'],
    categoryKey: 'keamanan',
    categoryLabel: 'Keamanan Dokumen',
    icon: PenTool,
  },
  {
    id: 'riwayat-pengajuan',
    slug: 'riwayat-pengajuan-surat',
    title: 'Riwayat Pengajuan Surat',
    desc: 'Menyimpan informasi perjalanan pengajuan dan perubahan status surat.',
    functionExplanation:
      'Merekam riwayat pengajuan pribadi masyarakat maupun daftar pengajuan di tingkat desa lengkap dengan tanggal pengajuan, status, dan keterangan.',
    benefits: [
      'Data pengajuan warga terisolasi sehingga warga tidak dapat mengakses pengajuan milik warga lain.',
      'Memudahkan penelusuran riwayat pelayanan surat desa.',
    ],
    roles: ['Masyarakat (riwayat pribadi)', 'Admin', 'Kepala Desa', 'Sekretariat Desa'],
    categoryKey: 'keamanan',
    categoryLabel: 'Keamanan Dokumen',
    icon: History,
  },

  // Fitur Manajemen Administrasi Desa lainnya
  {
    id: 'manajemen-pengguna',
    slug: 'manajemen-pengguna-hak-akses',
    title: 'Manajemen Pengguna dan Hak Akses',
    desc: 'Pengaturan akun pengguna berdasarkan peran dan kewenangan masing-masing.',
    functionExplanation:
      'Memungkinkan Admin mengelola akun Staf Desa (kelompok sekretariat/staf, jabatan, NIPD, foto, status tampil portal, dan permission granular per akun) serta menautkan akun masyarakat dengan NIK penduduk.',
    benefits: [
      'Permission granular per akun staf melalui katalog `STAFF_PERMISSION_CATALOG`.',
      'Pencegahan duplikasi NIK saat penautan akun masyarakat.',
      'Akun staf tanpa permission diarahkan ke halaman akses terbatas.',
    ],
    roles: ['Admin'],
    categoryKey: 'manajemen',
    categoryLabel: 'Manajemen Desa',
    icon: UserCog,
  },
  {
    id: 'manajemen-jenis-surat',
    slug: 'manajemen-jenis-surat',
    title: 'Manajemen Jenis Surat',
    desc: 'Pengaturan jenis layanan surat dan persyaratan administrasi.',
    functionExplanation:
      'Mengelola daftar jenis surat resmi yang tersedia di desa beserta kode surat dan aturan persyaratannya.',
    benefits: [
      'Dikelola oleh Staf Desa berizin `jenis_surat`.',
      'Terhubung langsung dengan pilihan layanan saat warga mengajukan surat.',
    ],
    roles: ['Staf Desa (kelola jenis surat)', 'Admin (lihat daftar)'],
    categoryKey: 'manajemen',
    categoryLabel: 'Manajemen Desa',
    icon: FolderCog,
  },
  {
    id: 'laporan-administrasi',
    slug: 'laporan-administrasi',
    title: 'Laporan Administrasi',
    desc: 'Rekapitulasi pengajuan, penerbitan, persetujuan, dan penolakan surat.',
    functionExplanation:
      'Menyajikan laporan pengajuan surat berdasarkan bulan, tahun, status, dan jenis surat dengan opsi cetak laporan maupun ekspor ke Excel.',
    benefits: [
      'Data laporan bersumber langsung dari transaksi database.',
      'Mendukung cetak PDF dan ekspor Excel untuk arsip desa.',
    ],
    roles: ['Admin', 'Kepala Desa', 'Sekretariat Desa (izin laporan_surat)'],
    categoryKey: 'manajemen',
    categoryLabel: 'Manajemen Desa',
    icon: FileCheck2,
  },
  {
    id: 'konfigurasi-sistem',
    slug: 'konfigurasi-sistem-desa',
    title: 'Konfigurasi Sistem Desa',
    desc: 'Pengaturan identitas desa, logo, kop surat, informasi pejabat, dan konfigurasi portal.',
    functionExplanation:
      'Mengatur kop surat 4 baris beserta logo, tanda tangan dan QR pejabat, serta konten portal publik dan struktur perangkat desa.',
    benefits: [
      'Pengaturan terpusat melalui panel Admin.',
      'Perubahan kop surat langsung diterapkan pada dokumen surat yang diterbitkan berikutnya.',
    ],
    roles: ['Admin'],
    categoryKey: 'manajemen',
    categoryLabel: 'Manajemen Desa',
    icon: Settings,
  },

  // Fitur yang Akan Datang (belum aktif pada rilis saat ini)
  {
    id: 'upcoming-apbdes',
    slug: 'transparansi-anggaran-apbdes',
    title: 'Transparansi Anggaran & APBDes',
    desc: 'Publikasi ringkasan realisasi anggaran dan program pembangunan desa yang mudah dipantau masyarakat.',
    functionExplanation:
      'Rencana modul informasi publik untuk menyajikan ringkasan pendapatan, belanja, dan program pembangunan desa secara transparan.',
    benefits: [
      'Status: Masih dalam rencana pengembangan (belum aktif pada rilis saat ini).',
    ],
    roles: ['Akan Datang'],
    categoryKey: 'manajemen',
    categoryLabel: 'Fitur Mendatang',
    icon: Wallet,
    isUpcoming: true,
  },
  {
    id: 'upcoming-whatsapp',
    slug: 'notifikasi-status-surat-whatsapp',
    title: 'Notifikasi Status Surat via WhatsApp',
    desc: 'Pemberitahuan otomatis kepada warga saat pengajuan surat diperiksa, perlu perbaikan, atau siap diunduh.',
    functionExplanation:
      'Rencana integrasi notifikasi otomatis ke nomor WhatsApp pemohon setiap terjadi perubahan status pengajuan surat.',
    benefits: [
      'Status: Masih dalam rencana pengembangan (belum aktif pada rilis saat ini).',
    ],
    roles: ['Akan Datang'],
    categoryKey: 'administrasi',
    categoryLabel: 'Fitur Mendatang',
    icon: BellRing,
    isUpcoming: true,
  },
  {
    id: 'upcoming-peta',
    slug: 'pemetaan-wilayah-potensi-desa',
    title: 'Pemetaan Wilayah & Potensi Desa',
    desc: 'Visualisasi data wilayah RT/RW/Dusun dan potensi ekonomi desa dalam tampilan peta interaktif.',
    functionExplanation:
      'Rencana modul pemetaan wilayah dusun/RT/RW dan potensi desa untuk melengkapi informasi profil desa.',
    benefits: [
      'Status: Masih dalam rencana pengembangan (belum aktif pada rilis saat ini).',
    ],
    roles: ['Akan Datang'],
    categoryKey: 'kependudukan',
    categoryLabel: 'Fitur Mendatang',
    icon: MapPinned,
    isUpcoming: true,
  },
];
