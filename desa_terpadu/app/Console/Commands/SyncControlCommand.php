<?php

namespace App\Console\Commands;

use App\Services\ControlSyncService;
use Illuminate\Console\Command;

class SyncControlCommand extends Command
{
    protected $signature = 'desa:sync-control {--tenant= : ID Tenant di sid_control}';

    protected $description = 'Sinkronkan akun operator, nama kepala desa, dan nama desa dari database sid_control';

    public function handle(ControlSyncService $service): int
    {
        $tenantId = $this->option('tenant') ? (int) $this->option('tenant') : null;
        $result = $service->syncFromControl($tenantId);

        if (!$result['linked']) {
            $this->warn('Relasi sid_control: Unknown (database sid_control atau tenant belum tersedia).');

            return self::SUCCESS;
        }

        $this->info("Sinkronisasi berhasil untuk Tenant #{$result['tenant_id']}:");
        $this->line(" - Nama Desa        : {$result['nama_desa']}");
        $this->line(" - Nama Kepala Desa : {$result['nama_kepala_desa']}");
        $this->line(" - Akun Operator    : {$result['operator_email']} ({$result['operator_name']})");

        return self::SUCCESS;
    }
}
