@php
    $prefix = $routePrefix ?? 'admin';
    $canDirectApprove = $canDirectApprove ?? ($prefix === 'admin');
@endphp

<x-app-layout>
    <x-slot name="header">Buat / Terbitkan Surat</x-slot>

    <div class="g-card w-full" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
        <div class="g-card-header">
            <div>
                <h3>Buat Pengajuan / Terbitkan Surat Resmi</h3>
                <p>Pilih warga dari database penduduk terpadu dan jenis surat yang akan dibuat</p>
            </div>
            <a href="{{ route($prefix . '.pengajuan_surat.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
        </div>

        <form action="{{ route($prefix . '.pengajuan_surat.store') }}" method="POST" enctype="multipart/form-data" style="padding:24px;display:flex;flex-direction:column;gap:18px">
            @csrf
            @if($errors->any())
                <div class="alert-error">
                    <ul style="list-style:disc;list-style-position:inside">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="f-label">Pilih Warga (Penduduk) *</label>
                    <select name="id_penduduk" id="select-penduduk" class="f-input" data-searchable="1" required onchange="fillPendudukData()">
                        <option value="">— Pilih Warga —</option>
                        @foreach($penduduks as $w)
                            <option value="{{ $w->id_penduduk }}"
                                data-nama="{{ $w->nama }}"
                                data-nik="{{ $w->no_nik }}"
                                data-tempat="{{ $w->tempat_lahir }}"
                                data-tgl="{{ optional($w->tgl_lahir)->format('Y-m-d') }}"
                                data-jk="{{ $w->jenis_kelamin }}"
                                data-kawin="{{ $w->status_perkawinan ?? 'Belum Kawin' }}"
                                data-kwn="{{ $w->kewarganegaraan ?? 'WNI' }}"
                                data-agama="{{ $w->agama }}"
                                data-pekerjaan="{{ $w->pekerjaan }}"
                                data-alamat="{{ $w->alamat_lengkap }}"
                                {{ old('id_penduduk') == $w->id_penduduk ? 'selected' : '' }}>
                                {{ $w->nama }} {{ $w->no_nik ? '(' . $w->no_nik . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="f-label">Jenis Surat *</label>
                    <select name="id_jenis_surat" id="select-jenis" class="f-input" data-searchable="1" required onchange="toggleSkmFields()">
                        <option value="">— Pilih Jenis Surat —</option>
                        @foreach($jenisSurats as $js)
                            <option value="{{ $js->id_jenis_surat }}" data-kode="{{ $js->kode_surat }}" {{ old('id_jenis_surat') == $js->id_jenis_surat ? 'selected' : '' }}>
                                [{{ $js->kode_surat }}] {{ $js->nama_surat }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Data Snapshot Pemohon --}}
            <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:16px">
                <p style="font-size:.75rem;font-weight:700;color:#374151;text-transform:uppercase;margin-bottom:12px">Data Pemohon (Terisi Otomatis dari Data Warga)</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div style="position:relative">
                        <label class="f-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="dp_nama" value="{{ old('nama') }}" class="f-input" autocomplete="off" placeholder="Ketik nama penduduk..." required>
                        <div id="dp_nama_suggest" class="custom-select-popover" style="display:none;position:absolute;left:0;right:0;top:100%;margin-top:4px;z-index:60"></div>
                    </div>
                    <div style="position:relative">
                        <label class="f-label">NIK</label>
                        <input type="text" name="nik" id="dp_nik" value="{{ old('nik') }}" class="f-input" autocomplete="off" placeholder="Ketik NIK 16 digit..." maxlength="16" style="font-family:monospace">
                        <div id="dp_nik_suggest" class="custom-select-popover" style="display:none;position:absolute;left:0;right:0;top:100%;margin-top:4px;z-index:60"></div>
                    </div>
                    <div>
                        <label class="f-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="dp_jk" class="f-input">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    @php $wargaFieldOptions = \App\Models\Penduduk::fieldOptions(); @endphp
                    <div>
                        <label class="f-label">Tempat Lahir</label>
                        <x-warga-select-field name="tempat_lahir" id="dp_tempat" :value="old('tempat_lahir')" :options="$wargaFieldOptions['tempat_lahir']" placeholder="Pilih tempat lahir" custom-placeholder="Ketik tempat lahir..." />
                    </div>
                    <div>
                        <label class="f-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="dp_tgl" value="{{ old('tanggal_lahir') }}" class="f-input">
                    </div>
                    <div>
                        <label class="f-label">Agama</label>
                        <x-warga-select-field name="agama" id="dp_agama" :value="old('agama')" :options="$wargaFieldOptions['agama']" placeholder="Pilih agama" custom-placeholder="Ketik agama..." />
                    </div>
                    <div>
                        <label class="f-label">Status Perkawinan</label>
                        <x-warga-select-field name="status_perkawinan" id="dp_kawin" :value="old('status_perkawinan')" :options="$wargaFieldOptions['status_perkawinan']" placeholder="Pilih status perkawinan" custom-placeholder="Ketik status perkawinan..." />
                    </div>
                    <div>
                        <label class="f-label">Kewarganegaraan</label>
                        <x-warga-select-field name="kewarganegaraan" id="dp_kwn" :value="old('kewarganegaraan', 'WNI')" :options="$wargaFieldOptions['kewarganegaraan']" placeholder="Pilih kewarganegaraan" custom-placeholder="Ketik kewarganegaraan..." />
                    </div>
                    <div>
                        <label class="f-label">Pekerjaan</label>
                        <x-warga-select-field name="pekerjaan" id="dp_pekerjaan" :value="old('pekerjaan')" :options="$wargaFieldOptions['pekerjaan']" placeholder="Pilih pekerjaan" custom-placeholder="Ketik pekerjaan..." />
                    </div>
                    <div class="md:col-span-3">
                        <label class="f-label">Alamat</label>
                        <input type="text" name="alamat" id="dp_alamat" value="{{ old('alamat') }}" class="f-input">
                    </div>
                </div>
            </div>

            {{-- Panel Khusus SKM --}}
            <div id="panel-skm" style="display:none;background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:16px">
                <p style="font-size:.75rem;font-weight:700;color:#92400e;text-transform:uppercase;margin-bottom:12px">Data Khusus Surat Keterangan Kematian (SKM)</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div><label class="f-label">Hari Meninggal</label><input type="text" name="kematian_hari" class="f-input" placeholder="Senin"></div>
                    <div><label class="f-label">Tanggal Meninggal</label><input type="date" name="kematian_tanggal" class="f-input"></div>
                    <div><label class="f-label">Jam Kematian</label><input type="text" name="kematian_jam" class="f-input" placeholder="14:30 WITA"></div>
                    <div><label class="f-label">Tempat Meninggal</label><input type="text" name="kematian_tempat" class="f-input"></div>
                    <div class="md:col-span-2"><label class="f-label">Penyebab Kematian</label><input type="text" name="kematian_penyebab" class="f-input"></div>
                    <div><label class="f-label">Nama Pelapor</label><input type="text" name="pelapor_nama" class="f-input"></div>
                    <div><label class="f-label">NIK Pelapor</label><input type="text" name="pelapor_nik" class="f-input"></div>
                    <div><label class="f-label">TTL Pelapor</label><input type="text" name="pelapor_ttl" class="f-input"></div>
                    <div><label class="f-label">Pekerjaan Pelapor</label><input type="text" name="pelapor_pekerjaan" class="f-input"></div>
                    <div><label class="f-label">Alamat Pelapor</label><input type="text" name="pelapor_alamat" class="f-input"></div>
                    <div><label class="f-label">Hubungan Pelapor</label><input type="text" name="pelapor_hubungan" class="f-input"></div>
                </div>
            </div>

            <div>
                <label class="f-label">Keperluan *</label>
                <textarea name="keperluan" rows="2" class="f-input" placeholder="Jelaskan keperluan pembuatan surat..." required>{{ old('keperluan') }}</textarea>
            </div>

            <div>
                <label class="f-label">Lampiran Persyaratan (Opsional, PDF/JPG/PNG maks 5MB)</label>
                <input type="file" name="file_persyaratan[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="f-input" style="padding:7px">
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:10px;border-top:1px solid #f3f4f6">
                @if($canDirectApprove)
                    <button type="submit" name="terbitkan_langsung" value="0" class="btn btn-outline">Simpan (Status Menunggu)</button>
                    <button type="submit" name="terbitkan_langsung" value="1" class="btn btn-primary">Buat &amp; Terbitkan PDF Resmi Sekarang</button>
                @else
                    <button type="submit" name="teruskan_kades" value="0" class="btn btn-outline">Simpan (Status Menunggu)</button>
                    <button type="submit" name="teruskan_kades" value="1" class="btn btn-primary">Simpan &amp; Teruskan ke Kepala Desa</button>
                @endif
            </div>
        </form>
    </div>

    <script>
        function applyPendudukOption(opt) {
            if (!opt || !opt.value) return;
            const sel = document.getElementById('select-penduduk');
            if (sel && sel.value !== opt.value) {
                sel.value = opt.value;
            }
            document.getElementById('dp_nama').value = opt.dataset.nama || '';
            document.getElementById('dp_nik').value = opt.dataset.nik || '';
            window.setWargaFieldValue('dp_tempat', opt.dataset.tempat || '');
            document.getElementById('dp_tgl').value = opt.dataset.tgl || '';
            document.getElementById('dp_jk').value = opt.dataset.jk || 'Laki-laki';
            window.setWargaFieldValue('dp_kawin', opt.dataset.kawin || 'Belum Kawin');
            window.setWargaFieldValue('dp_kwn', opt.dataset.kwn || 'WNI');
            window.setWargaFieldValue('dp_agama', opt.dataset.agama || '');
            window.setWargaFieldValue('dp_pekerjaan', opt.dataset.pekerjaan || '');
            document.getElementById('dp_alamat').value = opt.dataset.alamat || '';
        }

        function fillPendudukData() {
            const sel = document.getElementById('select-penduduk');
            const opt = sel.options[sel.selectedIndex];
            applyPendudukOption(opt);
        }

        (function initNamaNikAutoFill() {
            const sel = document.getElementById('select-penduduk');
            const namaInput = document.getElementById('dp_nama');
            const nikInput = document.getElementById('dp_nik');
            const namaSuggest = document.getElementById('dp_nama_suggest');
            const nikSuggest = document.getElementById('dp_nik_suggest');
            if (!sel || !namaInput || !nikInput) return;

            const allOptions = Array.from(sel.options).filter(o => o.value !== '');
            let currentMatches = [];
            let activeIndex = 0;

            function hideAllSuggest() {
                if (namaSuggest) namaSuggest.style.display = 'none';
                if (nikSuggest) nikSuggest.style.display = 'none';
                currentMatches = [];
                activeIndex = 0;
            }

            function matchNamaByKeyword(keyword) {
                const q = keyword.trim().toLowerCase();
                if (q.length < 3) return [];
                return allOptions.filter(o => (o.dataset.nama || '').toLowerCase().includes(q));
            }

            function matchNikByKeyword(keyword) {
                const q = keyword.trim().toLowerCase();
                if (q === '') return [];
                return allOptions.filter(o => (o.dataset.nik || '').toLowerCase().includes(q));
            }

            function renderSuggest(box, matches, mode) {
                if (!box) return;
                currentMatches = matches.slice(0, 10);
                activeIndex = 0;
                if (currentMatches.length === 0) {
                    box.style.display = 'none';
                    return;
                }
                box.innerHTML = '<div class="custom-select-list">' + currentMatches.map((opt, idx) => {
                    const nama = (opt.dataset.nama || '').replace(/</g, '&lt;');
                    const nik = (opt.dataset.nik || '-').replace(/</g, '&lt;');
                    const label = mode === 'nik' ? `${nik} — ${nama}` : `${nama} (${nik})`;
                    return `<button type="button" class="custom-select-option ${idx === activeIndex ? 'is-selected' : ''}" data-id="${opt.value}" data-idx="${idx}"><span>${label}</span></button>`;
                }).join('') + '</div>';
                box.style.display = 'block';
            }

            function handleKeyNav(e, box) {
                if (!box || box.style.display !== 'block' || currentMatches.length === 0) return;
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    activeIndex = (activeIndex + 1) % currentMatches.length;
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeIndex = (activeIndex - 1 + currentMatches.length) % currentMatches.length;
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    applyPendudukOption(currentMatches[activeIndex]);
                    hideAllSuggest();
                    return;
                } else if (e.key === 'Tab') {
                    hideAllSuggest();
                    return;
                } else if (e.key === 'Escape') {
                    hideAllSuggest();
                    return;
                } else {
                    return;
                }
                box.querySelectorAll('.custom-select-option').forEach((el, idx) => {
                    el.classList.toggle('is-selected', idx === activeIndex);
                });
            }

            namaInput.addEventListener('input', function() {
                const q = this.value.trim();
                if (q.length < 3) { hideAllSuggest(); return; }

                const matches = matchNamaByKeyword(q);
                if (matches.length === 1 && (matches[0].dataset.nama || '').trim().toLowerCase() === q.toLowerCase()) {
                    applyPendudukOption(matches[0]);
                    hideAllSuggest();
                    return;
                }

                renderSuggest(namaSuggest, matches, 'nama');
            });

            nikInput.addEventListener('input', function() {
                const q = this.value.trim();
                if (q.length < 3) { hideAllSuggest(); return; }

                const matches = matchNikByKeyword(q);
                if (matches.length === 1 && (matches[0].dataset.nik || '').trim().toLowerCase() === q.toLowerCase()) {
                    applyPendudukOption(matches[0]);
                    hideAllSuggest();
                    return;
                }

                renderSuggest(nikSuggest, matches, 'nik');
            });

            namaInput.addEventListener('keydown', e => handleKeyNav(e, namaSuggest));
            nikInput.addEventListener('keydown', e => handleKeyNav(e, nikSuggest));

            [namaSuggest, nikSuggest].forEach(box => {
                if (!box) return;
                box.addEventListener('click', function(e) {
                    const btn = e.target.closest('.custom-select-option');
                    if (!btn) return;
                    const opt = allOptions.find(o => o.value === btn.dataset.id);
                    if (opt) applyPendudukOption(opt);
                    hideAllSuggest();
                });
            });

            function handleOutsideOrSwitch(target) {
                if (target.closest('#dp_nama, #dp_nama_suggest')) {
                    if (nikSuggest) nikSuggest.style.display = 'none';
                    return;
                }
                if (target.closest('#dp_nik, #dp_nik_suggest')) {
                    if (namaSuggest) namaSuggest.style.display = 'none';
                    return;
                }
                hideAllSuggest();
            }

            document.addEventListener('click', function(e) {
                handleOutsideOrSwitch(e.target);
            });

            document.addEventListener('focusin', function(e) {
                handleOutsideOrSwitch(e.target);
            });
        })();
        function toggleSkmFields() {
            const sel = document.getElementById('select-jenis');
            const opt = sel.options[sel.selectedIndex];
            const isSkm = opt && (opt.dataset.kode === 'SKM' || opt.value === '4');
            document.getElementById('panel-skm').style.display = isSkm ? 'block' : 'none';
        }
    </script>
</x-app-layout>
