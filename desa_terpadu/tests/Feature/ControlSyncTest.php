<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\ControlTenant;
use App\Models\ControlUser;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\TandaTangan;
use App\Models\User;
use App\Services\ControlSyncService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ControlSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function setupControlSqliteConnection(): void
    {
        Config::set('database.connections.control', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);
        DB::purge('control');

        $schema = Schema::connection('control');
        $schema->create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('tenant_admin');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $schema->create('tenants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_tenant')->nullable();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->unsignedBigInteger('id_desa')->nullable();
            $table->string('subdomain')->nullable();
            $table->string('custom_domain')->nullable();
            $table->string('code')->nullable();
            $table->string('name');
            $table->string('kades_name')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        $schema->create('plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_plan')->nullable();
            $table->string('code')->nullable();
            $table->string('name');
            $table->string('tier_tag')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $schema->create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_subscribe')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('id_tenant')->nullable();
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->unsignedBigInteger('id_plan')->nullable();
            $table->string('status')->default('active');
            $table->string('invoice_number')->nullable();
            $table->integer('total_amount')->default(0);
            $table->string('payment_status')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });

        $schema->create('system_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->string('action');
            $table->text('description');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->text('payload')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function test_sync_gracefully_returns_unknown_when_control_is_unavailable(): void
    {
        Config::set('database.connections.control', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);
        DB::purge('control');

        $service = app(ControlSyncService::class);
        $result = $service->syncFromControl();

        $this->assertFalse($result['linked']);
        $this->assertSame('unknown', $result['status']);
        $this->assertSame('Unknown', $result['nama_desa']);
        $this->assertSame('Unknown', $result['nama_kepala_desa']);
        $this->assertSame('Unknown', $result['operator_email']);

        $summary = $service->statusSummary();
        $this->assertFalse($summary['linked']);
        $this->assertSame('Unknown', $summary['label']);
    }

    public function test_syncs_operator_kades_and_nama_desa_from_control_and_allows_updates(): void
    {
        $this->setupControlSqliteConnection();

        $controlUser = ControlUser::create([
            'name'     => 'Operator Suka Maju',
            'email'    => 'operator@sukamaju.desa.id',
            'password' => Hash::make('rahasia123'),
            'role'     => 'tenant_admin',
        ]);

        $controlTenant = ControlTenant::create([
            'id_user'    => $controlUser->id,
            'name'       => 'Desa Suka Maju',
            'kades_name' => 'H. Ahmad Subandi',
            'subdomain'  => 'sukamaju',
            'code'       => 'SMJ-01',
            'status'     => 'active',
        ]);
        $controlUser->update(['tenant_id' => $controlTenant->id]);

        $planId = DB::connection('control')->table('plans')->insertGetId([
            'code'      => 'MANDIRI',
            'name'      => 'Desa Mandiri',
            'is_active' => true,
        ]);
        DB::connection('control')->table('subscriptions')->insert([
            'tenant_id'      => $controlTenant->id,
            'plan_id'        => $planId,
            'status'         => 'active',
            'invoice_number' => 'INV-2026-0001',
            'total_amount'   => 1500000,
            'payment_status' => 'paid',
        ]);

        // 1. Pull sync dari sid_control -> desa_terpadu
        $result = app(ControlSyncService::class)->syncFromControl($controlTenant->id);

        $this->assertTrue($result['linked']);
        $this->assertSame('synced', $result['status']);
        $this->assertSame('Desa Suka Maju', $result['nama_desa']);
        $this->assertSame('H. Ahmad Subandi', $result['nama_kepala_desa']);
        $this->assertSame('operator@sukamaju.desa.id', $result['operator_email']);
        $this->assertSame('Desa Mandiri', $result['plan_name']);
        $this->assertSame('active', $result['subscription_status']);
        $this->assertSame('INV-2026-0001', $result['invoice_number']);

        $portal = PortalSetting::getSettings();
        $this->assertSame($controlTenant->id, (int) $portal->tenant_id);
        $this->assertSame('Desa Suka Maju', $portal->nama_desa);

        $kadesPerangkat = PerangkatDesa::where('kelompok', PerangkatDesa::KELOMPOK_PIMPINAN)->first();
        $this->assertSame('H. Ahmad Subandi', $kadesPerangkat?->nama_pegawai);
        $this->assertSame('H. Ahmad Subandi', TandaTangan::getSettings()->nama);
        $this->assertSame('H. Ahmad Subandi', User::where('role', 'kepala_desa')->value('name'));

        $syncedAdmin = AdminUser::where('email', 'operator@sukamaju.desa.id')->first();
        $this->assertNotNull($syncedAdmin);
        $this->assertSame($controlTenant->id, (int) $syncedAdmin->tenant_id);
        $this->assertSame('Operator Suka Maju', $syncedAdmin->name);
        $this->assertTrue(Hash::check('rahasia123', $syncedAdmin->password));

        // 2. Tetap dapat diupdate dari desa_terpadu dan tersinkron kembali ke sid_control
        $this->actingAs($syncedAdmin, 'admin')
            ->patch(route('admin.portal_setting.update'), [
                'nama_desa'     => 'Desa Suka Maju Jaya',
                'hero_judul'    => 'Portal Desa Suka Maju Jaya',
                'layanan_judul' => 'Layanan Surat',
                'footer_nama'   => 'Pemerintah Desa Suka Maju Jaya',
            ])
            ->assertRedirect(route('admin.portal_setting.edit'));

        $this->actingAs($syncedAdmin, 'admin')
            ->patch(route('admin.tanda_tangan.update'), [
                'nama' => 'Drs. Budi Hartono',
                'nipd' => '19750101',
            ])
            ->assertRedirect(route('admin.tanda_tangan.edit'));

        $freshTenant = ControlTenant::find($controlTenant->id);
        $this->assertSame('Desa Suka Maju Jaya', $freshTenant?->name);
        $this->assertSame('Drs. Budi Hartono', $freshTenant?->kades_name);

        // 3. Aktivitas dari desa_terpadu tercatat ke sid_control.system_activities untuk dipantau admin_controllers
        $activities = DB::connection('control')->table('system_activities')
            ->where('tenant_id', $controlTenant->id)
            ->pluck('action')
            ->all();
        $this->assertContains('DESA_UPDATE_PORTAL', $activities);
        $this->assertContains('DESA_UPDATE_TTD', $activities);

        // 4. Kontrol status tenant dari admin_controllers: suspended memblokir akses desa_terpadu, active memulihkan
        $freshTenant->update(['status' => 'suspended']);
        $this->get('/')->assertStatus(503)->assertSee('SUSPENDED');

        $freshTenant->update(['status' => 'active']);
        $this->get('/')->assertStatus(200);
    }
}
