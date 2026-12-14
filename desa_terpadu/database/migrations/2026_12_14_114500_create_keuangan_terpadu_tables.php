<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Pagu & alokasi anggaran APBDes
        if (!Schema::hasTable('apbdes_anggarans')) {
            Schema::create('apbdes_anggarans', function (Blueprint $table) {
                $table->id();
                $table->unsignedSmallInteger('tahun')->index();
                $table->string('kode_rekening', 40);
                $table->string('bidang', 100);
                $table->string('sumber_dana', 60); // DD, ADD, PADes, BUMDes, Bantuan, Lainnya
                $table->string('nama_kegiatan', 255);
                $table->decimal('pagu_anggaran', 15, 2)->default(0);
                $table->decimal('realisasi_anggaran', 15, 2)->default(0);
                $table->string('status', 30)->default('aktif'); // aktif, selesai, revisi
                $table->unsignedBigInteger('created_by_user_id')->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();

                $table->unique(['tahun', 'kode_rekening'], 'apbdes_tahun_kode_unique');
                $table->foreign('created_by_user_id')->references('id_user')->on('users')->nullOnDelete();
            });
        }

        // 2. Pengajuan pembayaran (SPP)
        if (!Schema::hasTable('keuangan_spps')) {
            Schema::create('keuangan_spps', function (Blueprint $table) {
                $table->id();
                $table->string('kode_spp', 50)->unique();
                $table->foreignId('apbdes_anggaran_id')->constrained('apbdes_anggarans')->cascadeOnDelete();
                $table->string('judul_kegiatan', 255);
                $table->string('pengaju_label', 150)->nullable();
                $table->unsignedBigInteger('pengaju_user_id')->nullable();
                $table->decimal('nominal', 15, 2);
                $table->string('uraian_dokumen', 500)->nullable();
                $table->text('keterangan')->nullable();
                // draft -> menunggu_sekdes -> menunggu_kades -> disetujui -> dicairkan | revisi | ditolak
                $table->string('status', 30)->default('draft')->index();
                $table->text('catatan_sekdes')->nullable();
                $table->unsignedBigInteger('verified_by_sekdes_id')->nullable();
                $table->timestamp('verified_at_sekdes')->nullable();
                $table->text('catatan_kades')->nullable();
                $table->unsignedBigInteger('approved_by_kades_id')->nullable();
                $table->timestamp('approved_at_kades')->nullable();
                $table->timestamp('dicairkan_at')->nullable();
                $table->timestamps();

                $table->foreign('pengaju_user_id')->references('id_user')->on('users')->nullOnDelete();
                $table->foreign('verified_by_sekdes_id')->references('id_user')->on('users')->nullOnDelete();
                $table->foreign('approved_by_kades_id')->references('id_user')->on('users')->nullOnDelete();
            });
        }

        // 3. Laporan pertanggungjawaban (LPJ)
        if (!Schema::hasTable('keuangan_lpjs')) {
            Schema::create('keuangan_lpjs', function (Blueprint $table) {
                $table->id();
                $table->string('kode_lpj', 50)->unique();
                $table->foreignId('keuangan_spp_id')->constrained('keuangan_spps')->cascadeOnDelete();
                $table->decimal('nominal_pagu', 15, 2)->default(0);
                $table->decimal('nominal_realisasi', 15, 2)->default(0);
                $table->decimal('selisih', 15, 2)->default(0);
                $table->text('ringkasan')->nullable();
                // menunggu_cek -> sesuai | revisi
                $table->string('status', 30)->default('menunggu_cek')->index();
                $table->text('catatan_sekdes')->nullable();
                $table->unsignedBigInteger('submitted_by_user_id')->nullable();
                $table->unsignedBigInteger('verified_by_user_id')->nullable();
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();

                $table->foreign('submitted_by_user_id')->references('id_user')->on('users')->nullOnDelete();
                $table->foreign('verified_by_user_id')->references('id_user')->on('users')->nullOnDelete();
            });
        }

        // 4. Inventarisasi aset desa
        if (!Schema::hasTable('aset_desas')) {
            Schema::create('aset_desas', function (Blueprint $table) {
                $table->id();
                $table->string('kode_aset', 50)->unique();
                $table->string('nama_aset', 255);
                $table->string('kategori', 80)->default('Lainnya'); // Tanah Kas, Gedung, BUMDes, Kendaraan, Peralatan
                $table->string('luas_atau_jumlah', 100)->nullable();
                $table->string('status', 60)->default('Baik'); // Baik, Disewa Aktif, Beroperasi, Siaga, Perlu Perbaikan
                $table->string('nilai_keterangan', 120)->nullable();
                $table->decimal('nilai_estimasi', 15, 2)->nullable();
                $table->text('keterangan')->nullable();
                $table->unsignedBigInteger('updated_by_user_id')->nullable();
                $table->timestamps();

                $table->foreign('updated_by_user_id')->references('id_user')->on('users')->nullOnDelete();
            });
        }

        // 5. Catatan transaksi keuangan (pencairan / penerimaan / penyesuaian)
        if (!Schema::hasTable('keuangan_transactions')) {
            Schema::create('keuangan_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_transaksi', 60)->unique();
                $table->foreignId('apbdes_anggaran_id')->nullable()->constrained('apbdes_anggarans')->nullOnDelete();
                $table->foreignId('keuangan_spp_id')->nullable()->constrained('keuangan_spps')->nullOnDelete();
                $table->string('tipe', 30)->default('pengeluaran'); // pengeluaran, penerimaan, koreksi
                $table->string('metode', 40)->default('transfer'); // transfer, tunai
                $table->string('referensi_bukti', 120)->nullable();
                $table->decimal('nominal', 15, 2);
                $table->date('tanggal_transaksi')->index();
                $table->text('keterangan')->nullable();
                $table->unsignedBigInteger('recorded_by_user_id')->nullable();
                $table->timestamps();

                $table->foreign('recorded_by_user_id')->references('id_user')->on('users')->nullOnDelete();
            });
        }

        // 6. Histori verifikasi & persetujuan (polymorphic: SPP / LPJ)
        if (!Schema::hasTable('keuangan_approvals')) {
            Schema::create('keuangan_approvals', function (Blueprint $table) {
                $table->id();
                $table->string('approvable_type', 120);
                $table->unsignedBigInteger('approvable_id');
                $table->string('tahap', 40); // pengajuan, verifikasi_sekdes, approval_kades, pencairan, verifikasi_lpj
                $table->string('keputusan', 40); // diajukan, terverifikasi, disetujui, dicairkan, revisi, ditolak, sesuai
                $table->text('catatan')->nullable();
                $table->unsignedBigInteger('actor_user_id')->nullable();
                $table->string('actor_name', 150)->nullable();
                $table->string('actor_role', 60)->nullable();
                $table->timestamp('acted_at')->useCurrent();
                $table->timestamps();

                $table->index(['approvable_type', 'approvable_id'], 'keuangan_approvals_poly_idx');
                $table->foreign('actor_user_id')->references('id_user')->on('users')->nullOnDelete();
            });
        }

        // 7. Dokumen pendukung multi-lampiran (polymorphic: SPP / LPJ / Transaksi / Aset)
        if (!Schema::hasTable('keuangan_attachments')) {
            Schema::create('keuangan_attachments', function (Blueprint $table) {
                $table->id();
                $table->string('attachable_type', 120);
                $table->unsignedBigInteger('attachable_id');
                $table->string('kategori', 60)->default('dokumen'); // rab, kwitansi, foto, bukti_transfer, berita_acara, lainnya
                $table->string('nama_file', 255);
                $table->string('file_path', 500);
                $table->string('mime_type', 120)->nullable();
                $table->unsignedBigInteger('file_size')->default(0);
                $table->unsignedBigInteger('uploaded_by_user_id')->nullable();
                $table->timestamps();

                $table->index(['attachable_type', 'attachable_id'], 'keuangan_attachments_poly_idx');
                $table->foreign('uploaded_by_user_id')->references('id_user')->on('users')->nullOnDelete();
            });
        }

        // 8. Audit log perubahan data keuangan
        if (!Schema::hasTable('keuangan_audit_logs')) {
            Schema::create('keuangan_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->string('entity_type', 80);
                $table->unsignedBigInteger('entity_id')->nullable();
                $table->string('action', 60); // created, updated, verified, approved, rejected, revised, disbursed
                $table->text('description')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->unsignedBigInteger('actor_user_id')->nullable();
                $table->string('actor_name', 150)->nullable();
                $table->string('actor_role', 60)->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();

                $table->index(['entity_type', 'entity_id'], 'keuangan_audit_entity_idx');
                $table->foreign('actor_user_id')->references('id_user')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan_audit_logs');
        Schema::dropIfExists('keuangan_attachments');
        Schema::dropIfExists('keuangan_approvals');
        Schema::dropIfExists('keuangan_transactions');
        Schema::dropIfExists('aset_desas');
        Schema::dropIfExists('keuangan_lpjs');
        Schema::dropIfExists('keuangan_spps');
        Schema::dropIfExists('apbdes_anggarans');
    }
};
