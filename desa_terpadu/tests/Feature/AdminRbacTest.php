<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Jabatan;
use App\Models\PerangkatDesa;
use App\Models\PerangkatJabatanHistory;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminRbacTest extends TestCase
{
    use DatabaseTransactions;

    protected AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = AdminUser::where('email', 'admin@desa.com')->firstOrFail();
    }

    public function test_admin_can_view_all_rbac_pages(): void
    {
        $jabatan = Jabatan::firstOrFail();
        $sekdes = User::where('email', 'sekdes@desa.com')->firstOrFail();

        $this->actingAs($this->admin, 'admin')->get(route('admin.rbac.accounts.index'))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.rbac.accounts.show', $sekdes->id_user))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.rbac.jabatans.index'))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.rbac.jabatans.permissions', $jabatan->id))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.rbac.penempatan.index'))->assertOk();
    }

    public function test_admin_can_create_non_perangkat_account_and_toggle_status(): void
    {
        $res = $this->actingAs($this->admin, 'admin')->post(route('admin.rbac.accounts.store'), [
            'name'                  => 'Akun Non Perangkat Uji',
            'email'                 => 'nonperangkat.test@desa.com',
            'role'                  => 'staf_desa',
            'id_perangkat'          => null,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'is_active'             => '1',
        ]);

        $res->assertRedirect();
        $user = User::where('email', 'nonperangkat.test@desa.com')->firstOrFail();
        $this->assertNull($user->id_perangkat);
        $this->assertTrue($user->is_active);

        $this->actingAs($this->admin, 'admin')->patch(route('admin.rbac.accounts.toggle', $user->id_user))->assertRedirect();
        $this->assertFalse($user->fresh()->is_active);
    }

    public function test_one_perangkat_cannot_have_two_accounts(): void
    {
        $takenId = User::whereNotNull('id_perangkat')->value('id_perangkat');

        $res = $this->actingAs($this->admin, 'admin')->post(route('admin.rbac.accounts.store'), [
            'name'                  => 'Akun Duplikat',
            'email'                 => 'duplikat.perangkat@desa.com',
            'role'                  => 'staf_desa',
            'id_perangkat'          => $takenId,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $res->assertSessionHasErrors('id_perangkat');
    }

    public function test_inactive_account_cannot_login_or_use_permissions(): void
    {
        $sekdes = User::where('email', 'sekdes@desa.com')->firstOrFail();
        $sekdes->update(['is_active' => false]);

        $this->assertFalse($sekdes->fresh()->hasJabatanPermission('keuangan.view'));

        $this->actingAs($sekdes->fresh(), 'web')
            ->get(route('sekdes.ppkd.index'))
            ->assertForbidden();
    }

    public function test_position_change_creates_new_history_without_overwriting_old(): void
    {
        $perangkat = PerangkatDesa::whereNull('foto')->first() ?? PerangkatDesa::orderByDesc('id_perangkat')->firstOrFail();
        $oldCount = PerangkatJabatanHistory::where('id_perangkat', $perangkat->id_perangkat)->count();
        $newJabatan = Jabatan::where('id', '!=', $perangkat->id_jabatan)->firstOrFail();

        $this->actingAs($this->admin, 'admin')->post(route('admin.rbac.penempatan.assign'), [
            'id_perangkat'    => $perangkat->id_perangkat,
            'jabatan_id'      => $newJabatan->id,
            'jenis_penugasan' => 'plt',
            'mulai_tanggal'   => date('Y-m-d'),
            'sk_nomor'        => 'SK-TEST-001',
        ])->assertRedirect();

        $newCount = PerangkatJabatanHistory::where('id_perangkat', $perangkat->id_perangkat)->count();
        $this->assertSame($oldCount + 1, $newCount);
        $this->assertSame($newJabatan->id, $perangkat->fresh()->id_jabatan);
        $this->assertDatabaseHas('perangkat_jabatan_histories', [
            'id_perangkat'    => $perangkat->id_perangkat,
            'jabatan_id'      => $newJabatan->id,
            'jenis_penugasan' => 'plt',
            'sk_nomor'        => 'SK-TEST-001',
            'is_current'      => true,
        ]);
    }

    public function test_jabatan_default_permissions_and_overrides_work(): void
    {
        $staf = User::where('email', 'stafdesa@desa.com')->firstOrFail();
        $sekdes = User::where('email', 'sekdes@desa.com')->firstOrFail();
        $permView = Permission::where('kode', 'keuangan.view')->firstOrFail();

        // Staf tanpa izin default harus 403
        $this->actingAs($staf, 'web')->get(route('sekdes.ppkd.index'))->assertForbidden();

        // Berikan override + ke staf -> harus 200
        $this->actingAs($this->admin, 'admin')->post(route('admin.rbac.accounts.override.save', $staf->id_user), [
            'permission_id' => $permView->id,
            'granted'       => '1',
            'catatan'       => 'Penugasan uji sementara',
        ])->assertRedirect();
        $this->assertTrue($staf->fresh()->hasJabatanPermission('keuangan.view'));
        $this->actingAs($staf->fresh(), 'web')->get(route('sekdes.ppkd.index'))->assertOk();

        // Cabut override dari sekdes -> harus 403
        $this->actingAs($this->admin, 'admin')->post(route('admin.rbac.accounts.override.save', $sekdes->id_user), [
            'permission_id' => $permView->id,
            'granted'       => '0',
            'catatan'       => 'Dicabut sementara',
        ])->assertRedirect();
        $this->assertFalse($sekdes->fresh()->hasJabatanPermission('keuangan.view'));
        $this->actingAs($sekdes->fresh(), 'web')->get(route('sekdes.ppkd.index'))->assertForbidden();
    }

    public function test_jabatan_permissions_update_persists_to_database(): void
    {
        $jabatan = Jabatan::where('kode_jabatan', 'staf_desa')->firstOrFail();
        $permPenduduk = Permission::where('kode', 'penduduk.view')->firstOrFail();

        $this->actingAs($this->admin, 'admin')->put(route('admin.rbac.jabatans.permissions.update', $jabatan->id), [
            'permission_ids' => [$permPenduduk->id],
        ])->assertRedirect();

        $this->assertEquals([$permPenduduk->id], $jabatan->fresh()->permissions->pluck('id')->all());
    }

    public function test_admin_cannot_approve_spp_via_kades_route(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->patch(route('kades.keuangan.spp.decision', 1), ['decision' => 'disetujui'])
            ->assertForbidden();
    }
}
