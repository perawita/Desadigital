<?php

namespace App\Services;

use App\Models\ApbdesAnggaran;
use App\Models\KeuanganApproval;
use App\Models\KeuanganAttachment;
use App\Models\KeuanganAuditLog;
use App\Models\KeuanganLpj;
use App\Models\KeuanganSpp;
use App\Models\KeuanganTransaction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class KeuanganService
{
    public function createSpp(array $data, ?object $actor = null, ?UploadedFile $attachment = null): KeuanganSpp
    {
        return DB::transaction(function () use ($data, $actor, $attachment) {
            $anggaran = ApbdesAnggaran::findOrFail($data['apbdes_anggaran_id']);
            $tahun = date('Y');
            $next = str_pad((string) (KeuanganSpp::where('kode_spp', 'like', "SPP-{$tahun}-%")->count() + 1), 3, '0', STR_PAD_LEFT);
            $kode = $data['kode_spp'] ?? "SPP-{$tahun}-{$next}";

            $spp = KeuanganSpp::create([
                'kode_spp'           => $kode,
                'apbdes_anggaran_id' => $anggaran->id,
                'judul_kegiatan'     => $data['judul_kegiatan'],
                'pengaju_label'      => $data['pengaju_label'] ?? ($actor->name ?? 'Perangkat Desa'),
                'pengaju_user_id'    => $this->actorUserId($actor),
                'nominal'            => $data['nominal'],
                'uraian_dokumen'     => $data['uraian_dokumen'] ?? null,
                'keterangan'         => $data['keterangan'] ?? null,
                'status'             => $data['status'] ?? KeuanganSpp::STATUS_MENUNGGU_SEKDES,
            ]);

            if ($attachment) {
                $this->storeAttachment($spp, $attachment, 'rab', $actor);
            }

            $this->recordApproval($spp, 'pengajuan', 'diajukan', $data['keterangan'] ?? 'Pengajuan SPP dibuat.', $actor);
            $this->recordAudit('keuangan_spp', $spp->id, 'created', "Membuat SPP {$spp->kode_spp} ({$spp->judul_kegiatan})", null, $spp->toArray(), $actor);

            return $spp;
        });
    }

    public function verifySppBySekdes(KeuanganSpp $spp, string $decision, ?string $catatan = null, ?object $actor = null): KeuanganSpp
    {
        if (!in_array($decision, ['terverifikasi', 'revisi'], true)) {
            throw new InvalidArgumentException('Keputusan verifikasi Sekdes tidak valid.');
        }

        if (!in_array($spp->status, [KeuanganSpp::STATUS_MENUNGGU_SEKDES, KeuanganSpp::STATUS_REVISI, KeuanganSpp::STATUS_DRAFT], true)) {
            throw new InvalidArgumentException('Status SPP saat ini tidak dapat diverifikasi oleh Sekdes.');
        }

        return DB::transaction(function () use ($spp, $decision, $catatan, $actor) {
            $old = $spp->only(['status', 'catatan_sekdes', 'verified_by_sekdes_id', 'verified_at_sekdes']);
            $newStatus = $decision === 'terverifikasi'
                ? KeuanganSpp::STATUS_MENUNGGU_KADES
                : KeuanganSpp::STATUS_REVISI;

            $spp->update([
                'status'                => $newStatus,
                'catatan_sekdes'        => $catatan,
                'verified_by_sekdes_id' => $this->actorUserId($actor),
                'verified_at_sekdes'    => now(),
            ]);

            $this->recordApproval($spp, 'verifikasi_sekdes', $decision, $catatan, $actor);
            $this->recordAudit(
                'keuangan_spp',
                $spp->id,
                $decision === 'terverifikasi' ? 'verified' : 'revised',
                "Sekdes memverifikasi SPP {$spp->kode_spp} dengan keputusan: {$decision}",
                $old,
                $spp->only(['status', 'catatan_sekdes', 'verified_by_sekdes_id', 'verified_at_sekdes']),
                $actor
            );

            return $spp->fresh();
        });
    }

    public function approveSppByKades(KeuanganSpp $spp, string $decision, ?string $catatan = null, ?object $actor = null): KeuanganSpp
    {
        if (!in_array($decision, ['disetujui', 'revisi', 'ditolak'], true)) {
            throw new InvalidArgumentException('Keputusan approval Kades tidak valid.');
        }

        if ($spp->status !== KeuanganSpp::STATUS_MENUNGGU_KADES) {
            throw new InvalidArgumentException('SPP harus diverifikasi Sekdes terlebih dahulu sebelum diputuskan Kepala Desa.');
        }

        return DB::transaction(function () use ($spp, $decision, $catatan, $actor) {
            $old = $spp->only(['status', 'catatan_kades', 'approved_by_kades_id', 'approved_at_kades']);
            $newStatus = match ($decision) {
                'disetujui' => KeuanganSpp::STATUS_DISETUJUI,
                'revisi'    => KeuanganSpp::STATUS_REVISI,
                'ditolak'   => KeuanganSpp::STATUS_DITOLAK,
            };

            // PENTING: Persetujuan Kades TIDAK langsung menambah realisasi anggaran.
            // Realisasi baru berubah saat proses pencairan mencatat transaksi nyata.
            $spp->update([
                'status'               => $newStatus,
                'catatan_kades'        => $catatan,
                'approved_by_kades_id' => $this->actorUserId($actor),
                'approved_at_kades'    => now(),
            ]);

            $this->recordApproval($spp, 'approval_kades', $decision, $catatan, $actor);
            $this->recordAudit(
                'keuangan_spp',
                $spp->id,
                match ($decision) {
                    'disetujui' => 'approved',
                    'revisi'    => 'revised',
                    default     => 'rejected',
                },
                "Kepala Desa memutuskan SPP {$spp->kode_spp}: {$decision}",
                $old,
                $spp->only(['status', 'catatan_kades', 'approved_by_kades_id', 'approved_at_kades']),
                $actor
            );

            return $spp->fresh();
        });
    }

    public function disburseSpp(
        KeuanganSpp $spp,
        string $tanggalTransaksi,
        string $metode = 'transfer',
        ?string $referensiBukti = null,
        ?string $keterangan = null,
        ?object $actor = null,
        ?UploadedFile $buktiFile = null
    ): KeuanganTransaction {
        if ($spp->status !== KeuanganSpp::STATUS_DISETUJUI) {
            throw new InvalidArgumentException('Hanya SPP berstatus Disetujui yang dapat dicairkan.');
        }

        return DB::transaction(function () use ($spp, $tanggalTransaksi, $metode, $referensiBukti, $keterangan, $actor, $buktiFile) {
            $anggaran = ApbdesAnggaran::lockForUpdate()->findOrFail($spp->apbdes_anggaran_id);
            $tahun = date('Y', strtotime($tanggalTransaksi));
            $next = str_pad((string) (KeuanganTransaction::where('nomor_transaksi', 'like', "TRX-{$tahun}-%")->count() + 1), 4, '0', STR_PAD_LEFT);

            $trx = KeuanganTransaction::create([
                'nomor_transaksi'     => "TRX-{$tahun}-{$next}",
                'apbdes_anggaran_id'  => $anggaran->id,
                'keuangan_spp_id'     => $spp->id,
                'tipe'                => 'pengeluaran',
                'metode'              => $metode,
                'referensi_bukti'     => $referensiBukti,
                'nominal'             => $spp->nominal,
                'tanggal_transaksi'   => $tanggalTransaksi,
                'keterangan'          => $keterangan ?: "Pencairan {$spp->kode_spp} - {$spp->judul_kegiatan}",
                'recorded_by_user_id' => $this->actorUserId($actor),
            ]);

            if ($buktiFile) {
                $this->storeAttachment($trx, $buktiFile, 'bukti_transfer', $actor);
            }

            $oldRealisasi = (float) $anggaran->realisasi_anggaran;
            $newRealisasi = $oldRealisasi + (float) $spp->nominal;
            $anggaran->update(['realisasi_anggaran' => $newRealisasi]);

            $spp->update([
                'status'       => KeuanganSpp::STATUS_DICAIRKAN,
                'dicairkan_at' => now(),
            ]);

            $this->recordApproval($spp, 'pencairan', 'dicairkan', "Dicairkan via {$metode}" . ($referensiBukti ? " (Ref: {$referensiBukti})" : ''), $actor);
            $this->recordAudit(
                'keuangan_transaction',
                $trx->id,
                'disbursed',
                "Pencairan SPP {$spp->kode_spp} sebesar Rp " . number_format((float) $spp->nominal, 0, ',', '.'),
                ['realisasi_anggaran' => $oldRealisasi, 'spp_status' => KeuanganSpp::STATUS_DISETUJUI],
                ['realisasi_anggaran' => $newRealisasi, 'spp_status' => KeuanganSpp::STATUS_DICAIRKAN, 'nomor_transaksi' => $trx->nomor_transaksi],
                $actor
            );

            return $trx;
        });
    }

    public function submitLpj(KeuanganSpp $spp, array $data, ?object $actor = null, ?UploadedFile $buktiFile = null): KeuanganLpj
    {
        return DB::transaction(function () use ($spp, $data, $actor, $buktiFile) {
            $tahun = date('Y');
            $next = str_pad((string) (KeuanganLpj::where('kode_lpj', 'like', "LPJ-{$tahun}-%")->count() + 1), 3, '0', STR_PAD_LEFT);
            $pagu = (float) ($data['nominal_pagu'] ?? $spp->nominal);
            $realisasi = (float) $data['nominal_realisasi'];

            $lpj = KeuanganLpj::create([
                'kode_lpj'             => $data['kode_lpj'] ?? "LPJ-{$tahun}-{$next}",
                'keuangan_spp_id'      => $spp->id,
                'nominal_pagu'         => $pagu,
                'nominal_realisasi'    => $realisasi,
                'selisih'              => $pagu - $realisasi,
                'ringkasan'            => $data['ringkasan'] ?? null,
                'status'               => KeuanganLpj::STATUS_MENUNGGU_CEK,
                'submitted_by_user_id' => $this->actorUserId($actor),
            ]);

            if ($buktiFile) {
                $this->storeAttachment($lpj, $buktiFile, 'kwitansi', $actor);
            }

            $this->recordApproval($lpj, 'pengajuan_lpj', 'diajukan', $data['ringkasan'] ?? 'Pengajuan LPJ.', $actor);
            $this->recordAudit('keuangan_lpj', $lpj->id, 'created', "Mengajukan LPJ {$lpj->kode_lpj} untuk {$spp->kode_spp}", null, $lpj->toArray(), $actor);

            return $lpj;
        });
    }

    public function verifyLpjBySekdes(KeuanganLpj $lpj, string $decision, ?string $catatan = null, ?object $actor = null): KeuanganLpj
    {
        if (!in_array($decision, ['sesuai', 'revisi'], true)) {
            throw new InvalidArgumentException('Keputusan verifikasi LPJ tidak valid.');
        }

        return DB::transaction(function () use ($lpj, $decision, $catatan, $actor) {
            $old = $lpj->only(['status', 'catatan_sekdes', 'verified_by_user_id', 'verified_at']);

            $lpj->update([
                'status'              => $decision,
                'catatan_sekdes'      => $catatan,
                'verified_by_user_id' => $this->actorUserId($actor),
                'verified_at'         => now(),
            ]);

            $this->recordApproval($lpj, 'verifikasi_lpj', $decision, $catatan, $actor);
            $this->recordAudit(
                'keuangan_lpj',
                $lpj->id,
                $decision === 'sesuai' ? 'verified' : 'revised',
                "Sekdes memeriksa LPJ {$lpj->kode_lpj}: {$decision}",
                $old,
                $lpj->only(['status', 'catatan_sekdes', 'verified_by_user_id', 'verified_at']),
                $actor
            );

            return $lpj->fresh();
        });
    }

    public function storeAttachment(object $attachable, UploadedFile $file, string $kategori, ?object $actor = null): KeuanganAttachment
    {
        $path = $file->store('keuangan/' . $kategori, 'public');

        return KeuanganAttachment::create([
            'attachable_type'     => get_class($attachable),
            'attachable_id'       => $attachable->getKey(),
            'kategori'            => $kategori,
            'nama_file'           => $file->getClientOriginalName(),
            'file_path'           => $path,
            'mime_type'           => $file->getClientMimeType(),
            'file_size'           => (int) $file->getSize(),
            'uploaded_by_user_id' => $this->actorUserId($actor),
        ]);
    }

    public function recordApproval(object $approvable, string $tahap, string $keputusan, ?string $catatan, ?object $actor = null): KeuanganApproval
    {
        return KeuanganApproval::create([
            'approvable_type' => get_class($approvable),
            'approvable_id'   => $approvable->getKey(),
            'tahap'           => $tahap,
            'keputusan'       => $keputusan,
            'catatan'         => $catatan,
            'actor_user_id'   => $this->actorUserId($actor),
            'actor_name'      => $actor->name ?? 'Sistem',
            'actor_role'      => $actor->role ?? 'system',
            'acted_at'        => now(),
        ]);
    }

    public function recordAudit(string $entityType, ?int $entityId, string $action, string $description, ?array $oldValues, ?array $newValues, ?object $actor = null): KeuanganAuditLog
    {
        return KeuanganAuditLog::create([
            'entity_type'   => $entityType,
            'entity_id'     => $entityId,
            'action'        => $action,
            'description'   => $description,
            'old_values'    => $oldValues,
            'new_values'    => $newValues,
            'actor_user_id' => $this->actorUserId($actor),
            'actor_name'    => $actor->name ?? 'Sistem',
            'actor_role'    => $actor->role ?? 'system',
            'ip_address'    => app()->runningInConsole() ? null : request()?->ip(),
        ]);
    }

    private function actorUserId(?object $actor): ?int
    {
        if (!$actor) {
            return null;
        }
        return isset($actor->id_user) ? (int) $actor->id_user : null;
    }
}
