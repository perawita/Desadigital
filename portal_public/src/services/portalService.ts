import { apiRequest } from './apiClient';

export interface PerangkatDesaItem {
  id: string | number;
  nama: string;
  jabatan: string;
  foto_url?: string | null;
  urutan?: number;
}

export interface PengumumanItem {
  id: string | number;
  judul: string;
  tanggal?: string | null;
  waktu?: string | null;
  gambar_url?: string | null;
  ringkasan?: string | null;
  isi?: string | null;
  label?: string | null;
}

export interface LayananSuratItem {
  id: string | number;
  kode_surat?: string | null;
  nama_surat: string;
  deskripsi?: string | null;
  persyaratan?: string[];
}

export interface TataCaraStep {
  langkah: number;
  judul: string;
  deskripsi: string;
}

export interface PortalDesaData {
  nama_desa?: string | null;
  hero_judul?: string | null;
  hero_deskripsi?: string | null;
  tentang?: {
    judul?: string | null;
    deskripsi?: string | null;
    sejarah?: string | null;
    visi?: string | null;
    misi?: string[];
    potensi?: string | null;
  };
  perangkat_desa: PerangkatDesaItem[];
  pengumuman: PengumumanItem[];
  layanan_surat: LayananSuratItem[];
  tata_cara: TataCaraStep[];
  footer?: {
    nama?: string | null;
    alamat?: string | null;
    telepon?: string | null;
    email?: string | null;
    copyright?: string | null;
  };
}

export interface PortalDesaResult {
  isLive: boolean;
  data: PortalDesaData | null;
}

function parseStringArray(val: unknown): string[] {
  if (Array.isArray(val)) {
    return val.map((v) => String(v).trim()).filter(Boolean);
  }
  if (typeof val === 'string') {
    const trimmed = val.trim();
    if (!trimmed) return [];
    try {
      const parsed = JSON.parse(trimmed);
      if (Array.isArray(parsed)) {
        return parsed.map((v) => String(v).trim()).filter(Boolean);
      }
    } catch {
      return trimmed
        .split(/\r?\n|,|;/)
        .map((s) => s.trim())
        .filter(Boolean);
    }
  }
  return [];
}

function isTruthyFlag(val: unknown, defaultValue = true): boolean {
  if (val === undefined || val === null) return defaultValue;
  if (typeof val === 'boolean') return val;
  if (typeof val === 'number') return val === 1;
  const s = String(val).trim().toLowerCase();
  return s === '1' || s === 'true' || s === 'aktif' || s === 'active' || s === 'ya';
}

function normalizePortalPayload(raw: any): PortalDesaData | null {
  if (!raw || typeof raw !== 'object') return null;
  const src = raw.data || raw.portal || raw;
  if (!src || typeof src !== 'object') return null;

  const setting = src.portal_setting || src.setting || src;

  // Hanya perangkat desa yang aktif DAN diizinkan tampil di portal publik
  const rawPerangkat = Array.isArray(src.perangkat_desa)
    ? src.perangkat_desa
    : Array.isArray(src.struktur_organisasi)
      ? src.struktur_organisasi
      : [];

  const perangkat_desa: PerangkatDesaItem[] = rawPerangkat
    .filter((p: any) => {
      const isAktif = isTruthyFlag(p?.aktif ?? p?.is_active ?? p?.status, true);
      const isTampil = isTruthyFlag(p?.tampil_di_portal ?? p?.show_on_portal ?? p?.is_public, true);
      return isAktif && isTampil && Boolean(p?.nama || p?.name);
    })
    .map((p: any, idx: number) => ({
      id: p.id ?? p.id_user ?? idx + 1,
      nama: String(p.nama || p.name),
      jabatan: String(p.jabatan || p.role_label || 'Perangkat Desa'),
      foto_url: p.foto_url || p.foto || p.avatar_url || null,
      urutan: Number(p.urutan ?? p.order ?? idx + 1),
    }))
    .sort((a: PerangkatDesaItem, b: PerangkatDesaItem) => (a.urutan ?? 99) - (b.urutan ?? 99));

  // Pengumuman resmi (jika berbentuk array atau single setting dari PortalSetting)
  const rawPengumuman = Array.isArray(src.pengumuman) ? src.pengumuman : [];
  const pengumuman: PengumumanItem[] = rawPengumuman
    .filter((item: any) => isTruthyFlag(item?.aktif ?? item?.is_active, true) && Boolean(item?.judul || item?.title))
    .map((item: any, idx: number) => ({
      id: item.id ?? idx + 1,
      judul: String(item.judul || item.title),
      tanggal: item.tanggal || item.hari || item.published_at || null,
      waktu: item.waktu || null,
      gambar_url: item.gambar_url || item.gambar || item.image_url || null,
      ringkasan: item.ringkasan || item.catatan || item.summary || null,
      isi: item.isi || item.konten || item.catatan || item.ringkasan || null,
      label: item.label || 'Pengumuman',
    }));

  if (
    pengumuman.length === 0 &&
    isTruthyFlag(setting?.pengumuman_aktif, false) &&
    setting?.pengumuman_judul
  ) {
    pengumuman.push({
      id: 'portal-announcement-1',
      judul: String(setting.pengumuman_judul),
      tanggal: setting.pengumuman_hari || null,
      waktu: setting.pengumuman_waktu || null,
      gambar_url: setting.pengumuman_gambar || null,
      ringkasan: setting.pengumuman_catatan || null,
      isi: setting.pengumuman_catatan || null,
      label: setting.pengumuman_label || 'Pengumuman',
    });
  }

  // Hanya layanan surat yang berstatus Aktif
  const rawLayanan = Array.isArray(src.layanan_surat)
    ? src.layanan_surat
    : Array.isArray(src.layananTemplates)
      ? src.layananTemplates
      : [];

  const layanan_surat: LayananSuratItem[] = rawLayanan
    .filter((l: any) => {
      const active = isTruthyFlag(l?.status ?? l?.is_active ?? 'Aktif', true);
      return active && Boolean(l?.nama_surat || l?.judul_surat || l?.name);
    })
    .map((l: any, idx: number) => ({
      id: l.id ?? l.id_template_surat ?? l.id_jenis_surat ?? idx + 1,
      kode_surat: l.kode_surat || l.jenis_surat?.kode_surat || null,
      nama_surat: String(l.nama_surat || l.judul_surat || l.jenis_surat?.nama_surat || l.name),
      deskripsi: l.deskripsi || l.isi_pembuka || null,
      persyaratan: parseStringArray(l.persyaratan),
    }));

  const rawTataCara = Array.isArray(src.tata_cara) ? src.tata_cara : [];
  const tata_cara: TataCaraStep[] = rawTataCara
    .filter((t: any) => Boolean(t?.judul || t?.title))
    .map((t: any, idx: number) => ({
      langkah: Number(t.langkah ?? t.step ?? idx + 1),
      judul: String(t.judul || t.title),
      deskripsi: String(t.deskripsi || t.desc || ''),
    }));

  return {
    nama_desa: setting?.nama_desa || null,
    hero_judul: setting?.hero_judul || null,
    hero_deskripsi: setting?.hero_deskripsi || null,
    tentang: {
      judul: setting?.tentang_judul || null,
      deskripsi: setting?.tentang_deskripsi || null,
      sejarah: setting?.sejarah_desa || setting?.sejarah || null,
      visi: setting?.visi || null,
      misi: parseStringArray(setting?.misi),
      potensi: setting?.potensi_desa || setting?.potensi || null,
    },
    perangkat_desa,
    pengumuman,
    layanan_surat,
    tata_cara,
    footer: {
      nama: setting?.footer_nama || setting?.nama_desa || null,
      alamat: setting?.footer_alamat || setting?.alamat_desa || null,
      telepon: setting?.telepon_desa || setting?.kontak_telepon || null,
      email: setting?.email_desa || setting?.kontak_email || null,
      copyright: setting?.footer_copyright || null,
    },
  };
}

/**
 * Mengambil konfigurasi dan konten Portal Publik Desa dari backend sesuai tenant aktif (X-Tenant-Code).
 * Tidak menggunakan data dummy jika backend tidak tersedia atau belum dikonfigurasi.
 */
export async function fetchPortalDesaData(): Promise<PortalDesaResult> {
  try {
    const { data } = await apiRequest<any>('/api/v1/portal', {
      method: 'GET',
      timeoutMs: 4000,
    });
    return {
      isLive: true,
      data: normalizePortalPayload(data),
    };
  } catch {
    return {
      isLive: false,
      data: null,
    };
  }
}
