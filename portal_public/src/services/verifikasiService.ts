import { apiRequest, SaaSApiError } from './apiClient';

export interface VerifikasiSuratData {
  valid: boolean;
  kode_verifikasi: string;
  nomor_surat?: string;
  jenis_surat?: string;
  tanggal_terbit?: string;
  pejabat_penerbit?: string;
  jabatan_pejabat?: string;
  nama_desa?: string;
  status?: string;
  message?: string;
}

export interface VerifikasiSuratResult {
  found: boolean;
  valid: boolean;
  data?: VerifikasiSuratData;
  message: string;
  isOffline?: boolean;
}

function normalizeVerifikasiPayload(raw: any, kode: string): VerifikasiSuratData {
  const src = raw?.data || raw?.surat || raw || {};
  const valid = Boolean(
    src.valid ??
      (raw?.success !== false && (src.nomor_surat || src.status === 'Disetujui'))
  );

  return {
    valid,
    kode_verifikasi: String(src.kode_verifikasi || kode),
    nomor_surat: src.nomor_surat || src.no_surat || '-',
    jenis_surat: src.jenis_surat || src.nama_surat || '-',
    tanggal_terbit: src.tanggal_terbit || src.tgl_terbit || src.created_at || '-',
    pejabat_penerbit: src.pejabat_penerbit || src.nama_pejabat || src.penandatangan || '-',
    jabatan_pejabat: src.jabatan_pejabat || src.jabatan || 'Kepala Desa',
    nama_desa: src.nama_desa || undefined,
    status: src.status || (valid ? 'Disetujui' : 'Tidak Valid'),
    message: raw?.message || src.message,
  };
}

/**
 * Verifikasi keaslian surat berdasarkan kode unik QR Code.
 * Hanya memetakan informasi publik yang aman (tanpa NIK lengkap atau alamat pribadi).
 */
export async function verifySuratByKode(rawKode: string): Promise<VerifikasiSuratResult> {
  const kode = rawKode.trim();
  if (!kode) {
    return {
      found: false,
      valid: false,
      message: 'Kode verifikasi surat wajib diisi.',
    };
  }

  try {
    const { data } = await apiRequest<any>(
      `/api/v1/verifikasi/${encodeURIComponent(kode)}`,
      {
        method: 'GET',
        timeoutMs: 5000,
      }
    );

    const normalized = normalizeVerifikasiPayload(data, kode);
    if (!normalized.valid) {
      return {
        found: false,
        valid: false,
        data: normalized,
        message: normalized.message || 'Surat tidak ditemukan atau dinyatakan tidak valid.',
      };
    }

    return {
      found: true,
      valid: true,
      data: normalized,
      message: normalized.message || 'Surat resmi terverifikasi asli dalam sistem.',
    };
  } catch (err: any) {
    if (err instanceof SaaSApiError) {
      if (err.statusCode === 404 || err.statusCode === 422) {
        return {
          found: false,
          valid: false,
          message: 'Surat dengan kode verifikasi tersebut tidak ditemukan atau tidak valid.',
        };
      }

      if (err.errorCode === 'NETWORK_ERROR') {
        return {
          found: false,
          valid: false,
          isOffline: true,
          message: 'Server verifikasi sedang tidak dapat dihubungi. Silakan coba beberapa saat lagi.',
        };
      }

      return {
        found: false,
        valid: false,
        message: err.message || 'Gagal memverifikasi keaslian surat.',
      };
    }

    return {
      found: false,
      valid: false,
      message: 'Terjadi kesalahan saat memeriksa keaslian surat.',
    };
  }
}
