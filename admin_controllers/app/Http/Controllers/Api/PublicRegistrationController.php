<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Control\SystemActivity;
use App\Models\Control\TenantRegistration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicRegistrationController extends Controller
{
    /**
     * Menerima pemesanan & pendaftaran tenant desa dari form website publik.
     */
    public function store(Request $request)
    {
        // Normalisasi input agar kompatibel dengan penamaan form frontend React/Vite
        $input = $request->all();

        $villageName = $input['village_name'] ?? $input['nama_desa'] ?? $input['instansi'] ?? null;
        $subdomain = $input['subdomain'] ?? $input['requested_subdomain'] ?? $input['usulan_subdomain'] ?? null;
        if ($subdomain) {
            $subdomain = strtolower(preg_replace('/[^a-z0-9]/', '', $subdomain));
        }

        $district = $input['district'] ?? $input['kecamatan'] ?? null;
        $regency = $input['regency'] ?? $input['kabupaten'] ?? $input['kabupaten_kota'] ?? null;
        $province = $input['province'] ?? $input['provinsi'] ?? null;
        $address = $input['address'] ?? $input['alamat'] ?? $input['alamat_kantor'] ?? null;

        $kadesName = $input['kades_name'] ?? $input['nama_kades'] ?? $input['nama_kepala_desa'] ?? null;
        $applicantName = $input['applicant_name'] ?? $input['operator_name'] ?? $input['nama_pemesan'] ?? null;
        $applicantEmail = $input['applicant_email'] ?? $input['official_email'] ?? $input['email_resmi'] ?? $input['email'] ?? null;
        $applicantPhone = $input['applicant_phone'] ?? $input['whatsapp_number'] ?? $input['nomor_whatsapp'] ?? $input['phone'] ?? null;

        $planId = $input['plan_id'] ?? null;
        $rawBudget = $input['budget_amount'] ?? $input['nilai_anggaran'] ?? $input['anggaran_sewa'] ?? null;
        $budgetAmount = $rawBudget !== null && $rawBudget !== ''
            ? (int) preg_replace('/[^0-9]/', '', (string) $rawBudget)
            : null;
        $durationMonths = (int) ($input['duration_months'] ?? 12);

        // Validasi field utama sesuai form "Informasi Pemesan & Data Tenant Desa"
        $request->merge([
            'village_name' => $villageName,
            'district' => $district,
            'regency' => $regency,
            'province' => $province,
            'applicant_name' => $applicantName,
            'applicant_email' => $applicantEmail,
            'applicant_phone' => $applicantPhone,
            'budget_amount' => $budgetAmount,
        ]);

        $validated = $request->validate([
            'village_name' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'regency' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'applicant_name' => 'required|string|max:255',
            'applicant_email' => 'required|email|max:255',
            'applicant_phone' => 'required|string|max:50',
            'plan_id' => 'nullable|exists:control.plans,id',
            'budget_amount' => 'nullable|integer|min:0',
            'sk_kades_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $skFilePath = null;
        if ($request->hasFile('sk_kades_file')) {
            $skFilePath = $request->file('sk_kades_file')->store('sk_registrations', 'public');
        }

        $registration = TenantRegistration::create([
            'village_name' => $validated['village_name'],
            'requested_subdomain' => $subdomain ?: Str::slug($validated['village_name']),
            'village_code' => $input['village_code'] ?? null,
            'district' => $validated['district'],
            'regency' => $validated['regency'],
            'province' => $validated['province'],
            'address' => $address,
            'kades_name' => $kadesName,
            'applicant_name' => $validated['applicant_name'],
            'applicant_position' => $input['applicant_position'] ?? 'Operator SID',
            'applicant_email' => $validated['applicant_email'],
            'applicant_phone' => $validated['applicant_phone'],
            'sk_kades_number' => $input['sk_kades_number'] ?? null,
            'sk_kades_file' => $skFilePath,
            'plan_id' => $planId,
            'budget_amount' => $validated['budget_amount'] ?? null,
            'duration_months' => $durationMonths,
            'status' => 'pending',
        ]);

        SystemActivity::log(
            'REGISTRATION_SUBMITTED',
            "Permohonan pendaftaran baru dari {$registration->village_name} ({$registration->regency}). Usulan domain: {$registration->requested_subdomain}.desaku.store",
            null,
            null,
            TenantRegistration::class,
            $registration->id,
            [
                'kades_name' => $registration->kades_name,
                'operator_name' => $registration->applicant_name,
                'email' => $registration->applicant_email,
                'whatsapp' => $registration->applicant_phone,
                'plan_id' => $registration->plan_id,
                'budget_amount' => $registration->budget_amount,
            ]
        );

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Permohonan pendaftaran desa Anda berhasil dikirim! Tim verifikator Super Admin kami akan memverifikasi instansi dan mengaktifkan tenant cloud dalam 1x24 jam kerja.',
                'data' => $registration->load('plan'),
            ], 201);
        }

        return redirect('/admin')->with('success', 'Permohonan pendaftaran desa Anda berhasil dikirim!');
    }

    public function checkStatus(Request $request)
    {
        $query = trim((string) $request->query('query', ''));
        if ($query === '') {
            return response()->json([
                'success' => false,
                'message' => 'Masukkan email pemohon atau subdomain usulan.',
            ], 422);
        }

        $cleanSub = Str::slug(preg_replace('/\.(desaku\.store|desadigital\.id)$/i', '', $query));
        $reg = TenantRegistration::with('plan:id,name')
            ->whereRaw('LOWER(applicant_email) = ?', [strtolower($query)])
            ->orWhere('requested_subdomain', $cleanSub)
            ->latest('id')
            ->first();

        if (!$reg) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan pendaftaran tidak ditemukan untuk email atau subdomain tersebut.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'village_name'        => $reg->village_name,
                'requested_subdomain' => $reg->requested_subdomain,
                'status'              => $reg->status,
                'rejection_reason'    => $reg->rejection_reason ?? null,
                'plan_name'           => $reg->plan?->name ?? '-',
                'created_at'          => $reg->created_at?->toIso8601String(),
            ],
        ]);
    }

    public function checkSubdomain(Request $request)
    {
        $raw = trim((string) $request->query('subdomain', ''));
        $slug = Str::slug(preg_replace('/\.desadigital\.id$/i', '', $raw));

        if (strlen($slug) < 3) {
            return response()->json([
                'success'   => true,
                'available' => false,
                'subdomain' => $slug,
                'message'   => 'Subdomain minimal 3 karakter huruf/angka.',
            ]);
        }

        $existsTenant = \App\Models\Control\Tenant::where('subdomain', $slug)->exists();
        $existsPending = TenantRegistration::where('requested_subdomain', $slug)
            ->where('status', 'pending')
            ->exists();

        $available = !$existsTenant && !$existsPending;

        return response()->json([
            'success'   => true,
            'available' => $available,
            'subdomain' => $slug,
            'message'   => $available ? "{$slug}.desaku.store tersedia." : "{$slug}.desaku.store sudah digunakan atau sedang diproses.",
        ]);
    }
}
