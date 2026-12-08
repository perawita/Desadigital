<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResolvesMasterSuratContext;
use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\KopSurat;
use App\Models\TandaTangan;
use App\Models\TemplateSurat;
use Illuminate\Http\Request;

class TemplateSuratController extends Controller
{
    use ResolvesMasterSuratContext;
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $templates = TemplateSurat::with('jenisSurat')
            ->when($search, function ($query) use ($search) {
                $query->where('nama_surat', 'like', '%' . $search . '%')
                    ->orWhere('keterangan', 'like', '%' . $search . '%')
                    ->orWhereHas('jenisSurat', function ($q) use ($search) {
                        $q->where('nama_surat', 'like', '%' . $search . '%');
                    });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('admin.template_surat.index', [
            'templates'   => $templates,
            'search'      => $search,
            'status'      => $status,
            'routePrefix' => $this->masterSuratRoutePrefix('template_surat'),
            'isReadOnly'  => $this->isMasterSuratReadOnly(),
            'canCreate'   => $this->canMasterSuratAction('template_surat', 'create'),
            'canEdit'     => $this->canMasterSuratAction('template_surat', 'edit'),
            'canDelete'   => $this->canMasterSuratAction('template_surat', 'delete'),
        ]);
    }

    public function show(string $id)
    {
        $template = TemplateSurat::with('jenisSurat')->findOrFail($id);
        $kopSurat = KopSurat::getSettings();
        $tandaTangan = TandaTangan::getSettings();
        $routePrefix = $this->masterSuratRoutePrefix('template_surat');
        $dashboardRoute = auth()->user()?->role === 'staf_desa' ? auth()->user()->homeRouteName() : 'admin.dashboard';

        return view('kades.template_surat.show', compact('template', 'kopSurat', 'tandaTangan', 'routePrefix', 'dashboardRoute'));
    }

    public function create()
    {
        $this->authorizeMasterSuratAction('template_surat', 'create');
        $jenisSurats = JenisSurat::all();
        $kopSurat = KopSurat::getSettings();
        $tandaTangan = TandaTangan::getSettings();
        $routePrefix = $this->masterSuratRoutePrefix('template_surat');

        return view('admin.template_surat.create', compact('jenisSurats', 'kopSurat', 'tandaTangan', 'routePrefix'));
    }

    public function store(Request $request)
    {
        $this->authorizeMasterSuratAction('template_surat', 'create');
        $request->validate([
            'nama_surat'     => 'required|string|max:150',
            'judul_surat'    => 'nullable|string|max:150',
            'keterangan'     => 'nullable|string',
            'id_jenis_surat' => 'required|exists:jenis_surats,id_jenis_surat',
            'isi_pembuka'    => 'nullable|string',
            'isi_penutup'    => 'nullable|string',
            'persyaratan'    => 'nullable|string',
            'status'         => 'required|in:Aktif,Tidak Aktif',
        ]);

        TemplateSurat::create($request->only([
            'nama_surat', 'judul_surat', 'keterangan',
            'id_jenis_surat', 'isi_pembuka', 'isi_penutup', 'persyaratan', 'status',
        ]));

        return redirect()->route($this->masterSuratRoutePrefix('template_surat') . '.index')
            ->with('success', 'Template surat berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $this->authorizeMasterSuratAction('template_surat', 'edit');
        $template = TemplateSurat::findOrFail($id);
        $jenisSurats = JenisSurat::all();
        $kopSurat = KopSurat::getSettings();
        $tandaTangan = TandaTangan::getSettings();
        $routePrefix = $this->masterSuratRoutePrefix('template_surat');

        return view('admin.template_surat.edit', compact('template', 'jenisSurats', 'kopSurat', 'tandaTangan', 'routePrefix'));
    }

    public function update(Request $request, string $id)
    {
        $this->authorizeMasterSuratAction('template_surat', 'edit');
        $request->validate([
            'nama_surat'  => 'required|string|max:150',
            'judul_surat' => 'nullable|string|max:150',
            'keterangan'  => 'nullable|string',
            'isi_pembuka' => 'nullable|string',
            'isi_penutup' => 'nullable|string',
            'persyaratan' => 'nullable|string',
            'status'      => 'required|in:Aktif,Tidak Aktif',
        ]);

        $template = TemplateSurat::findOrFail($id);
        $template->update($request->only([
            'nama_surat', 'judul_surat', 'keterangan',
            'isi_pembuka', 'isi_penutup', 'persyaratan', 'status',
        ]));

        return redirect()->route($this->masterSuratRoutePrefix('template_surat') . '.index')
            ->with('success', 'Template surat berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $this->authorizeMasterSuratAction('template_surat', 'delete');
        TemplateSurat::findOrFail($id)->delete();

        return redirect()->route($this->masterSuratRoutePrefix('template_surat') . '.index')
            ->with('success', 'Template surat berhasil dihapus.');
    }
}
