{{-- Cinematic 3D Satellite Map Zoom-In (MapLibre GL JS Globe + Esri World Imagery + OpenStreetMap Fallback) --}}
@once
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer crossorigin=""></script>
    @vite('resources/js/cinematic-satellite-map.js')
    <style>
        @media (min-width: 1024px) {
            .portal-map-bleed {
                margin-right: calc(-1 * max(2rem, (100vw - 80rem) / 2 + 2rem));
            }
        }
        .portal-unified-map .maplibregl-ctrl-group {
            border: 1px solid rgba(0, 128, 53, 0.22) !important;
            border-radius: 0.65rem !important;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14) !important;
        }
        .portal-unified-map .maplibregl-ctrl-attrib {
            font-size: 10px !important;
            background: rgba(255, 255, 255, 0.88) !important;
            border-radius: 6px 0 0 0;
        }
        /* Marker pin drop animation */
        .csm-pin-wrap {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            transform: translateY(-28px) scale(0.2);
            opacity: 0;
            transition: transform 0.65s cubic-bezier(0.22, 1.4, 0.36, 1), opacity 0.35s ease;
            cursor: pointer;
        }
        .csm-pin-wrap.is-dropped {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
        .csm-pin-radar {
            position: absolute;
            bottom: -6px;
            width: 34px;
            height: 34px;
            border-radius: 9999px;
            background: rgba(254, 199, 0, 0.45);
            border: 2px solid #FEC700;
            animation: csmRadarPulse 2.2s cubic-bezier(0, 0, 0.2, 1) infinite;
            pointer-events: none;
        }
        .csm-pin-badge {
            position: relative;
            z-index: 2;
            width: 40px;
            height: 40px;
            border-radius: 9999px;
            background: #FEC700;
            border: 3px solid #008035;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.42);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .csm-pin-stem {
            position: relative;
            z-index: 1;
            width: 3px;
            height: 11px;
            margin-top: -2px;
            border-radius: 999px;
            background: #008035;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
        }
        @keyframes csmRadarPulse {
            0% { transform: scale(0.5); opacity: 0.9; }
            80%, 100% { transform: scale(2.2); opacity: 0; }
        }
        /* Leaflet fallback pin */
        .portal-custom-pin {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 9999px;
            background: #008035;
            border: 3px solid #FEC700;
            box-shadow: 0 4px 10px rgba(0, 128, 53, 0.35);
            cursor: pointer;
        }
        .office-grid-photo { transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1); }
        .office-grid-panel.is-focused .office-grid-photo { transform: scale(1.06); }
        @media (prefers-reduced-motion: reduce) {
            .office-grid-photo, .csm-pin-wrap, .csm-pin-radar { transition: none; animation: none; }
        }
    </style>
@endonce

@php
    $mapIdSuffix = $mapSuffix ?? 'main';
    $bleedMode   = $bleed ?? false;
    $mapCfg      = method_exists($portal, 'getMapConfig')
        ? $portal->getMapConfig()
        : [
            'lat'           => -8.1813375,
            'lng'           => 117.7172656,
            'nama'          => 'Kantor Desa Karombo',
            'alamat'        => $portal->footer_alamat ?: 'RP98+FW6, Persiapan Karombo, Kec. Pekat, Kabupaten Dompu, Nusa Tenggara Bar. 84261',
            'animasi_aktif' => true,
            'kecepatan'     => 'normal',
        ];

    $lat           = $mapCfg['lat'];
    $lng           = $mapCfg['lng'];
    $lokasiNama    = $mapCfg['nama'];
    $lokasiAlamat  = $mapCfg['alamat'];
    $animasiAktif  = $mapCfg['animasi_aktif'];
    $kecepatan     = $mapCfg['kecepatan'];

    $namaDesa      = $portal->nama_desa ?? 'Desa Karombo';
    $latStr        = number_format($lat, 6, '.', '');
    $lngStr        = number_format($lng, 6, '.', '');
    $officePhotoPath = 'images/hero/kantor-desa-eksterior.jpg';
    $officePhotoVer = @filemtime(public_path($officePhotoPath));
    $officePhotoUrl = asset($officePhotoPath) . ($officePhotoVer ? '?v=' . $officePhotoVer : '');

    $luasLabel      = $portal->geografis_luas ?: null;
    $captionWilayah = $luasLabel ? 'Batas wilayah, ± ' . $luasLabel : 'Batas wilayah';
    $captionKantor  = 'Lokasi ' . $lokasiNama;

    $batas = [
        ['Utara',   $portal->geografis_batas_utara],
        ['Selatan', $portal->geografis_batas_selatan],
        ['Timur',   $portal->geografis_batas_timur],
        ['Barat',   $portal->geografis_batas_barat],
    ];
@endphp

<div class="portal-unified-map isolate relative z-0 overflow-hidden bg-white ring-1 ring-[#008035]/15 rounded-lg {{ $bleedMode ? 'lg:h-full lg:rounded-none lg:ring-0' : 'lg:h-[560px]' }}"
     data-cinematic-map
     data-map-suffix="{{ $mapIdSuffix }}"
     data-lat="{{ $latStr }}"
     data-lng="{{ $lngStr }}"
     data-nama="{{ $lokasiNama }}"
     data-alamat="{{ $lokasiAlamat }}"
     data-animasi-aktif="{{ $animasiAktif ? '1' : '0' }}"
     data-kecepatan="{{ $kecepatan }}"
     data-caption-wilayah="{{ $captionWilayah }}"
     data-caption-kantor="{{ $captionKantor }}">

    <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch lg:h-full">

        {{-- Peta Satelit Interaktif --}}
        <div class="lg:col-span-8 relative min-h-[420px] sm:min-h-[480px] lg:min-h-0 bg-[#03120b]">

            {{-- Pilihan Tampilan --}}
            <div class="absolute top-3 left-3 z-[20] flex flex-wrap items-center gap-1.5">
                <div class="inline-flex items-center p-1 gap-1 rounded-lg bg-white/95 backdrop-blur-xs ring-1 ring-[#008035]/15 shadow-sm" role="group" aria-label="Tampilan peta">
                    <button type="button" data-map-focus="wilayah-{{ $mapIdSuffix }}" aria-pressed="false"
                            class="px-3 py-1.5 rounded-md text-xs sm:text-[13px] font-bold text-slate-700 hover:text-[#008035] hover:bg-slate-100/80 transition-colors cursor-pointer">
                        Wilayah desa
                    </button>
                    <button type="button" data-map-focus="kantor-{{ $mapIdSuffix }}" aria-pressed="true"
                            class="px-3 py-1.5 rounded-md text-xs sm:text-[13px] font-bold bg-[#008035] text-[#FEC700] transition-colors cursor-pointer">
                        Lokasi kantor
                    </button>
                </div>
            </div>

            {{-- Indikator Progres Scene Satelit --}}
            <div class="absolute top-3 right-14 z-[20] pointer-events-none hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-black/55 backdrop-blur-xs border border-white/15 text-[11px] font-semibold text-white">
                <span class="w-2 h-2 rounded-full bg-[#FEC700] animate-pulse" aria-hidden="true"></span>
                <span id="map-scene-status-{{ $mapIdSuffix }}">{{ $animasiAktif ? 'Menyiapkan tampilan satelit...' : $captionKantor }}</span>
            </div>

            {{-- Kanvas Peta Satelit 3D MapLibre / Fallback Leaflet --}}
            <div id="map-unified-{{ $mapIdSuffix }}" class="w-full h-full min-h-[420px] sm:min-h-[480px] lg:min-h-0 z-0"></div>

            {{-- Scene 7: Kartu Overlay Informasi Kantor Desa (Muncul Halus Setelah Pin Tiba) --}}
            <div id="map-office-overlay-{{ $mapIdSuffix }}"
                 class="opacity-0 translate-y-4 pointer-events-none transition-all duration-500 ease-out absolute bottom-3 left-3 right-3 sm:right-auto sm:max-w-sm z-[25] rounded-xl bg-white/95 backdrop-blur-md p-3.5 sm:p-4 shadow-2xl border border-[#008035]/20">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[#006B2C]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#FEC700]"></span>
                            Lokasi Terverifikasi
                        </span>
                        <h4 data-wy-bind="lokasi_nama" class="pd-display text-sm sm:text-base font-extrabold text-[#008035] leading-snug mt-0.5">{{ $lokasiNama }}</h4>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-[#E3EFE6] text-[#008035] font-mono text-[10px] font-bold tabular-nums shrink-0">{{ $latStr }}, {{ $lngStr }}</span>
                </div>
                <p data-wy-bind="lokasi_alamat" class="text-xs text-slate-600 leading-relaxed mt-1.5">{{ $lokasiAlamat }}</p>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <button type="button" id="btn-lihat-lokasi-{{ $mapIdSuffix }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold transition cursor-pointer">
                        Lihat Lokasi
                    </button>
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $latStr }},{{ $lngStr }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition">
                        Petunjuk Arah
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>

            {{-- Keterangan tampilan aktif --}}
            <p id="map-caption-{{ $mapIdSuffix }}" aria-live="polite" class="sr-only">{{ $captionKantor }}</p>
        </div>

        {{-- Panel Info Kantor Desa --}}
        <aside id="office-grid-panel-{{ $mapIdSuffix }}" aria-label="{{ $lokasiNama }}"
               class="office-grid-panel lg:col-span-4 flex flex-col bg-[#F3F0E7] text-[#008035]">

            <div data-foto-wrap class="relative aspect-[16/10] lg:aspect-[16/7] overflow-hidden bg-[#E8E3D8]">
                <img src="{{ $officePhotoUrl }}"
                     alt="Foto {{ $lokasiNama }}"
                     loading="lazy"
                     onerror="this.closest('[data-foto-wrap]').classList.add('hidden')"
                     class="office-grid-photo w-full h-full object-cover">
            </div>

            <div class="flex-1 flex flex-col p-4 sm:p-5">
                <h3 data-wy-bind="lokasi_nama" class="pd-display text-xl font-bold text-[#008035] leading-snug">{{ $lokasiNama }}</h3>
                <p data-wy-bind="lokasi_alamat" class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $lokasiAlamat }}</p>

                <dl class="mt-4 border-t border-[#008035]/15 divide-y divide-[#008035]/10 text-sm">
                    <div class="py-2">
                        <dt class="text-slate-500">Luas wilayah</dt>
                        <dd data-wy-bind="geografis_luas" class="mt-0.5 font-semibold tabular-nums">{{ $luasLabel ?: '-' }}</dd>
                    </div>
                    <div class="py-2">
                        <dt class="text-slate-500">Koordinat kantor</dt>
                        <dd class="mt-0.5 font-semibold tabular-nums">{{ $latStr }}, {{ $lngStr }}</dd>
                    </div>
                </dl>

                <div class="mt-auto pt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-2">
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $latStr }},{{ $lngStr }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-lg bg-[#006B2C] text-white text-sm font-extrabold hover:bg-[#008035] transition-colors">
                        Petunjuk Arah
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    <button type="button" id="salin-koordinat-{{ $mapIdSuffix }}" data-koordinat="{{ $latStr }}, {{ $lngStr }}"
                            class="h-10 px-4 rounded-lg ring-1 ring-inset ring-[#008035]/25 text-sm font-bold text-[#008035] hover:bg-[#008035]/5 transition-colors cursor-pointer">
                        Salin koordinat
                    </button>
                </div>
            </div>
        </aside>
    </div>

    {{-- Batas wilayah --}}
    <dl class="grid grid-cols-2 lg:grid-cols-4 border-t border-[#008035]/15 divide-[#008035]/10 divide-x divide-y lg:divide-y-0">
        @foreach($batas as [$arah, $nilai])
            <div class="px-5 py-4 min-w-0">
                <dt class="text-sm text-slate-500">Berbatasan di {{ strtolower($arah) }}</dt>
                <dd data-wy-bind="geografis_batas_{{ strtolower($arah) }}" class="mt-0.5 font-bold text-[#008035] break-words">{{ $nilai ?: '-' }}</dd>
            </div>
        @endforeach
    </dl>
</div>
