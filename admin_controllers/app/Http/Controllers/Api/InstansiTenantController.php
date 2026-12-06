<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Control\Desa;
use App\Models\Control\Plan;
use App\Models\Control\Subscription;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InstansiTenantController extends Controller
{
    /**
     * Endpoint Tambah Instansi Tenant Desa Baru.
     *
     * Bidang yang diproses:
     * 1. Data Instansi Desa & Pengaturan Tenant Cloud:
     *    - Nama Desa / Instansi (Required)
     *    - Usulan Subdomain Tenant (Required, unik, domain khusus .desadigital.id)
     *    - Custom Domain Desa (Opsional, unik)
     *    - Kecamatan (Required)
     *    - Kabupaten / Kota (Required)
     *    - Provinsi (Required)
     *    - Alamat Lengkap Kantor Desa (Opsional)
     *
     * 2. Data Pemesan & Penanggung Jawab Instansi:
     *    - Nama Kepala Desa / Lurah (Opsional)
     *    - Nama Lengkap Pemesan / Operator SID (Required)
     *    - Alamat Email Resmi (Required, valid email)
     *    - Nomor WhatsApp Aktif (Required)
     *
     * 3. Paket Langganan Awal (Opsional):
     *    - Pilih Paket (Opsional, bisa berupa ID angka atau kode/nama paket)
     *    - Durasi Langganan (Opsional, angka atau string seperti "12 Bulan", default: 12)
     *
     * Proses penyimpanan identik dengan modul tenant desa pada halaman admin:
     * - Menyimpan/menghubungkan User penanggung jawab (Role: tenant, Status: active)
     * - Menyimpan entitas Data Desa ke tabel 'desa'
     * - Menerbitkan Tenant ke tabel 'tenants' dengan relasi id_user dan id_desa
     * - Mengaktifkan Paket Langganan ke tabel 'subscriptions' (Single Source of Truth)
     *   serta menyinkronkan modul dan kuota fitur tenant.
     *
     * @param Request $request
     * @return JsonResponse Status 201 jika berhasil
     */
    public function store(Request $request): JsonResponse
    {
        $input = $request->all();

        // 1. Normalisasi parameter Data Instansi Desa & Pengaturan Tenant Cloud
        $namaDesa = $input['nama_desa'] ?? $input['nama_instansi'] ?? $input['nama desa'] ?? $input['nama instansi'] ?? $input['village_name'] ?? $input['name'] ?? null;
        
        $rawSubdomain = $input['usulan_subdomain'] ?? $input['subdomain'] ?? $input['usulan subdomain'] ?? $input['sub_domain'] ?? $input['requested_subdomain'] ?? null;
        $usulanSubdomain = null;
        if (!empty($rawSubdomain)) {
            // Bersihkan suffix .desadigital.id jika dikirimkan oleh frontend
            $cleaned = preg_replace('/\.desadigital\.id$/i', '', trim($rawSubdomain));
            $usulanSubdomain = strtolower(preg_replace('/[^a-z0-9\-]/', '', $cleaned));
        }

        $rawCustomDomain = $input['custom_domain'] ?? $input['custom_domain_desa'] ?? $input['coustem domain'] ?? $input['domain'] ?? null;
        $customDomain = null;
        if (!empty($rawCustomDomain)) {
            $cleanedCustom = strtolower(trim($rawCustomDomain));
            $cleanedCustom = preg_replace('#^https?://#i', '', $cleanedCustom);
            $customDomain = rtrim($cleanedCustom, '/');
        }

        $kecamatan = $input['kecamatan'] ?? $input['district'] ?? null;
        $kabupaten = $input['kabupaten'] ?? $input['kabupaten_kota'] ?? $input['kabupaten / kota'] ?? $input['regency'] ?? $input['city'] ?? null;
        $provinsi = $input['provinsi'] ?? $input['provinsi'] ?? $input['province'] ?? null;
        $alamat = $input['alamat'] ?? $input['alamat_lengkap'] ?? $input['alamat_kantor'] ?? $input['address'] ?? null;

        // 2. Normalisasi parameter Data Pemesan & Penanggung Jawab Instansi
        $namaKades = $input['nama_kades'] ?? $input['nama_kepala_desa'] ?? $input['kades_name'] ?? $input['kades'] ?? $input['kepala_desa'] ?? null;
        $namaPemesan = $input['nama_pemesan'] ?? $input['nama_lengkap_pemesan'] ?? $input['operator_sid'] ?? $input['contact_person'] ?? $input['applicant_name'] ?? $input['operator_name'] ?? null;
        $emailResmi = $input['email_resmi'] ?? $input['alamat_email_resmi'] ?? $input['contact_email'] ?? $input['applicant_email'] ?? $input['email'] ?? null;
        $nomorWhatsapp = $input['nomor_whatsapp'] ?? $input['nomor_whatsapp_aktif'] ?? $input['whatsapp'] ?? $input['contact_phone'] ?? $input['applicant_phone'] ?? $input['kontak'] ?? $input['phone'] ?? $input['nomer'] ?? null;

        // 3. Normalisasi parameter Paket Langganan Awal (Opsional)
        $pilihPaket = $input['pilih_paket'] ?? $input['paket'] ?? $input['plan_id'] ?? $input['id_plan'] ?? $input['initial_plan_id'] ?? $input['plan_code'] ?? $input['plan_name'] ?? null;
        $durasiRaw = $input['durasi_langganan'] ?? $input['durasi'] ?? $input['duration_months'] ?? $input['initial_duration'] ?? $input['durasi_bulan'] ?? null;
        
        $durasiMonths = 12; // Default 12 bulan
        if ($durasiRaw !== null) {
            if (is_numeric($durasiRaw)) {
                $durasiMonths = max(1, (int) $durasiRaw);
            } elseif (is_string($durasiRaw) && preg_match('/\d+/', $durasiRaw, $matches)) {
                $durasiMonths = max(1, (int) $matches[0]);
            }
        }

        // Merge ke dalam request agar validator standar Laravel berjalan akurat
        $request->merge([
            'nama_desa' => $namaDesa,
            'usulan_subdomain' => $usulanSubdomain,
            'custom_domain' => $customDomain,
            'kecamatan' => $kecamatan,
            'kabupaten' => $kabupaten,
            'provinsi' => $provinsi,
            'alamat' => $alamat,
            'nama_kades' => $namaKades,
            'nama_pemesan' => $namaPemesan,
            'email_resmi' => $emailResmi,
            'nomor_whatsapp' => $nomorWhatsapp,
            'pilih_paket' => $pilihPaket,
            'durasi_langganan' => $durasiMonths,
        ]);

        $validated = $request->validate([
            'nama_desa' => 'required|string|max:255',
            'usulan_subdomain' => 'required|string|max:100|unique:control.tenants,subdomain',
            'custom_domain' => 'nullable|string|max:150|unique:control.tenants,custom_domain',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'nama_kades' => 'nullable|string|max:255',
            'nama_pemesan' => 'required|string|max:255',
            'email_resmi' => 'required|email|max:255',
            'nomor_whatsapp' => 'required|string|max:50',
            'pilih_paket' => 'nullable',
            'durasi_langganan' => 'nullable|integer|min:1|max:120',
        ], [
            'nama_desa.required' => 'Nama Desa / Instansi wajib diisi.',
            'usulan_subdomain.required' => 'Usulan Subdomain Tenant wajib diisi.',
            'usulan_subdomain.unique' => 'Subdomain tenant ini sudah digunakan oleh instansi lain.',
            'custom_domain.unique' => 'Custom domain ini sudah digunakan oleh instansi lain.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'kabupaten.required' => 'Kabupaten / Kota wajib diisi.',
            'provinsi.required' => 'Provinsi wajib diisi.',
            'nama_pemesan.required' => 'Nama Lengkap Pemesan / Operator SID wajib diisi.',
            'email_resmi.required' => 'Alamat Email Resmi wajib diisi.',
            'email_resmi.email' => 'Format email resmi tidak valid.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
        ]);

        return DB::connection('control')->transaction(function () use ($validated, $durasiMonths) {
            // -------------------------------------------------------------
            // 1. Simpan atau Hubungkan Member User (Penanggung Jawab Instansi)
            // -------------------------------------------------------------
            $nameParts = explode(' ', trim($validated['nama_pemesan']), 2);
            $namaDepan = $nameParts[0] ?: 'Admin';
            $namaBelakang = $nameParts[1] ?? '';

            $user = User::firstOrNew(['email' => $validated['email_resmi']]);
            $user->name = $validated['nama_pemesan'];
            $user->nama_depan = $user->nama_depan ?: $namaDepan;
            $user->nama_belakang = $user->nama_belakang ?: $namaBelakang;
            $user->nomer = $validated['nomor_whatsapp'];
            $user->role = 'tenant';
            $user->status = 'inactive';
            $user->online = false;
            if (!$user->exists) {
                $user->password = Hash::make(Str::random(12));
            }
            $user->save();

            if (empty($user->id_user)) {
                $user->update(['id_user' => $user->id]);
            }

            // -------------------------------------------------------------
            // 2. Simpan Data Entitas Desa (Tabel 'desa')
            // -------------------------------------------------------------
            $baseKodeDesa = 'desa-' . $validated['usulan_subdomain'];
            $kodeDesa = $baseKodeDesa;
            $counter = 1;
            while (Desa::where('kode_desa', $kodeDesa)->exists()) {
                $kodeDesa = "{$baseKodeDesa}-{$counter}";
                $counter++;
            }

            $desa = Desa::create([
                'nama_desa' => $validated['nama_desa'],
                'kode_desa' => $kodeDesa,
                'kecamatan' => $validated['kecamatan'],
                'kabupaten' => $validated['kabupaten'],
                'provinsi' => $validated['provinsi'],
                'alamat_kantor' => $validated['alamat'] ?? null,
                'nama_kades' => $validated['nama_kades'] ?? null,
                'telepon_desa' => $validated['nomor_whatsapp'],
                'email_desa' => $validated['email_resmi'],
            ]);

            if (empty($desa->id_desa)) {
                $desa->update(['id_desa' => $desa->id]);
            }

            // -------------------------------------------------------------
            // 3. Terbitkan Instansi Tenant Baru (Tabel 'tenants')
            // -------------------------------------------------------------
            $baseTenantCode = 'tenant-' . $validated['usulan_subdomain'];
            $tenantCode = $baseTenantCode;
            $tCounter = 1;
            while (Tenant::where('code', $tenantCode)->exists()) {
                $tenantCode = "{$baseTenantCode}-{$tCounter}";
                $tCounter++;
            }

            $tenant = Tenant::create([
                'id_user' => $user->id_user ?? $user->id,
                'id_desa' => $desa->id_desa ?? $desa->id,
                'name' => $validated['nama_desa'],
                'code' => $tenantCode,
                'subdomain' => $validated['usulan_subdomain'],
                'custom_domain' => $validated['custom_domain'] ?? null,
                'kades_name' => $validated['nama_kades'] ?? null,
                'contact_person' => $validated['nama_pemesan'],
                'contact_email' => $validated['email_resmi'],
                'contact_phone' => $validated['nomor_whatsapp'],
                'district' => $validated['kecamatan'],
                'regency' => $validated['kabupaten'],
                'province' => $validated['provinsi'],
                'address' => $validated['alamat'] ?? null,
                'status' => 'inactive',
            ]);

            if (empty($tenant->id_tenant)) {
                $tenant->update(['id_tenant' => $tenant->id]);
            }

            // Tautkan tenant_id pada user operator/penanggung jawab
            $user->update(['tenant_id' => $tenant->id]);

            // -------------------------------------------------------------
            // 4. Proses Paket Langganan Awal (Tabel 'subscriptions' - SSOT)
            // -------------------------------------------------------------
            $subscription = null;
            if (!empty($validated['pilih_paket'])) {
                $planInput = $validated['pilih_paket'];
                $plan = null;

                if (is_numeric($planInput)) {
                    $plan = Plan::with(['modules', 'features', 'prices'])->find((int) $planInput);
                }

                if (!$plan && is_string($planInput)) {
                    $plan = Plan::with(['modules', 'features', 'prices'])
                        ->where('code', $planInput)
                        ->orWhere('name', $planInput)
                        ->orWhere('name', 'like', "%{$planInput}%")
                        ->orWhere('tier_tag', 'like', "%{$planInput}%")
                        ->first();
                }

                // Fallback pencocokan nama populer seperti "Paket Basic"
                if (!$plan && is_string($planInput)) {
                    $lower = strtolower($planInput);
                    if (str_contains($lower, 'basic') || str_contains($lower, 'rintisan') || str_contains($lower, 'starter')) {
                        $plan = Plan::with(['modules', 'features', 'prices'])->where('code', 'starter')->first();
                    } elseif (str_contains($lower, 'berkembang') || str_contains($lower, 'standar') || str_contains($lower, 'standard')) {
                        $plan = Plan::with(['modules', 'features', 'prices'])->where('code', 'standard')->first();
                    } elseif (str_contains($lower, 'mandiri') || str_contains($lower, 'pro')) {
                        $plan = Plan::with(['modules', 'features', 'prices'])->where('code', 'pro')->first();
                    } elseif (str_contains($lower, 'enterprise') || str_contains($lower, 'pemda')) {
                        $plan = Plan::with(['modules', 'features', 'prices'])->where('code', 'enterprise')->first();
                    }
                }

                if ($plan) {
                    $subscription = $tenant->activatePlan($plan, [
                        'duration_months' => $durasiMonths,
                        'status' => 'active',
                        'tenant_status' => 'inactive',
                        'keep_tenant_status' => true,
                    ]);

                    // Pastikan status tenant tetap inactive sesuai instruksi
                    $tenant->update(['status' => 'inactive']);
                }
            }

            // -------------------------------------------------------------
            // 5. Catat Log Audit Sistem (System Activity)
            // -------------------------------------------------------------
            SystemActivity::log(
                'CREATE_INSTANSI',
                "Tambah instansi desa baru: {$tenant->name} (Subdomain: {$tenant->subdomain}.desadigital.id) - Status: Inactive" . ($subscription ? " dengan paket: {$subscription->plan?->name} ({$durasiMonths} Bulan)" : ''),
                tenantId: $tenant->id,
                userId: $user->id
            );

            // -------------------------------------------------------------
            // 6. Return JSON Response 201 Created
            // -------------------------------------------------------------
            return response()->json([
                'success' => true,
                'message' => "Instansi tenant desa {$tenant->name} berhasil ditambahkan dengan status inactive (non-aktif).",
                'data' => [
                    'tenant' => [
                        'id' => $tenant->id,
                        'id_tenant' => $tenant->id_tenant ?? $tenant->id,
                        'id_user' => $tenant->id_user,
                        'id_desa' => $tenant->id_desa,
                        'name' => $tenant->name,
                        'code' => $tenant->code,
                        'subdomain' => $tenant->subdomain,
                        'full_domain' => $tenant->subdomain . '.desadigital.id',
                        'custom_domain' => $tenant->custom_domain,
                        'status' => $tenant->status,
                        'district' => $tenant->district,
                        'regency' => $tenant->regency,
                        'province' => $tenant->province,
                        'address' => $tenant->address,
                        'kades_name' => $tenant->kades_name,
                        'contact_person' => $tenant->contact_person,
                        'contact_email' => $tenant->contact_email,
                        'contact_phone' => $tenant->contact_phone,
                        'created_at' => $tenant->created_at?->toIso8601String(),
                    ],
                    'desa' => [
                        'id' => $desa->id,
                        'id_desa' => $desa->id_desa ?? $desa->id,
                        'nama_desa' => $desa->nama_desa,
                        'kode_desa' => $desa->kode_desa,
                        'kecamatan' => $desa->kecamatan,
                        'kabupaten' => $desa->kabupaten,
                        'provinsi' => $desa->provinsi,
                        'alamat_kantor' => $desa->alamat_kantor,
                        'nama_kades' => $desa->nama_kades,
                        'telepon_desa' => $desa->telepon_desa,
                        'email_desa' => $desa->email_desa,
                    ],
                    'user' => [
                        'id' => $user->id,
                        'id_user' => $user->id_user ?? $user->id,
                        'name' => $user->name,
                        'nama_depan' => $user->nama_depan,
                        'nama_belakang' => $user->nama_belakang,
                        'email' => $user->email,
                        'kontak' => $user->nomer,
                        'role' => $user->role,
                        'status' => $user->status,
                    ],
                    'subscription' => $subscription ? [
                        'id' => $subscription->id,
                        'id_subscribe' => $subscription->id_subscribe ?? $subscription->id,
                        'id_tenant' => $subscription->id_tenant,
                        'id_plan' => $subscription->id_plan,
                        'plan_name' => $subscription->plan?->name,
                        'plan_code' => $subscription->plan?->code,
                        'durasi' => $subscription->durasi,
                        'duration_months' => $subscription->durasi,
                        'billing_cycle' => $subscription->billing_cycle,
                        'invoice_number' => $subscription->invoice_number,
                        'total_amount' => $subscription->total_amount,
                        'payment_status' => $subscription->payment_status,
                        'status' => $subscription->status,
                        'starts_at' => $subscription->starts_at?->toIso8601String(),
                        'ends_at' => $subscription->ends_at?->toIso8601String(),
                    ] : null,
                ],
            ], 201);
        });
    }
}
