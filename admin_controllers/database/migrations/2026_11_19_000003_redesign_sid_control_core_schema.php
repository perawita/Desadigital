<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        // 1. Create table 'desa' (Data Desa)
        if (!Schema::connection($this->connection)->hasTable('desa')) {
            Schema::connection($this->connection)->create('desa', function (Blueprint $table) {
                $table->id('id_desa');
                $table->string('nama_desa');
                $table->string('kode_desa')->nullable()->unique();
                $table->string('kecamatan')->nullable();
                $table->string('kabupaten')->nullable();
                $table->string('provinsi')->nullable();
                $table->string('kode_pos')->nullable();
                $table->text('alamat_kantor')->nullable();
                $table->string('nama_kades')->nullable();
                $table->string('nik_kades')->nullable();
                $table->string('telepon_desa')->nullable();
                $table->string('email_desa')->nullable();
                $table->string('website_resmi')->nullable();
                $table->string('luas_wilayah')->nullable();
                $table->unsignedInteger('jumlah_penduduk')->default(0);
                $table->text('deskripsi')->nullable();
                $table->timestamps();
            });
        }

        // 2. Enhance 'users' (Pengguna)
        Schema::connection($this->connection)->table('users', function (Blueprint $table) {
            if (!Schema::connection($this->connection)->hasColumn('users', 'id_user')) {
                $table->unsignedBigInteger('id_user')->nullable()->index()->after('id');
            }
            if (!Schema::connection($this->connection)->hasColumn('users', 'nama_depan')) {
                $table->string('nama_depan')->nullable()->after('name');
            }
            if (!Schema::connection($this->connection)->hasColumn('users', 'nama_belakang')) {
                $table->string('nama_belakang')->nullable()->after('nama_depan');
            }
            if (!Schema::connection($this->connection)->hasColumn('users', 'nomer')) {
                $table->string('nomer')->nullable()->after('email');
            }
            if (!Schema::connection($this->connection)->hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('password');
            }
            if (!Schema::connection($this->connection)->hasColumn('users', 'status')) {
                $table->string('status')->default('active')->after('role');
            }
            if (!Schema::connection($this->connection)->hasColumn('users', 'online')) {
                $table->boolean('online')->default(false)->after('status');
            }
            if (!Schema::connection($this->connection)->hasColumn('users', 'last_active_at')) {
                $table->timestamp('last_active_at')->nullable()->after('online');
            }
        });

        // 3. Enhance 'plans' (Paket)
        Schema::connection($this->connection)->table('plans', function (Blueprint $table) {
            if (!Schema::connection($this->connection)->hasColumn('plans', 'id_plan')) {
                $table->unsignedBigInteger('id_plan')->nullable()->index()->after('id');
            }
        });

        // 4. Enhance 'tenants' (Member)
        Schema::connection($this->connection)->table('tenants', function (Blueprint $table) {
            if (!Schema::connection($this->connection)->hasColumn('tenants', 'id_tenant')) {
                $table->unsignedBigInteger('id_tenant')->nullable()->index()->after('id');
            }
            if (!Schema::connection($this->connection)->hasColumn('tenants', 'id_user')) {
                $table->unsignedBigInteger('id_user')->nullable()->index()->after('id_tenant');
            }
            if (!Schema::connection($this->connection)->hasColumn('tenants', 'id_desa')) {
                $table->unsignedBigInteger('id_desa')->nullable()->index()->after('id_user');
            }
        });

        // 5. Enhance 'subscriptions' (Subscribe - Sumber Kebenaran)
        Schema::connection($this->connection)->table('subscriptions', function (Blueprint $table) {
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'id_subscribe')) {
                $table->unsignedBigInteger('id_subscribe')->nullable()->index()->after('id');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'id_tenant')) {
                $table->unsignedBigInteger('id_tenant')->nullable()->index()->after('id_subscribe');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'id_plan')) {
                $table->unsignedBigInteger('id_plan')->nullable()->index()->after('id_tenant');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'durasi')) {
                $table->unsignedInteger('durasi')->default(12)->after('id_plan');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'billing_cycle')) {
                $table->string('billing_cycle')->default('annually')->after('durasi');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'invoice_number')) {
                $table->string('invoice_number')->nullable()->after('status');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'total_amount')) {
                $table->unsignedBigInteger('total_amount')->default(0)->after('invoice_number');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'payment_status')) {
                $table->string('payment_status')->default('paid')->after('total_amount');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('payment_status');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_method');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'started_at')) {
                $table->timestamp('started_at')->nullable()->after('paid_at');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'expired_at')) {
                $table->timestamp('expired_at')->nullable()->after('started_at');
            }
            if (!Schema::connection($this->connection)->hasColumn('subscriptions', 'notes')) {
                $table->text('notes')->nullable()->after('expired_at');
            }
        });

        // 6. Data synchronization for existing records
        $this->syncExistingRecords();
    }

    protected function syncExistingRecords(): void
    {
        // Sync Users id_user & names
        $users = DB::connection($this->connection)->table('users')->get();
        foreach ($users as $u) {
            $parts = explode(' ', trim($u->name ?? ''), 2);
            $first = $parts[0] ?: 'User';
            $last = $parts[1] ?? '';

            $newRole = in_array($u->role, ['superadmin', 'admin']) ? 'admin' : 'tenant';

            DB::connection($this->connection)->table('users')->where('id', $u->id)->update([
                'id_user' => $u->id,
                'nama_depan' => $u->nama_depan ?: $first,
                'nama_belakang' => $u->nama_belakang ?: $last,
                'role' => $newRole,
                'status' => $u->status ?: 'active',
                'online' => false,
            ]);
        }

        // Sync Plans id_plan
        $plans = DB::connection($this->connection)->table('plans')->get();
        foreach ($plans as $p) {
            DB::connection($this->connection)->table('plans')->where('id', $p->id)->update([
                'id_plan' => $p->id,
            ]);
        }

        // Sync Tenants & create Desa
        $tenants = DB::connection($this->connection)->table('tenants')->get();
        foreach ($tenants as $t) {
            $existingDesaId = DB::connection($this->connection)->table('desa')
                ->where('kode_desa', $t->code ?? ('desa-' . $t->id))
                ->value('id_desa');

            if (!$existingDesaId) {
                $existingDesaId = DB::connection($this->connection)->table('desa')->insertGetId([
                    'nama_desa' => $t->name ?? 'Desa',
                    'kode_desa' => $t->code ?? ('desa-' . $t->id),
                    'kecamatan' => $t->district ?? null,
                    'kabupaten' => $t->regency ?? null,
                    'provinsi' => $t->province ?? null,
                    'alamat_kantor' => $t->address ?? null,
                    'nama_kades' => $t->kades_name ?? $t->contact_person ?? null,
                    'telepon_desa' => $t->contact_phone ?? null,
                    'email_desa' => $t->contact_email ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Assign user (member)
            $userId = DB::connection($this->connection)->table('users')
                ->where('tenant_id', $t->id)
                ->value('id_user')
                ?? DB::connection($this->connection)->table('users')
                ->where('role', 'tenant')
                ->value('id_user');

            DB::connection($this->connection)->table('tenants')->where('id', $t->id)->update([
                'id_tenant' => $t->id,
                'id_desa' => $existingDesaId,
                'id_user' => $userId,
            ]);
        }

        // Sync Subscriptions
        $subs = DB::connection($this->connection)->table('subscriptions')->get();
        foreach ($subs as $s) {
            DB::connection($this->connection)->table('subscriptions')->where('id', $s->id)->update([
                'id_subscribe' => $s->id,
                'id_tenant' => $s->tenant_id,
                'id_plan' => $s->plan_id,
                'durasi' => 12,
                'started_at' => $s->starts_at,
                'expired_at' => $s->ends_at,
                'invoice_number' => $s->invoice_number ?: ('INV-' . str_pad($s->id, 5, '0', STR_PAD_LEFT)),
                'payment_status' => 'paid',
                'payment_method' => 'bank_transfer',
            ]);
        }
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('desa');
    }
};
