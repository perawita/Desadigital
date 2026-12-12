<?php

namespace Database\Seeders;

use App\Models\Control\Desa;
use App\Models\Control\Plan;
use App\Models\Control\Subscription;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\Control\TenantRegistration;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MockDemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Akun RBAC Admin Control Plane (superadmin, admin, asisten)
        User::updateOrCreate(
            ['email' => 'admin@desadigital.id'],
            [
                'name'      => 'Root Super Admin',
                'role'      => 'superadmin',
                'status'    => 'active',
                'password'  => $password,
                'online'    => true,
                'last_active_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'operasional@desadigital.id'],
            [
                'name'      => 'Rina Wijaya (Admin Operasional)',
                'role'      => 'admin',
                'status'    => 'active',
                'password'  => $password,
                'online'    => false,
                'last_active_at' => now()->subMinutes(18),
            ]
        );

        User::updateOrCreate(
            ['email' => 'asisten@desadigital.id'],
            [
                'name'      => 'Dimas Pratama (Asisten Support)',
                'role'      => 'asisten',
                'status'    => 'active',
                'password'  => $password,
                'online'    => false,
                'last_active_at' => now()->subHours(2),
            ]
        );

        $plans = Plan::orderBy('id')->get();
        $planDefault = $plans->first();
        $planPro = $plans->skip(1)->first() ?? $planDefault;
        $planEnterprise = $plans->last() ?? $planDefault;

        // 2. Tenant Desa Lintas Provinsi (untuk Sebaran Demografi Wilayah & Monitoring)
        $mockTenants = [
            [
                'code'           => 'desa-panggungharjo',
                'name'           => 'Desa Panggungharjo',
                'subdomain'      => 'panggungharjo',
                'kades_name'     => 'Wahyudi Anggoro',
                'contact_person' => 'Siti Aminah',
                'contact_email'  => 'operator@panggungharjo.desa.id',
                'contact_phone'  => '081227700101',
                'district'       => 'Sewon',
                'regency'        => 'Kab. Bantul',
                'province'       => 'DI Yogyakarta',
                'address'        => 'Jl. Bantul KM 4,5 Sewon, Bantul',
                'status'         => 'active',
                'plan'           => $planEnterprise,
                'sub_status'     => 'active',
                'starts_at'      => now()->subMonths(4),
                'ends_at'        => now()->addDays(240),
                'invoice'        => 'INV-PGH-2026-01',
            ],
            [
                'code'           => 'desa-ponggok',
                'name'           => 'Desa Ponggok',
                'subdomain'      => 'ponggok',
                'kades_name'     => 'Junaedi Mulyono',
                'contact_person' => 'Arif Hidayat',
                'contact_email'  => 'operator@ponggok.desa.id',
                'contact_phone'  => '081392200202',
                'district'       => 'Polanharjo',
                'regency'        => 'Kab. Klaten',
                'province'       => 'Jawa Tengah',
                'address'        => 'Jl. Delanggu-Polanharjo No. 12',
                'status'         => 'trial',
                'plan'           => $planPro,
                'sub_status'     => 'trial',
                'starts_at'      => now()->subDays(15),
                'ends_at'        => now()->addDays(15), // expiring soon <= 30 hari
                'invoice'        => 'INV-PGK-2026-02',
            ],
            [
                'code'           => 'desa-pujonkidul',
                'name'           => 'Desa Pujon Kidul',
                'subdomain'      => 'pujonkidul',
                'kades_name'     => 'Udi Hartoko',
                'contact_person' => 'Budi Prasetyo',
                'contact_email'  => 'admin@pujonkidul.desa.id',
                'contact_phone'  => '082143300303',
                'district'       => 'Pujon',
                'regency'        => 'Kab. Malang',
                'province'       => 'Jawa Timur',
                'address'        => 'Jl. Brigjen Abd. Manan Wijaya No. 88',
                'status'         => 'suspended',
                'plan'           => $planDefault,
                'sub_status'     => 'expired',
                'starts_at'      => now()->subMonths(13),
                'ends_at'        => now()->subDays(20),
                'invoice'        => 'INV-PJK-2025-03',
            ],
            [
                'code'           => 'desa-ubudtengah',
                'name'           => 'Desa Ubud Tengah',
                'subdomain'      => 'ubudtengah',
                'kades_name'     => 'I Made Wirawan',
                'contact_person' => 'Ni Luh Sari',
                'contact_email'  => 'operator@ubudtengah.desa.id',
                'contact_phone'  => '081805500404',
                'district'       => 'Ubud',
                'regency'        => 'Kab. Gianyar',
                'province'       => 'Bali',
                'address'        => 'Jl. Raya Ubud No. 45, Gianyar',
                'status'         => 'active',
                'plan'           => $planPro,
                'sub_status'     => 'active',
                'starts_at'      => now()->subMonths(2),
                'ends_at'        => now()->addDays(18), // expiring soon <= 30 hari
                'invoice'        => 'INV-UBD-2026-04',
            ],
        ];

        $seededTenants = [];

        foreach ($mockTenants as $item) {
            $desa = Desa::updateOrCreate(
                ['email_desa' => $item['contact_email']],
                [
                    'nama_desa'    => $item['name'],
                    'nama_kades'    => $item['kades_name'],
                    'alamat_kantor' => $item['address'],
                    'kecamatan'     => $item['district'],
                    'kabupaten'    => $item['regency'],
                    'provinsi'     => $item['province'],
                    'telepon_desa' => $item['contact_phone'],
                ]
            );

            $tenant = Tenant::updateOrCreate(
                ['code' => $item['code']],
                [
                    'id_desa'        => $desa->id_desa,
                    'name'           => $item['name'],
                    'subdomain'      => $item['subdomain'],
                    'kades_name'     => $item['kades_name'],
                    'contact_person' => $item['contact_person'],
                    'contact_email'  => $item['contact_email'],
                    'contact_phone'  => $item['contact_phone'],
                    'district'       => $item['district'],
                    'regency'        => $item['regency'],
                    'province'       => $item['province'],
                    'address'        => $item['address'],
                    'status'         => $item['status'],
                ]
            );

            $tenantUser = User::updateOrCreate(
                ['email' => $item['contact_email']],
                [
                    'tenant_id'      => $tenant->id,
                    'name'           => $item['contact_person'],
                    'role'           => 'tenant',
                    'status'         => $item['status'] === 'suspended' ? 'suspended' : 'active',
                    'password'       => $password,
                    'online'         => $item['status'] === 'active',
                    'last_active_at' => $item['status'] === 'active' ? now()->subMinutes(2) : now()->subDays(3),
                ]
            );

            if (!$tenant->id_user) {
                $tenant->update(['id_user' => $tenantUser->id]);
            }

            if ($item['plan']) {
                Subscription::updateOrCreate(
                    ['invoice_number' => $item['invoice']],
                    [
                        'tenant_id'       => $tenant->id,
                        'plan_id'         => $item['plan']->id,
                        'billing_cycle'   => 'annually',
                        'duration_months' => 12,
                        'starts_at'       => $item['starts_at'],
                        'ends_at'         => $item['ends_at'],
                        'status'          => $item['sub_status'],
                    ]
                );
            }

            $seededTenants[] = ['tenant' => $tenant, 'user' => $tenantUser];
        }

        // 3. Mock Permohonan Pendaftaran (untuk verifikasi admin & Cek Status di portal_public)
        $registrations = [
            [
                'requested_subdomain' => 'cangguindah',
                'village_name'        => 'Desa Canggu Indah',
                'district'            => 'Kuta Utara',
                'regency'             => 'Kab. Badung',
                'province'            => 'Bali',
                'address'             => 'Jl. Pantai Batu Bolong No. 7',
                'kades_name'          => 'I Ketut Darma',
                'applicant_name'      => 'Putu Aditya',
                'applicant_email'     => 'daftar@cangguindah.desa.id',
                'applicant_phone'     => '081999111222',
                'status'              => 'pending',
                'rejection_reason'    => null,
            ],
            [
                'requested_subdomain' => 'sumberrejo',
                'village_name'        => 'Desa Sumberrejo',
                'district'            => 'Batu',
                'regency'             => 'Kota Batu',
                'province'            => 'Jawa Timur',
                'address'             => 'Jl. Indragiri No. 21',
                'kades_name'          => 'H. Sulaiman',
                'applicant_name'      => 'Dewi Lestari',
                'applicant_email'     => 'daftar@sumberrejo.desa.id',
                'applicant_phone'     => '082111222333',
                'status'              => 'rejected',
                'rejection_reason'    => 'Dokumen SK Kepala Desa belum terlampir jelas, silakan ajukan ulang.',
            ],
        ];

        foreach ($registrations as $r) {
            TenantRegistration::updateOrCreate(
                ['requested_subdomain' => $r['requested_subdomain']],
                array_merge($r, [
                    'applicant_position' => 'Operator SID',
                    'plan_id'            => $planPro?->id,
                    'duration_months'    => 12,
                ])
            );
        }

        // 4. Mock Log Aktivitas 7 Hari Terakhir (untuk grafik tren & filter keamanan)
        if (!SystemActivity::where('description', 'like', '[DEMO]%')->exists()) {
            $firstTenant = $seededTenants[0]['tenant'] ?? Tenant::first();
            $firstUser = $seededTenants[0]['user'] ?? User::first();
            $secondTenant = $seededTenants[2]['tenant'] ?? $firstTenant;

            $demoLogs = [
                [6, 'USER_LOGIN', '[DEMO] Operator Panggungharjo login melalui SSO portal', $firstUser?->id, $firstTenant?->id, '103.112.14.21'],
                [5, 'DESA_LOGIN_SUCCESS', '[DEMO] Staf Desa login langsung di aplikasi Desa Terpadu', $firstUser?->id, $firstTenant?->id, '103.112.14.22'],
                [4, 'CREATE_TENANT', '[DEMO] Aktivasi tenant Desa Ubud Tengah selesai', null, $seededTenants[3]['tenant']->id ?? null, '192.168.65.1'],
                [3, 'LOGIN_FAILED', '[DEMO] Percobaan login gagal berulang pada admin@pujonkidul.desa.id', null, $secondTenant?->id, '182.253.88.19'],
                [2, 'DESA_LOGIN_LOCKED', '[DEMO] Akun warga dikunci sementara setelah 5x salah PIN', null, $firstTenant?->id, '114.79.42.10'],
                [1, 'LOGIN_NEW_IP', '[DEMO] Deteksi login dari IP baru (36.84.19.77) untuk operator@panggungharjo.desa.id', $firstUser?->id, $firstTenant?->id, '36.84.19.77'],
                [0, 'DESA_SSO_LOGIN', '[DEMO] Admin desa masuk ke workspace Desa Terpadu via SSO', $firstUser?->id, $firstTenant?->id, '36.84.19.77'],
                [0, 'DESA_LOGIN_FAILED', '[DEMO] Percobaan PIN warga gagal (sisa 2 percobaan)', null, $firstTenant?->id, '114.79.42.11'],
            ];

            foreach ($demoLogs as [$daysAgo, $action, $desc, $uid, $tid, $ip]) {
                DB::connection('control')->table('system_activities')->insert([
                    'user_id'     => $uid,
                    'tenant_id'   => $tid,
                    'action'      => $action,
                    'description' => $desc,
                    'ip_address'  => $ip,
                    'user_agent'  => 'Mozilla/5.0 (Macintosh; Intel Mac OS X) DemoSeeder',
                    'payload'     => json_encode(['source' => 'mock_demo_seeder'], JSON_UNESCAPED_UNICODE),
                    'created_at'  => now()->subDays($daysAgo)->subMinutes(rand(5, 120)),
                ]);
            }
        }

        // 5. Mock Sesi Web Aktif (untuk kartu Online & Sesi Aktif di Dashboard & Monitor)
        if (Schema::connection('control')->hasTable('tenant_sessions') && !empty($seededTenants)) {
            foreach ([$seededTenants[0], $seededTenants[3]] as $idx => $pair) {
                $t = $pair['tenant'];
                $u = $pair['user'];
                DB::connection('control')->table('tenant_sessions')->updateOrInsert(
                    [
                        'session_id' => 'demo-session-' . $t->code,
                        'guard_name' => 'admin',
                    ],
                    [
                        'tenant_id'       => $t->id,
                        'control_user_id' => $u->id,
                        'local_user_id'   => $idx + 1,
                        'user_name'       => $u->name,
                        'user_email'      => $u->email,
                        'user_role'       => 'admin',
                        'ip_address'      => $idx === 0 ? '36.84.19.77' : '114.122.45.8',
                        'user_agent'      => 'Mozilla/5.0 (Macintosh; Intel Mac OS X) Safari/17',
                        'last_active_at'  => now()->subMinutes($idx + 1),
                        'revoked_at'      => null,
                        'created_at'      => now()->subMinutes(25),
                        'updated_at'      => now(),
                    ]
                );
            }
        }

        // Pastikan DatabaseSeeder tidak gagal jika sudah ada data
        $this->command?->info('MockDemoSeeder (admin_controllers) selesai dijalankan.');
    }
}
