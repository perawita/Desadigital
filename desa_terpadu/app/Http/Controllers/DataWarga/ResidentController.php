<?php

namespace App\Http\Controllers\DataWarga;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DataWarga\Concerns\BuildsResidentListData;
use App\Http\Controllers\DataWarga\Concerns\HandlesLiveDuplicateCheck;
use App\Http\Controllers\DataWarga\Concerns\ResolvesWargaRoleContext;
use App\Models\Penduduk;
use App\Repositories\ResidentRepository;
use App\Services\ResidentService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResidentController extends Controller
{
    use BuildsResidentListData;
    use HandlesLiveDuplicateCheck;
    use ResolvesWargaRoleContext;

    public function __construct(
        private ResidentRepository $residentRepo,
        private ResidentService $residentService,
    ) {
    }

    public function index(Request $request)
    {
        if ($request->query('ajax') === 'get_jumlah_jiwa') {
            $noKk = trim((string) $request->query('no_kk', ''));
            $count = 0;
            if ($noKk !== '') {
                $count = Penduduk::where('no_kk', $noKk)->count();
            }

            return response()->json(['jumlah_jiwa' => $count + 1]);
        }

        if ($request->query('ajax') === 'check_duplicate_live') {
            return $this->handleLiveDuplicateCheck($request, $this->residentRepo);
        }

        $wargaRoutePrefix = $this->wargaRoutePrefix();
        $listRoute = $wargaRoutePrefix . '.list';
        $isReadOnly = $this->isWargaReadOnly();

        // Handle GET delete / delete_all (hanya untuk Staf Desa berizin)
        $action = $request->query('action');
        if ($action === 'delete' && $request->query('id')) {
            $this->authorizeWargaAction('warga_data.delete');

            try {
                $this->residentService->deleteResident((int) $request->query('id'));

                return redirect()->route($listRoute, $request->except(['action', 'id']))
                    ->with('dw_success', 'Data penduduk berhasil dihapus.');
            } catch (Exception $e) {
                return redirect()->route($listRoute, $request->except(['action', 'id']))
                    ->with('dw_error', 'Gagal menghapus data: ' . $e->getMessage());
            }
        }

        if ($action === 'delete_all' && $request->query('confirm') === 'yes') {
            $this->authorizeWargaAction('warga_data.delete');

            try {
                $this->residentService->deleteAllResidents();

                return redirect()->route($listRoute)
                    ->with('dw_success', 'Semua data penduduk berhasil dihapus.');
            } catch (Exception $e) {
                return redirect()->route($listRoute)
                    ->with('dw_error', 'Gagal menghapus semua data: ' . $e->getMessage());
            }
        }

        $editData = null;
        if ($action === 'edit' || $request->query('edit_id')) {
            if ($this->canWargaPermission('warga_data.edit')) {
                $editId = (int) ($request->query('id') ?: $request->query('edit_id'));
                if ($editId > 0) {
                    $editData = $this->residentRepo->findById($editId);
                }
            }
        }

        $viewData = $this->buildResidentListViewData($request, $this->residentRepo);
        $viewData['editData'] = $editData;
        $viewData['wargaRoutePrefix'] = $wargaRoutePrefix;
        $viewData['isReadOnly'] = $isReadOnly;
        $viewData['canWargaCreate'] = $this->canWargaPermission('warga_data.create');
        $viewData['canWargaEdit'] = $this->canWargaPermission('warga_data.edit');
        $viewData['canWargaDelete'] = $this->canWargaPermission('warga_data.delete');
        $viewData['canWargaPindah'] = $this->canWargaPermission('warga_data.pindah');
        $viewData['canWargaExport'] = $this->canWargaPermission('warga_data.export');

        return view('data-warga.list', $viewData);
    }

    public function action(Request $request)
    {
        $this->abortIfWargaReadOnly();
        $listRoute = $this->wargaRoutePrefix() . '.list';
        $action = $request->input('action');

        $permission = match ($action) {
            'add'    => 'warga_data.create',
            'update' => 'warga_data.edit',
            default  => null,
        };
        if ($permission !== null) {
            $this->authorizeWargaAction($permission);
        }

        try {
            if ($action === 'add') {
                $res = $this->residentService->processSaveResident($request->all(), null);

                return redirect()->route($listRoute, $request->query())
                    ->with($res['status_type'] === 'warning' ? 'dw_warning' : 'dw_success', $res['message']);
            }

            if ($action === 'update') {
                $id = (int) $request->input('id', 0);
                $res = $this->residentService->processSaveResident($request->all(), $id);

                return redirect()->route($listRoute, $request->except(['action', 'id', 'edit_id']))
                    ->with($res['status_type'] === 'warning' ? 'dw_warning' : 'dw_success', $res['message']);
            }
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('dw_error', $e->getMessage());
        }

        return redirect()->route($listRoute);
    }

    public function tandaiPindah(Request $request, string $id)
    {
        $this->authorizeWargaAction('warga_data.pindah');
        $request->validate([
            'alamat_tujuan_pindah' => 'required|string|max:255',
            'tanggal_pindah'       => 'required|date',
            'keterangan_pindah'    => 'nullable|string|max:500',
        ], [
            'alamat_tujuan_pindah.required' => 'Alamat tujuan pindah wajib diisi.',
            'tanggal_pindah.required'       => 'Tanggal pindah wajib diisi.',
        ]);

        $penduduk = Penduduk::findOrFail($id);
        $penduduk->update([
            'status_warga'         => 'Pindah',
            'alamat_tujuan_pindah' => $request->alamat_tujuan_pindah,
            'tanggal_pindah'       => $request->tanggal_pindah,
            'keterangan_pindah'    => $request->keterangan_pindah,
        ]);

        if ($penduduk->user) {
            DB::table('sessions')->where('user_id', $penduduk->user->id_user)->delete();
        }

        return redirect()->route($this->wargaRoutePrefix() . '.list')
            ->with('dw_success', "Warga <strong>" . e($penduduk->nama) . '</strong> telah ditandai sebagai Pindah.');
    }

    public function batalkanPindah(string $id)
    {
        $this->authorizeWargaAction('warga_data.pindah');
        $penduduk = Penduduk::findOrFail($id);
        $penduduk->update([
            'status_warga'         => 'Aktif',
            'alamat_tujuan_pindah' => null,
            'tanggal_pindah'       => null,
            'keterangan_pindah'    => null,
        ]);

        return redirect()->route($this->wargaRoutePrefix() . '.list')
            ->with('dw_success', "Status warga <strong>" . e($penduduk->nama) . '</strong> telah dikembalikan ke Aktif.');
    }
}
