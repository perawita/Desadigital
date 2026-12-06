<?php

namespace Database\Seeders;

use App\Models\Control\ApiContract;
use App\Models\Control\ApiContractVersion;
use App\Models\Control\ApiEndpoint;
use App\Models\Control\ApiEndpointPermission;
use App\Models\Control\Feature;
use App\Models\Control\FeatureLimit;
use App\Models\Control\Module;
use App\Models\Control\ModuleCategory;
use App\Models\Control\ModuleVersion;
use App\Models\Control\Plan;
use App\Models\Control\PlanPrice;
use App\Models\Control\Subscription;
use App\Models\Control\Tenant;
use App\Models\Control\TenantFeature;
use App\Models\Control\TenantFeatureEntitlement;
use App\Models\Control\TenantModule;
use Illuminate\Database\Seeder;

class PlatformArchitectureSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Module Categories
        $govCategory = ModuleCategory::firstOrCreate(
            ['code' => 'governance'],
            ['name' => 'Tata Kelola & Kependudukan', 'description' => 'Modul administrasi pemerintahan desa dan kependudukan', 'icon' => 'users', 'sort_order' => 1]
        );

        $servicesCategory = ModuleCategory::firstOrCreate(
            ['code' => 'public_services'],
            ['name' => 'Layanan Publik', 'description' => 'Modul layanan persuratan dan perizinan warga', 'icon' => 'mail', 'sort_order' => 2]
        );

        $assetsCategory = ModuleCategory::firstOrCreate(
            ['code' => 'asset_management'],
            ['name' => 'Manajemen Aset', 'description' => 'Modul inventaris dan aset desa', 'icon' => 'box', 'sort_order' => 3]
        );

        // 2. Modules
        $residentMod = Module::firstOrCreate(
            ['code' => 'resident_management'],
            [
                'category_id' => $govCategory->id,
                'name' => 'Manajemen Penduduk',
                'description' => 'Modul master kependudukan desa, biodata, dan mutasi',
                'icon' => 'user-group',
                'status' => 'published',
                'is_core' => true,
            ]
        );

        $familyMod = Module::firstOrCreate(
            ['code' => 'family_management'],
            [
                'category_id' => $govCategory->id,
                'name' => 'Manajemen Keluarga',
                'description' => 'Modul kartu keluarga dan silsilah keluarga warga',
                'icon' => 'home',
                'status' => 'published',
                'is_core' => false,
            ]
        );

        $letterMod = Module::firstOrCreate(
            ['code' => 'letter_management'],
            [
                'category_id' => $servicesCategory->id,
                'name' => 'Surat Menyurat',
                'description' => 'Modul pembuatan surat keterangan, pengantar, dan disposisi',
                'icon' => 'document-text',
                'status' => 'development',
                'is_core' => false,
            ]
        );

        $assetMod = Module::firstOrCreate(
            ['code' => 'asset_management'],
            [
                'category_id' => $assetsCategory->id,
                'name' => 'Manajemen Aset',
                'description' => 'Modul inventaris barang milik desa',
                'icon' => 'archive-box',
                'status' => 'draft',
                'is_core' => false,
            ]
        );

        // Module Versions
        $resVersion = ModuleVersion::firstOrCreate(
            ['module_id' => $residentMod->id, 'version' => '1.0.0'],
            ['changelog' => 'Rilis perdana modul data kependudukan', 'status' => 'stable']
        );

        // 3. Features
        $featuresData = [
            ['code' => 'resident_view', 'name' => 'Melihat penduduk', 'type' => 'boolean'],
            ['code' => 'resident_create', 'name' => 'Menambah penduduk', 'type' => 'boolean'],
            ['code' => 'resident_update', 'name' => 'Mengubah penduduk', 'type' => 'boolean'],
            ['code' => 'resident_delete', 'name' => 'Menghapus penduduk', 'type' => 'boolean'],
            ['code' => 'resident_export', 'name' => 'Export penduduk', 'type' => 'boolean'],
            ['code' => 'max_residents', 'name' => 'Maksimal penduduk', 'type' => 'quota', 'default_value' => '1000'],
        ];

        $createdFeatures = [];
        foreach ($featuresData as $data) {
            $f = Feature::firstOrCreate(
                ['code' => $data['code']],
                ['name' => $data['name'], 'type' => $data['type'], 'default_value' => $data['default_value'] ?? null]
            );
            $createdFeatures[$data['code']] = $f;

            // Link to resident module
            $residentMod->features()->syncWithoutDetaching([$f->id => ['is_default' => true]]);
        }

        // Feature Limit
        FeatureLimit::firstOrCreate(
            ['feature_id' => $createdFeatures['max_residents']->id],
            ['limit_type' => 'total', 'default_limit' => 1000, 'description' => 'Batas maksimal penduduk terdaftar']
        );

        // 4. API Contract & Endpoints
        $contract = ApiContract::firstOrCreate(
            ['code' => 'resident_api'],
            [
                'module_id' => $residentMod->id,
                'name' => 'API Kependudukan',
                'description' => 'Kontrak API integrasi modul manajemen penduduk desa',
                'base_path' => '/api/v1/residents',
                'status' => 'published',
            ]
        );

        $contractVersion = ApiContractVersion::firstOrCreate(
            ['api_contract_id' => $contract->id, 'version' => 'v1'],
            ['status' => 'active', 'changelog' => 'Versi 1 REST API Kependudukan']
        );

        $endpoints = [
            ['method' => 'GET', 'endpoint' => '/api/v1/residents', 'name' => 'Daftar Penduduk', 'perm' => 'resident_view'],
            ['method' => 'POST', 'endpoint' => '/api/v1/residents', 'name' => 'Tambah Penduduk', 'perm' => 'resident_create'],
            ['method' => 'GET', 'endpoint' => '/api/v1/residents/{id}', 'name' => 'Detail Penduduk', 'perm' => 'resident_view'],
            ['method' => 'PUT', 'endpoint' => '/api/v1/residents/{id}', 'name' => 'Ubah Penduduk', 'perm' => 'resident_update'],
            ['method' => 'DELETE', 'endpoint' => '/api/v1/residents/{id}', 'name' => 'Hapus Penduduk', 'perm' => 'resident_delete'],
        ];

        foreach ($endpoints as $ep) {
            $createdEp = ApiEndpoint::firstOrCreate(
                ['api_contract_version_id' => $contractVersion->id, 'method' => $ep['method'], 'endpoint' => $ep['endpoint']],
                ['name' => $ep['name']]
            );

            ApiEndpointPermission::firstOrCreate(
                ['api_endpoint_id' => $createdEp->id, 'permission_code' => $ep['perm']],
                ['description' => "Izin {$ep['perm']} untuk {$ep['name']}", 'is_required' => true]
            );
        }

        // 5. Plans & Pricing
        $basicPlan = Plan::firstOrCreate(
            ['code' => 'basic'],
            ['name' => 'Paket Basic', 'description' => 'Paket pemula untuk desa berpenduduk kecil', 'is_active' => true, 'sort_order' => 1]
        );
        PlanPrice::firstOrCreate(['plan_id' => $basicPlan->id, 'billing_cycle' => 'monthly'], ['price' => 250000, 'currency' => 'IDR']);

        $proPlan = Plan::firstOrCreate(
            ['code' => 'pro'],
            ['name' => 'Paket Pro', 'description' => 'Paket lengkap dengan fitur ekspor dan kuota lebih tinggi', 'is_active' => true, 'is_popular' => true, 'sort_order' => 2]
        );
        PlanPrice::firstOrCreate(['plan_id' => $proPlan->id, 'billing_cycle' => 'monthly'], ['price' => 500000, 'currency' => 'IDR']);

        // Attach modules & features to Pro Plan
        $proPlan->modules()->syncWithoutDetaching([$residentMod->id => ['is_included' => true], $familyMod->id => ['is_included' => true]]);
        foreach ($createdFeatures as $code => $f) {
            $limitValue = ($code === 'max_residents') ? 5000 : null;
            $proPlan->features()->syncWithoutDetaching([$f->id => ['is_enabled' => true, 'limit_value' => $limitValue]]);
        }

        // 6. Demo Tenant: Desa Sukamaju
        $tenant = Tenant::firstOrCreate(
            ['code' => 'desa-sukamaju'],
            [
                'name' => 'Desa Sukamaju',
                'subdomain' => 'sukamaju',
                'status' => 'active',
                'contact_person' => 'Kepala Desa Sukamaju',
                'contact_email' => 'admin@sukamaju.desa.id',
                'contact_phone' => '08123456789',
                'address' => 'Jl. Balai Desa No. 1, Sukamaju',
            ]
        );

        // Subscription
        Subscription::firstOrCreate(
            ['tenant_id' => $tenant->id, 'plan_id' => $proPlan->id],
            ['status' => 'active', 'starts_at' => now(), 'ends_at' => now()->addYear()]
        );

        // Tenant Modules
        TenantModule::firstOrCreate(
            ['tenant_id' => $tenant->id, 'module_id' => $residentMod->id],
            ['status' => 'active', 'activated_at' => now()]
        );
        TenantModule::firstOrCreate(
            ['tenant_id' => $tenant->id, 'module_id' => $letterMod->id],
            ['status' => 'active', 'activated_at' => now()]
        );

        // Tenant Features & Entitlements
        foreach ($createdFeatures as $code => $f) {
            TenantFeature::firstOrCreate(
                ['tenant_id' => $tenant->id, 'feature_id' => $f->id],
                ['is_enabled' => true]
            );

            if ($f->type === 'quota') {
                TenantFeatureEntitlement::firstOrCreate(
                    ['tenant_id' => $tenant->id, 'feature_id' => $f->id],
                    ['limit_type' => 'quota', 'quota_limit' => 5000, 'quota_used' => 0, 'reset_period' => 'never']
                );
            } else {
                TenantFeatureEntitlement::firstOrCreate(
                    ['tenant_id' => $tenant->id, 'feature_id' => $f->id],
                    ['limit_type' => 'boolean']
                );
            }
        }
    }
}
