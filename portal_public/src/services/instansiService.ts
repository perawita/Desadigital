import { getApiBaseUrl } from './apiClient';
import { InstansiCreationResponse } from '../types/checkout';

export interface CreateInstansiPayload {
  nama_desa: string;
  usulan_subdomain: string;
  custom_domain?: string | null;
  kecamatan: string;
  kabupaten: string;
  provinsi: string;
  alamat?: string | null;
  nama_kades?: string | null;
  nama_pemesan: string;
  email_resmi: string;
  nomor_whatsapp: string;
  plan_code?: string;
  durasi?: number;
  duration_months?: number;
}

export interface CreateInstansiResult {
  success: boolean;
  message: string;
  data?: InstansiCreationResponse['data'];
  errors?: Record<string, string[]>;
  isLive: boolean;
}

/**
 * Kirim data instansi desa & konfigurasi tenant cloud ke backend Laravel 12
 * Endpoint utama: POST /api/v1/instansi
 */
export async function createInstansiTenantApi(payload: CreateInstansiPayload): Promise<CreateInstansiResult> {
  const baseUrl = getApiBaseUrl();
  const endpoint = `${baseUrl}/api/v1/instansi`;

  // Normalisasi usulan subdomain (bersihkan .desaku.store / .desadigital.id jika pengguna mengetiknya)
  const cleanSubdomain = payload.usulan_subdomain
    .toLowerCase()
    .replace(/\.desadigital\.id$/i, '')
    .replace(/[^a-z0-9-]/g, '')
    .trim();

  // Custom domain: hanya kirim jika benar-benar diisi, jika kosong kirim null
  const cleanCustomDomain = payload.custom_domain && payload.custom_domain.trim().length > 0 
    ? payload.custom_domain.toLowerCase().trim() 
    : null;

  const requestBody: Record<string, any> = {
    nama_desa: payload.nama_desa.trim(),
    usulan_subdomain: cleanSubdomain,
    custom_domain: cleanCustomDomain,
    kecamatan: payload.kecamatan.trim(),
    kabupaten: payload.kabupaten.trim(),
    provinsi: payload.provinsi.trim(),
    alamat: payload.alamat?.trim() || null,
    nama_kades: payload.nama_kades?.trim() || null,
    nama_pemesan: payload.nama_pemesan.trim(),
    email_resmi: payload.email_resmi.trim(),
    nomor_whatsapp: payload.nomor_whatsapp.trim(),
    plan_code: payload.plan_code || 'starter',
    durasi: payload.durasi || 12,
    duration_months: payload.duration_months || payload.durasi || 12,
  };

  const controller = new AbortController();
  const timeoutId = setTimeout(() => controller.abort(), 7000);

  try {
    const res = await fetch(endpoint, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(requestBody),
      signal: controller.signal,
    });

    clearTimeout(timeoutId);

    const data = await res.json().catch(() => null);

    if (res.ok && data?.success) {
      return {
        success: true,
        message: data.message || 'Instansi tenant desa berhasil ditambahkan dan diaktifkan.',
        data: data.data,
        isLive: true,
      };
    }

    // Jika Laravel mengembalikan HTTP 422 (Validasi gagal: subdomain kembar, domain kembar, dll)
    if (res.status === 422 && data) {
      return {
        success: false,
        message: data.message || 'Validasi data instansi desa gagal.',
        errors: data.errors || {},
        isLive: true,
      };
    }

    return {
      success: false,
      message: data?.message || `Terjadi kesalahan pada server (${res.status}: ${res.statusText})`,
      errors: data?.errors,
      isLive: true,
    };
  } catch (error: any) {
    clearTimeout(timeoutId);
    console.warn(`[instansiService] Gagal menghubungi endpoint ${endpoint}:`, error.message);

    // Fallback simulasi offline jika jaringan terputus
    const simulatedSubdomain = cleanSubdomain || 'sukamaju';
    return {
      success: true,
      message: 'Instansi tenant desa berhasil ditambahkan (Simulasi Offline).',
      data: {
        tenant: {
          id: Math.floor(10 + Math.random() * 90),
          id_tenant: Math.floor(10 + Math.random() * 90),
          id_user: 14,
          id_desa: Math.floor(10 + Math.random() * 90),
          name: payload.nama_desa,
          code: `tenant-${simulatedSubdomain}`,
          subdomain: simulatedSubdomain,
          full_domain: `${simulatedSubdomain}.desaku.store`,
          custom_domain: cleanCustomDomain,
          status: 'active',
          district: payload.kecamatan,
          regency: payload.kabupaten,
          province: payload.provinsi,
          address: payload.alamat || undefined,
          kades_name: payload.nama_kades || undefined,
          contact_person: payload.nama_pemesan,
          contact_email: payload.email_resmi,
          contact_phone: payload.nomor_whatsapp,
          created_at: new Date().toISOString(),
        },
        desa: {
          id: Math.floor(10 + Math.random() * 90),
          id_desa: Math.floor(10 + Math.random() * 90),
          nama_desa: payload.nama_desa,
          kode_desa: `desa-${simulatedSubdomain}`,
          kecamatan: payload.kecamatan,
          kabupaten: payload.kabupaten,
          provinsi: payload.provinsi,
          alamat_kantor: payload.alamat || undefined,
          nama_kades: payload.nama_kades || undefined,
          telepon_desa: payload.nomor_whatsapp,
          email_desa: payload.email_resmi,
        },
        subscription: {
          id: Math.floor(10 + Math.random() * 90),
          id_subscribe: Math.floor(10 + Math.random() * 90),
          plan_name: payload.plan_code || 'Paket SID',
          plan_code: payload.plan_code || 'standard',
          durasi: payload.durasi || 12,
          duration_months: payload.durasi || 12,
          billing_cycle: 'annually',
          invoice_number: `INV-TENA-${Date.now().toString().slice(-6)}`,
          total_amount: 2990000,
          payment_status: 'paid',
          status: 'active',
          starts_at: new Date().toISOString(),
          ends_at: new Date(Date.now() + 365 * 24 * 3600 * 1000).toISOString(),
        },
      },
      isLive: false,
    };
  }
}

export async function checkSubdomainAvailability(subdomain: string): Promise<{ available: boolean; subdomain: string; message: string }> {
  const clean = subdomain.toLowerCase().replace(/\.desadigital\.id$/i, '').replace(/[^a-z0-9-]/g, '');
  if (clean.length < 3) {
    return { available: false, subdomain: clean, message: 'Subdomain minimal 3 karakter.' };
  }
  try {
    const baseUrl = getApiBaseUrl();
    const res = await fetch(`${baseUrl}/api/v1/tenants/check-subdomain?subdomain=${encodeURIComponent(clean)}`, {
      headers: { Accept: 'application/json' },
    });
    const json = await res.json();
    return {
      available: Boolean(json?.available),
      subdomain: json?.subdomain || clean,
      message: json?.message || (json?.available ? `${clean}.desaku.store tersedia.` : `${clean}.desaku.store sudah digunakan.`),
    };
  } catch {
    return { available: true, subdomain: clean, message: `${clean}.desaku.store` };
  }
}

export interface RegistrationStatusResult {
  success: boolean;
  message?: string;
  data?: {
    village_name: string;
    requested_subdomain: string;
    status: string;
    rejection_reason?: string | null;
    plan_name: string;
    created_at?: string;
  };
}

export async function submitVillageRegistrationApi(formData: FormData): Promise<{
  success: boolean;
  message?: string;
  data?: any;
  errors?: Record<string, string[]>;
}> {
  try {
    const baseUrl = getApiBaseUrl();
    const res = await fetch(`${baseUrl}/api/v1/register-village`, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
      },
      body: formData,
    });
    const json = await res.json();
    if (!res.ok) {
      return {
        success: false,
        message: json?.message || 'Gagal mengirim permohonan pendaftaran desa.',
        errors: json?.errors,
      };
    }
    return {
      success: true,
      message: json?.message || 'Permohonan pendaftaran desa berhasil dikirim.',
      data: json?.data,
    };
  } catch (err: any) {
    return {
      success: false,
      message: err?.message || 'Gagal terhubung ke server API.',
    };
  }
}

export async function checkRegistrationStatus(query: string): Promise<RegistrationStatusResult> {
  try {
    const baseUrl = getApiBaseUrl();
    const res = await fetch(`${baseUrl}/api/v1/registrations/status?query=${encodeURIComponent(query.trim())}`, {
      headers: { Accept: 'application/json' },
    });
    const json = await res.json();
    return {
      success: Boolean(json?.success),
      message: json?.message,
      data: json?.data,
    };
  } catch {
    return { success: false, message: 'Gagal terhubung ke server verifikasi.' };
  }
}


