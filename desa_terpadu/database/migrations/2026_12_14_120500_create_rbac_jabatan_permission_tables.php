<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Jabatan Resmi Perangkat Desa
        if (!Schema::hasTable('jabatans')) {
            Schema::create('jabatans', function (Blueprint $table) {
                $table->id();
                $table->string('kode_jabatan', 60)->unique();
                $table->string('nama_jabatan', 120);
                $table->string('kelompok', 40)->default('staf'); // pimpinan, sekretariat, staf
                $table->text('deskripsi')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 2. Master Permission Granular
        if (!Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 100)->unique();
                $table->string('modul', 60)->index();
                $table->string('nama', 150);
                $table->text('deskripsi')->nullable();
                $table->timestamps();
            });
        }

        // 3. Pemetaan Default Permission per Jabatan
        if (!Schema::hasTable('jabatan_permissions')) {
            Schema::create('jabatan_permissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('jabatan_id')->constrained('jabatans')->cascadeOnDelete();
                $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['jabatan_id', 'permission_id'], 'jabatan_perm_unique');
            });
        }

        // 4. Override Permission per Akun (untuk penugasan khusus / fleksibel)
        if (!Schema::hasTable('user_permission_overrides')) {
            Schema::create('user_permission_overrides', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
                $table->boolean('granted')->default(true); // true = izinkan, false = cabut
                $table->string('catatan', 255)->nullable();
                $table->unsignedBigInteger('assigned_by_user_id')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'permission_id'], 'user_perm_override_unique');
                $table->foreign('user_id')->references('id_user')->on('users')->cascadeOnDelete();
                $table->foreign('assigned_by_user_id')->references('id_user')->on('users')->nullOnDelete();
            });
        }

        // 5. Histori Penempatan & Pergantian Jabatan (tidak menimpa histori lama)
        if (!Schema::hasTable('perangkat_jabatan_histories')) {
            Schema::create('perangkat_jabatan_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_perangkat');
                $table->foreignId('jabatan_id')->constrained('jabatans')->restrictOnDelete();
                $table->string('jenis_penugasan', 30)->default('definitif'); // definitif, plt, plh
                $table->date('mulai_tanggal')->nullable();
                $table->date('selesai_tanggal')->nullable();
                $table->string('sk_nomor', 100)->nullable();
                $table->boolean('is_current')->default(true)->index();
                $table->text('catatan')->nullable();
                $table->timestamps();

                $table->foreign('id_perangkat')->references('id_perangkat')->on('perangkat_desas')->cascadeOnDelete();
            });
        }

        // 6. Tambah relasi jabatan ke perangkat_desas
        Schema::table('perangkat_desas', function (Blueprint $table) {
            if (!Schema::hasColumn('perangkat_desas', 'id_jabatan')) {
                $table->foreignId('id_jabatan')->nullable()->after('kelompok')->constrained('jabatans')->nullOnDelete();
            }
        });

        // 7. Tambah is_active, unique constraint & FK id_perangkat ke users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });

        // Tambah unique index & FK untuk users.id_perangkat (cek agar idempotent)
        $hasFk = \Illuminate\Support\Facades\DB::selectOne("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'users'
              AND COLUMN_NAME = 'id_perangkat'
              AND REFERENCED_TABLE_NAME = 'perangkat_desas'
        ");
        if (!$hasFk) {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('id_perangkat', 'users_id_perangkat_unique');
                $table->foreign('id_perangkat', 'users_id_perangkat_fk')
                    ->references('id_perangkat')
                    ->on('perangkat_desas')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_id_perangkat_fk');
            $table->dropUnique('users_id_perangkat_unique');
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });

        Schema::table('perangkat_desas', function (Blueprint $table) {
            if (Schema::hasColumn('perangkat_desas', 'id_jabatan')) {
                $table->dropConstrainedForeignId('id_jabatan');
            }
        });

        Schema::dropIfExists('perangkat_jabatan_histories');
        Schema::dropIfExists('user_permission_overrides');
        Schema::dropIfExists('jabatan_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('jabatans');
    }
};
