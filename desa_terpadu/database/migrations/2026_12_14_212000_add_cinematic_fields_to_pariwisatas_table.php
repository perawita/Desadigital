<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pariwisatas')) {
            return;
        }

        Schema::table('pariwisatas', function (Blueprint $table) {
            if (!Schema::hasColumn('pariwisatas', 'deskripsi_singkat')) {
                $table->string('deskripsi_singkat', 400)->nullable()->after('harga_tiket');
            }
            if (!Schema::hasColumn('pariwisatas', 'sejarah')) {
                $table->text('sejarah')->nullable()->after('deskripsi');
            }
            if (!Schema::hasColumn('pariwisatas', 'daya_tarik')) {
                $table->text('daya_tarik')->nullable()->after('sejarah');
            }
            if (!Schema::hasColumn('pariwisatas', 'fasilitas')) {
                $table->text('fasilitas')->nullable()->after('daya_tarik');
            }
            if (!Schema::hasColumn('pariwisatas', 'video_url')) {
                $table->string('video_url', 500)->nullable()->after('galeri');
            }
            if (!Schema::hasColumn('pariwisatas', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('video_url');
            }
            if (!Schema::hasColumn('pariwisatas', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('pariwisatas')) {
            return;
        }

        $cols = ['deskripsi_singkat', 'sejarah', 'daya_tarik', 'fasilitas', 'video_url', 'latitude', 'longitude'];
        Schema::table('pariwisatas', function (Blueprint $table) use ($cols) {
            foreach ($cols as $col) {
                if (Schema::hasColumn('pariwisatas', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
