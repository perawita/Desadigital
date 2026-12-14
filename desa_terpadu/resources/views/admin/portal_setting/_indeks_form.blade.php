@if(isset($indeksStat))
    <div id="indeks-transparansi" class="g-card">
        <div class="g-card-header" style="background:#07352D;color:#fff">
            <div>
                <h3 style="color:#fff">Data Agregat Transparansi &amp; Indeks Desa ({{ $indeksStat->tahun }})</h3>
                <p style="color:rgba(255,255,255,.75)">Penduduk &amp; APBDes dihitung otomatis dari DB; Stunting, Bansos, IDM &amp; SDGs diatur di sini.</p>
            </div>
            <a href="{{ route('portal.transparansi') }}" target="_blank" class="btn btn-sm" style="background:#A5CE58;color:#07352D;font-weight:700">Lihat /transparansi ↗</a>
        </div>
        <form method="POST" action="{{ route('admin.portal_setting.indeks.update') }}" class="p-5 space-y-5">
            @csrf @method('PATCH')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                {{-- Stunting --}}
                <div style="padding:14px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0">
                    <div style="font-size:.76rem;font-weight:800;color:#07352D;text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px">03. Stunting (Agregat)</div>
                    <div class="grid grid-cols-3 gap-2.5">
                        <div>
                            <label class="f-label">Total Balita</label>
                            <input type="number" name="stunting_balita" min="0" required value="{{ old('stunting_balita', $indeksStat->stunting_balita) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div>
                            <label class="f-label">Kasus</label>
                            <input type="number" name="stunting_kasus" min="0" required value="{{ old('stunting_kasus', $indeksStat->stunting_kasus) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div>
                            <label class="f-label">Gizi (%)</label>
                            <input type="number" name="stunting_cakupan_gizi" min="0" max="100" required value="{{ old('stunting_cakupan_gizi', $indeksStat->stunting_cakupan_gizi) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                    </div>
                </div>

                {{-- Bansos --}}
                <div style="padding:14px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0">
                    <div style="font-size:.76rem;font-weight:800;color:#07352D;text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px">04. Bansos (Agregat)</div>
                    <div class="grid grid-cols-3 gap-2.5">
                        <div>
                            <label class="f-label">BLT DD</label>
                            <input type="number" name="bansos_blt_dd" min="0" required value="{{ old('bansos_blt_dd', $indeksStat->bansos_blt_dd) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div>
                            <label class="f-label">PKH / BPNT</label>
                            <input type="number" name="bansos_pkh_bpnt" min="0" required value="{{ old('bansos_pkh_bpnt', $indeksStat->bansos_pkh_bpnt) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div>
                            <label class="f-label">Tersalur (%)</label>
                            <input type="number" name="bansos_tersalur" min="0" max="100" required value="{{ old('bansos_tersalur', $indeksStat->bansos_tersalur) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                    </div>
                </div>

                {{-- IDM --}}
                <div style="padding:14px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0">
                    <div style="font-size:.76rem;font-weight:800;color:#07352D;text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px">05. Indeks Desa (IDM)</div>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                        <div>
                            <label class="f-label">Skor IDM</label>
                            <input type="number" name="idm_skor" step="0.0001" min="0" max="1" required value="{{ old('idm_skor', $indeksStat->idm_skor) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="f-label">Status</label>
                            <input type="text" name="idm_status" required value="{{ old('idm_status', $indeksStat->idm_status) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div>
                            <label class="f-label">IKS</label>
                            <input type="number" name="idm_iks" step="0.01" min="0" max="1" required value="{{ old('idm_iks', $indeksStat->idm_iks) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div>
                            <label class="f-label">IKE</label>
                            <input type="number" name="idm_ike" step="0.01" min="0" max="1" required value="{{ old('idm_ike', $indeksStat->idm_ike) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div>
                            <label class="f-label">IKL</label>
                            <input type="number" name="idm_ikl" step="0.01" min="0" max="1" required value="{{ old('idm_ikl', $indeksStat->idm_ikl) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                    </div>
                </div>

                {{-- SDGs --}}
                <div style="padding:14px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0">
                    <div style="font-size:.76rem;font-weight:800;color:#07352D;text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px">06. SDGs Desa</div>
                    <div class="grid grid-cols-3 gap-2.5">
                        <div>
                            <label class="f-label">Skor SDGs</label>
                            <input type="number" name="sdgs_skor" step="0.1" min="0" max="100" required value="{{ old('sdgs_skor', $indeksStat->sdgs_skor) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div>
                            <label class="f-label">Tercapai</label>
                            <input type="number" name="sdgs_target_tercapai" min="0" max="18" required value="{{ old('sdgs_target_tercapai', $indeksStat->sdgs_target_tercapai) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div>
                            <label class="f-label">Total Tujuan</label>
                            <input type="number" name="sdgs_total_target" min="1" max="18" required value="{{ old('sdgs_total_target', $indeksStat->sdgs_total_target) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                        <div class="col-span-3">
                            <label class="f-label">Prioritas Utama</label>
                            <input type="text" name="sdgs_prioritas" value="{{ old('sdgs_prioritas', $indeksStat->sdgs_prioritas) }}" class="f-input" style="height:40px;border-radius:8px;background:#fff">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700;height:42px;padding:0 22px">
                    Simpan Data Transparansi &amp; Indeks
                </button>
            </div>
        </form>
    </div>
@endif
