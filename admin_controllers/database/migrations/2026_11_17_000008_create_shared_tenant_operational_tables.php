<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'shared';

    public function up(): void
    {
        Schema::connection($this->connection)->dropIfExists('letters');
        Schema::connection($this->connection)->dropIfExists('residents');

        // 1. residents (Operational tenant table)
        Schema::connection($this->connection)->create('residents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index(); // Multi-tenant isolation key
            $table->string('nik', 20)->index();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('rt', 5)->nullable();
            $table->string('rw', 5)->nullable();
            $table->string('dusun')->nullable();
            $table->string('agama')->nullable();
            $table->string('status_kawin')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'nik']);
        });

        // 2. letters (Operational tenant table)
        Schema::connection($this->connection)->create('letters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index(); // Multi-tenant isolation key
            $table->foreignId('resident_id')->constrained('residents')->cascadeOnDelete();
            $table->string('nomor_surat')->nullable();
            $table->string('jenis_surat'); // e.g. Surat Keterangan Domisili, SKCK, dll.
            $table->string('perihal')->nullable();
            $table->json('isi')->nullable();
            $table->enum('status', ['draft', 'diajukan', 'diproses', 'disetujui', 'ditolak', 'dicetak'])->default('draft');
            $table->timestamp('tanggal_pengajuan')->nullable();
            $table->date('tanggal_surat')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('letters');
        Schema::connection($this->connection)->dropIfExists('residents');
    }
};
