<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use Illuminate\Support\Facades\Auth;

class InfoDesaController extends Controller
{
    public function index()
    {
        $portal = PortalSetting::getSettings();
        $struktur = PerangkatDesa::getStrukturOrganisasi();
        $warga = Auth::user()->load('penduduk')->penduduk;

        return view('masyarakat.info-desa', compact('portal', 'struktur', 'warga'));
    }
}
