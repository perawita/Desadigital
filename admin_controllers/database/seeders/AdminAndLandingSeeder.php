<?php

namespace Database\Seeders;

use App\Models\Control\Feature;
use App\Models\Control\FeatureLimit;
use App\Models\Control\Module;
use App\Models\Control\ModuleCategory;
use App\Models\Control\Plan;
use App\Models\Control\PlanPrice;
use App\Models\Control\PlatformSetting;
use App\Models\Control\Subscription;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\Control\TenantFeature;
use App\Models\Control\TenantFeatureEntitlement;
use App\Models\Control\TenantModule;
use App\Models\Control\TenantRegistration;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminAndLandingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin User
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@desadigital.id'],
            [
                'name' => 'Root Super Admin',
                'nama_depan' => 'Root',
                'nama_belakang' => 'Super Admin',
                'nomer' => '081299887766',
                'role' => 'superadmin',
                'status' => 'active',
                'online' => true,
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->update([
            'id_user' => $superAdmin->id,
            'role' => 'superadmin',
            'status' => 'active',
            'online' => true,
            'nomer' => '081299887766',
        ]);

        // 1b. Regular Admin Platform User
        $adminPlatform = User::firstOrCreate(
            ['email' => 'operator.pusat@desadigital.id'],
            [
                'name' => 'Admin Wilayah Sentral',
                'nama_depan' => 'Admin',
                'nama_belakang' => 'Wilayah Sentral',
                'nomer' => '081233445566',
                'role' => 'admin',
                'status' => 'active',
                'online' => false,
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $adminPlatform->update([
            'id_user' => $adminPlatform->id,
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 2. Platform Settings
        $settings = [
            'platform_name' => 'SaaS SID Cloud (Sistem Informasi Desa)',
            'platform_version' => '2.4.0-enterprise',
            'maintenance_mode' => 'false',
            'api_rate_limit_per_minute' => '120',
            'webhook_endpoint' => 'https://api.kemendagri.go.id/webhook/sid',
            'backup_frequency' => 'daily',
            'contact_support_email' => 'support@desadigital.id',
            'contact_support_wa' => '0812-9988-7766',
        ];
        foreach ($settings as $key => $val) {
            $type = is_numeric($val) ? 'integer' : ($val === 'true' || $val === 'false' ? 'boolean' : 'string');
            PlatformSetting::set($key, $val, $type, 'general');
        }

        // 3. System Activities
        $activities = [
            ['user_id' => $superAdmin->id, 'action' => 'login', 'description' => 'Super Admin login ke portal kendali', 'ip_address' => '192.168.1.78'],
            ['user_id' => $superAdmin->id, 'action' => 'plan_created', 'description' => 'Memperbarui skema harga Paket Desa Mandiri', 'ip_address' => '192.168.1.78'],
            ['user_id' => $superAdmin->id, 'action' => 'tenant_approved', 'description' => 'Menyetujui pendaftaran Desa Sukamaju', 'ip_address' => '192.168.1.78'],
            ['user_id' => $superAdmin->id, 'action' => 'module_published', 'description' => 'Mempublikasikan modul Manajemen Penduduk v1.2', 'ip_address' => '192.168.1.78'],
        ];
        foreach ($activities as $act) {
            SystemActivity::log($act['action'], $act['description'], $act['user_id']);
        }

        // 4. Plans & Prices (Multi-tier: Starter, Standard, Pro, Enterprise with 12, 6, 3 month durations)
        $plansData = [
            [
                'code' => 'starter',
                'name' => 'Desa Rintisan',
                'tier_tag' => 'Gratis / Uji Coba',
                'description' => 'Cocok untuk desa kecil atau uji coba digitalisasi kependudukan awal.',
                'sort_order' => 1,
                'is_active' => true,
                'is_popular' => false,
                'modules' => ['resident_management'],
                'prices' => [
                    ['cycle' => 'yearly', 'price' => 0, 'duration' => 12, 'orig' => 0, 'disc_pct' => 0],
                    ['cycle' => 'monthly', 'price' => 0, 'duration' => 6, 'orig' => 0, 'disc_pct' => 0],
                    ['cycle' => 'monthly', 'price' => 0, 'duration' => 3, 'orig' => 0, 'disc_pct' => 0],
                ],
            ],
            [
                'code' => 'standard',
                'name' => 'Desa Berkembang',
                'tier_tag' => 'Paling Ekonomis',
                'description' => 'Layanan lengkap untuk desa berkembang dengan kebutuhan administrasi persuratan harian.',
                'sort_order' => 2,
                'is_active' => true,
                'is_popular' => false,
                'modules' => ['resident_management', 'family_management', 'letter_management'],
                'prices' => [
                    ['cycle' => 'yearly', 'price' => 2990000, 'duration' => 12, 'orig' => 4200000, 'disc_pct' => 29],
                    ['cycle' => 'monthly', 'price' => 1600000, 'duration' => 6, 'orig' => 2100000, 'disc_pct' => 24],
                    ['cycle' => 'monthly', 'price' => 850000, 'duration' => 3, 'orig' => 1050000, 'disc_pct' => 19],
                ],
            ],
            [
                'code' => 'pro',
                'name' => 'Desa Mandiri',
                'tier_tag' => 'Paling Populer',
                'description' => 'Paket terlengkap dengan kuota tanpa batas, QR-Code tanda tangan digital, dan web warga.',
                'sort_order' => 3,
                'is_active' => true,
                'is_popular' => true,
                'modules' => ['resident_management', 'family_management', 'letter_management', 'asset_management'],
                'prices' => [
                    ['cycle' => 'yearly', 'price' => 5990000, 'duration' => 12, 'orig' => 9000000, 'disc_pct' => 33],
                    ['cycle' => 'monthly', 'price' => 3300000, 'duration' => 6, 'orig' => 4500000, 'disc_pct' => 27],
                    ['cycle' => 'monthly', 'price' => 1750000, 'duration' => 3, 'orig' => 2250000, 'disc_pct' => 22],
                ],
            ],
            [
                'code' => 'enterprise',
                'name' => 'Kawasan Pemda / APBD',
                'tier_tag' => 'Multi-Desa',
                'description' => 'Solusi cluster tingkat Kecamatan atau Kabupaten dengan server terisolasi dan integrasi API Satu Data.',
                'sort_order' => 4,
                'is_active' => true,
                'is_popular' => false,
                'is_custom_price' => true,
                'custom_cta_text' => 'Hubungi Tim Penjualan',
                'modules' => ['resident_management', 'family_management', 'letter_management', 'asset_management'],
                'prices' => [
                    ['cycle' => 'yearly', 'price' => 25000000, 'duration' => 12, 'orig' => 30000000, 'disc_pct' => 17],
                    ['cycle' => 'monthly', 'price' => 13500000, 'duration' => 6, 'orig' => 16000000, 'disc_pct' => 16],
                    ['cycle' => 'monthly', 'price' => 7500000, 'duration' => 3, 'orig' => 8500000, 'disc_pct' => 12],
                ],
            ],
        ];

        foreach ($plansData as $pData) {
            $plan = Plan::updateOrCreate(
                ['code' => $pData['code']],
                [
                    'name' => $pData['name'],
                    'tier_tag' => $pData['tier_tag'],
                    'description' => $pData['description'],
                    'sort_order' => $pData['sort_order'],
                    'order' => $pData['sort_order'],
                    'is_active' => $pData['is_active'],
                    'is_popular' => $pData['is_popular'],
                    'is_custom_price' => $pData['is_custom_price'] ?? false,
                    'custom_cta_text' => $pData['custom_cta_text'] ?? null,
                ]
            );

            foreach ($pData['prices'] as $priceItem) {
                PlanPrice::updateOrCreate(
                    ['plan_id' => $plan->id, 'duration_months' => $priceItem['duration']],
                    [
                        'billing_cycle' => $priceItem['cycle'],
                        'price' => $priceItem['price'],
                        'discount_price' => $priceItem['price'],
                        'original_price' => $priceItem['orig'],
                        'discount_percent' => $priceItem['disc_pct'],
                        'currency' => 'IDR',
                        'is_active' => true,
                    ]
                );
            }

            if (!empty($pData['modules'])) {
                $modIds = [];
                foreach ($pData['modules'] as $mCode) {
                    $mModel = Module::where('code', $mCode)->first();
                    if ($mModel) {
                        $modIds[$mModel->id] = ['is_included' => true, 'module_code' => $mCode];
                    }
                }
                $plan->modules()->sync($modIds);
            }
        }
        \Illuminate\Support\Facades\Cache::forget('public_plans');

        // 5. More Villages (Tenants)
        $villages = [
            [
                'code' => 'desa-sukamaju',
                'name' => 'Desa Sukamaju',
                'subdomain' => 'sukamaju',
                'status' => 'active',
                'contact_person' => 'Drs. H. Mulyadi (Kepala Desa)',
                'contact_email' => 'kades@sukamaju.desa.id',
                'contact_phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 12, Sukamaju, Kec. Cisarua',
                'plan_code' => 'pro',
            ],
            [
                'code' => 'desa-mekarjaya',
                'name' => 'Desa Mekarjaya',
                'subdomain' => 'mekarjaya',
                'status' => 'active',
                'contact_person' => 'Budi Santoso, S.Pd',
                'contact_email' => 'admin@mekarjaya.desa.id',
                'contact_phone' => '082198765432',
                'address' => 'Jl. Raya Mekarjaya No. 45, Kec. Ciomas',
                'plan_code' => 'standard',
            ],
            [
                'code' => 'desa-ciburial',
                'name' => 'Desa Ciburial',
                'subdomain' => 'ciburial',
                'status' => 'active',
                'contact_person' => 'Hj. Siti Rohmah',
                'contact_email' => 'pelayanan@ciburial.desa.id',
                'contact_phone' => '085711223344',
                'address' => 'Komplek Kantor Desa Ciburial, Kec. Cimenyan',
                'plan_code' => 'pro',
            ],
            [
                'code' => 'desa-cibadak',
                'name' => 'Desa Cibadak',
                'subdomain' => 'cibadak',
                'status' => 'inactive',
                'contact_person' => 'Agus Hermawan',
                'contact_email' => 'kontak@cibadak.desa.id',
                'contact_phone' => '087812344321',
                'address' => 'Jl. Cibadak No. 9, Kec. Sukabumi',
                'plan_code' => 'starter',
            ],
        ];

        foreach ($villages as $idx => $v) {
            $plan = Plan::where('code', $v['plan_code'])->first();

            // 1. Create or update Desa
            $desa = \App\Models\Control\Desa::updateOrCreate(
                ['kode_desa' => $v['code']],
                [
                    'nama_desa' => $v['name'],
                    'kecamatan' => 'Kecamatan Contoh',
                    'kabupaten' => 'Kabupaten Contoh',
                    'provinsi' => 'Jawa Barat',
                    'alamat_kantor' => $v['address'],
                    'nama_kades' => $v['contact_person'],
                    'telepon_desa' => $v['contact_phone'],
                    'email_desa' => $v['contact_email'],
                ]
            );

            // 2. Create or update Member User (Role: tenant)
            $memberUser = User::firstOrCreate(
                ['email' => $v['contact_email']],
                [
                    'name' => $v['contact_person'],
                    'nama_depan' => explode(' ', $v['contact_person'])[0] ?? 'Kades',
                    'nama_belakang' => explode(' ', $v['contact_person'])[1] ?? '',
                    'nomer' => $v['contact_phone'],
                    'role' => 'tenant',
                    'status' => 'active',
                    'online' => ($idx % 2 === 0),
                    'password' => Hash::make('password123'),
                ]
            );

            // 3. Create or update Tenant (Member)
            $tenant = Tenant::updateOrCreate(
                ['code' => $v['code']],
                [
                    'id_user' => $memberUser->id_user ?? $memberUser->id,
                    'id_desa' => $desa->id_desa ?? $desa->id,
                    'name' => $v['name'],
                    'subdomain' => $v['subdomain'],
                    'custom_domain' => $v['subdomain'] . '.desa.id',
                    'status' => $v['status'],
                    'contact_person' => $v['contact_person'],
                    'contact_email' => $v['contact_email'],
                    'contact_phone' => $v['contact_phone'],
                    'address' => $v['address'],
                ]
            );

            // Update user's tenant_id
            $memberUser->update(['tenant_id' => $tenant->id]);

            // 4. Create or update Subscription (Sumber Kebenaran / SSOT)
            if ($plan) {
                Subscription::updateOrCreate(
                    ['tenant_id' => $tenant->id],
                    [
                        'id_tenant' => $tenant->id,
                        'plan_id' => $plan->id,
                        'id_plan' => $plan->id,
                        'durasi' => 12,
                        'billing_cycle' => 'annually',
                        'status' => $v['status'] === 'active' ? 'active' : 'expired',
                        'starts_at' => now()->subMonths(3),
                        'started_at' => now()->subMonths(3),
                        'ends_at' => now()->addMonths(9),
                        'expired_at' => now()->addMonths(9),
                        'invoice_number' => 'INV-' . strtoupper($v['subdomain']) . '-2026',
                        'total_amount' => 2990000,
                        'payment_status' => 'paid',
                        'payment_method' => 'bank_transfer',
                    ]
                );
            }
        }

        // 6. Tenant Registration Requests (Permohonan Pendaftaran Baru)
        $proPlan = Plan::where('code', 'pro')->first();
        $standardPlan = Plan::where('code', 'standard')->first();
        $starterPlan = Plan::where('code', 'starter')->first();

        $registrations = [
            [
                'village_name' => 'Desa Bojongsoang',
                'village_code' => '32.04.11.2001',
                'district' => 'Bojongsoang',
                'regency' => 'Bandung',
                'province' => 'Jawa Barat',
                'applicant_name' => 'Aep Saepudin',
                'applicant_position' => 'Sekretaris Desa',
                'applicant_email' => 'sekdes@bojongsoang.desa.id',
                'applicant_phone' => '081399881122',
                'plan_id' => $proPlan?->id,
                'sk_kades_number' => 'SK/KADES/BJS/2026/04',
                'status' => 'pending',
                'rejection_reason' => null,
            ],
            [
                'village_name' => 'Desa Margahayu Selatan',
                'village_code' => '32.04.10.2004',
                'district' => 'Margahayu',
                'regency' => 'Bandung',
                'province' => 'Jawa Barat',
                'applicant_name' => 'Deden Kurnia, S.Sos',
                'applicant_position' => 'Kepala Desa',
                'applicant_email' => 'kades@margahayuselatan.desa.id',
                'applicant_phone' => '082212345678',
                'plan_id' => $standardPlan?->id,
                'sk_kades_number' => '141/02-SK/MRG/2026',
                'status' => 'pending',
                'rejection_reason' => null,
            ],
            [
                'village_name' => 'Desa Sumber Makmur',
                'village_code' => '16.02.14.2008',
                'district' => 'Mesuji Raya',
                'regency' => 'Ogan Komering Ilir',
                'province' => 'Sumatera Selatan',
                'applicant_name' => 'Slamet Riyadi',
                'applicant_position' => 'Kepala Desa',
                'applicant_email' => 'admin@sumbermakmur.desa.id',
                'applicant_phone' => '085277889900',
                'plan_id' => $starterPlan?->id,
                'sk_kades_number' => '140/01/SK-SM/2026',
                'status' => 'rejected',
                'rejection_reason' => 'Dokumen SK buram dan tidak terbaca stempel dinasnya. Harap ajukan ulang.',
            ],
        ];

        foreach ($registrations as $reg) {
            TenantRegistration::updateOrCreate(
                ['village_name' => $reg['village_name']],
                $reg
            );
        }
    }
}
