{{-- Peta wilayah + panel kantor desa (Leaflet + OpenStreetMap) --}}
@once
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <style>
        @media (min-width: 1024px) {
            .portal-map-bleed {
                margin-right: calc(-1 * max(2rem, (100vw - 80rem) / 2 + 2rem));
            }
        }
        .portal-unified-map .leaflet-control-zoom {
            border: 1px solid rgba(0, 128, 53, 0.18) !important;
            border-radius: 0.5rem !important;
            overflow: hidden;
            box-shadow: none !important;
        }
        .portal-unified-map .leaflet-control-zoom a {
            width: 36px !important;
            height: 36px !important;
            line-height: 36px !important;
            color: #008035 !important;
            font-weight: 700 !important;
            background: #fff !important;
            border-bottom-color: rgba(0, 128, 53, 0.12) !important;
        }
        .portal-unified-map .leaflet-control-zoom a:hover { background: #E3EFE6 !important; }
        .portal-unified-map .leaflet-control-attribution {
            font-size: 10px !important;
            background: rgba(255, 255, 255, 0.9) !important;
            padding: 1px 6px !important;
        }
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
            .office-grid-photo { transition: none; }
        }
    </style>
@endonce

@php
    $mapIdSuffix = $mapSuffix ?? 'main';
    $bleedMode   = $bleed ?? false;
    $isPonggok   = stripos((string) ($portal->nama_desa ?? ''), 'ponggok') !== false;
    $lat = $isPonggok ? -7.614200 : -8.352500;
    $lng = $isPonggok ? 110.635600 : 117.916500;
    $namaDesa    = $portal->nama_desa ?? 'Desa';
    $alamatPeta  = $portal->footer_alamat ?: $namaDesa;
    $latStr = number_format($lat, 6);
    $lngStr = number_format($lng, 6);
    $officePhotoUrl = asset('images/hero/kantor-desa-eksterior.jpg');

    // Luas wilayah: tampilkan hanya jika datanya ada, jangan mengisi angka pengganti
    $luasLabel      = $portal->geografis_luas ?: null;
    $captionWilayah = $luasLabel ? 'Batas wilayah, ± ' . $luasLabel : 'Batas wilayah';
    $captionKantor  = 'Lokasi kantor ' . $namaDesa;

    $batas = [
        ['Utara',   $portal->geografis_batas_utara],
        ['Selatan', $portal->geografis_batas_selatan],
        ['Timur',   $portal->geografis_batas_timur],
        ['Barat',   $portal->geografis_batas_barat],
    ];
@endphp

<div class="portal-unified-map isolate relative z-0 overflow-hidden bg-white ring-1 ring-[#008035]/15 rounded-lg {{ $bleedMode ? 'lg:h-full lg:rounded-none lg:ring-0' : 'lg:h-[512px]' }}">

    <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch lg:h-full">

        {{-- Peta --}}
        <div class="lg:col-span-8 relative min-h-[360px] sm:min-h-[440px] lg:min-h-0 bg-[#E3EFE6]">

            {{-- Pilihan tampilan peta --}}
            <div class="absolute top-3 left-3 z-[400] inline-flex items-center p-1 gap-1 rounded-lg bg-white ring-1 ring-[#008035]/15" role="group" aria-label="Tampilan peta">
                <button type="button" data-map-focus="wilayah-{{ $mapIdSuffix }}" aria-pressed="true"
                        class="px-3.5 py-2 rounded-md text-[13px] font-bold bg-[#008035] text-[#FEC700] transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C]">
                    Wilayah desa
                </button>
                <button type="button" data-map-focus="kantor-{{ $mapIdSuffix }}" aria-pressed="false"
                        class="px-3.5 py-2 rounded-md text-[13px] font-bold text-slate-700 hover:text-[#008035] hover:bg-slate-100/80 transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C]">
                    Lokasi kantor
                </button>
            </div>

            {{-- Keterangan tampilan yang sedang aktif --}}
            <p id="map-caption-{{ $mapIdSuffix }}" aria-live="polite"
               class="hidden sm:block absolute bottom-3 left-3 z-[400] px-3 py-1.5 rounded-md bg-white/95 ring-1 ring-[#008035]/15 text-xs font-semibold text-[#008035] pointer-events-none">{{ $captionWilayah }}</p>

            <div id="map-unified-{{ $mapIdSuffix }}" class="w-full h-full min-h-[360px] sm:min-h-[440px] lg:min-h-0 z-0"></div>
        </div>

        {{-- Panel kantor desa --}}
        <aside id="office-grid-panel-{{ $mapIdSuffix }}" aria-label="Kantor {{ $namaDesa }}"
               class="office-grid-panel lg:col-span-4 flex flex-col bg-[#F3F0E7] text-[#008035]">

            <div data-foto-wrap class="relative aspect-[16/10] lg:aspect-[16/7] overflow-hidden bg-[#E8E3D8]">
                <img src="{{ $officePhotoUrl }}"
                     alt="Foto kantor {{ $namaDesa }}"
                     loading="lazy"
                     onerror="this.closest('[data-foto-wrap]').classList.add('hidden')"
                     class="office-grid-photo w-full h-full object-cover">
            </div>

            <div class="flex-1 flex flex-col p-4 sm:p-5">
                <h3 class="pd-display text-xl font-bold text-[#008035] leading-snug">Kantor {{ $namaDesa }}</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $alamatPeta }}</p>

                <dl class="mt-4 border-t border-[#008035]/15 divide-y divide-[#008035]/10 text-sm">
                    <div class="py-2">
                        <dt class="text-slate-500">Luas wilayah</dt>
                        <dd class="mt-0.5 font-semibold tabular-nums">{{ $luasLabel ?: '-' }}</dd>
                    </div>
                    <div class="py-2">
                        <dt class="text-slate-500">Koordinat kantor</dt>
                        <dd class="mt-0.5 font-semibold tabular-nums">{{ $latStr }}, {{ $lngStr }}</dd>
                    </div>
                </dl>

                <div class="mt-auto pt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-2">
                    <a href="https://maps.google.com/?q={{ $lat }},{{ $lng }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-lg bg-[#006B2C] text-white text-sm font-extrabold hover:bg-[#008035] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#F3F0E7] transition-colors">
                        Buka di Google Maps
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    <button type="button" id="salin-koordinat-{{ $mapIdSuffix }}" data-koordinat="{{ $latStr }}, {{ $lngStr }}"
                            class="h-10 px-4 rounded-lg ring-1 ring-inset ring-[#008035]/25 text-sm font-bold text-[#008035] hover:bg-[#008035]/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#F3F0E7] transition-colors cursor-pointer">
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
                <dd class="mt-0.5 font-bold text-[#008035] break-words">{{ $nilai ?: '-' }}</dd>
            </div>
        @endforeach
    </dl>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof L === 'undefined') return;
    const lat = {{ $lat }};
    const lng = {{ $lng }};

    const mapEl = document.getElementById('map-unified-{{ $mapIdSuffix }}');
    if (!mapEl || mapEl._leaflet_id) return;

    const map = L.map(mapEl, { zoomControl: false, scrollWheelZoom: false }).setView([lat, lng], 14);
    L.control.zoom({ position: 'topright' }).addTo(map);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const boundaryCoords = [
        [lat + 0.0085, lng + 0.0035],
        [lat + 0.0055, lng + 0.0065],
        [lat + 0.0010, lng + 0.0045],
        [lat - 0.0045, lng + 0.0050],
        [lat - 0.0080, lng + 0.0010],
        [lat - 0.0065, lng - 0.0040],
        [lat - 0.0010, lng - 0.0055],
        [lat + 0.0045, lng - 0.0025],
    ];
    const polygon = L.polygon(boundaryCoords, {
        color: '#008035',
        weight: 2.5,
        dashArray: '6, 5',
        fillColor: '#FEC700',
        fillOpacity: 0.24,
    }).addTo(map);

    const customPin = L.divIcon({
        className: '',
        html: '<div class="portal-custom-pin"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FEC700" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>',
        iconSize: [34, 34],
        iconAnchor: [17, 17],
        popupAnchor: [0, -18],
    });
    const marker = L.marker([lat, lng], { icon: customPin }).addTo(map)
        .bindPopup('<strong>Kantor {{ e($namaDesa) }}</strong><br><span style="font-size:12px;color:#475569;">{{ e($alamatPeta) }}</span>');

    map.fitBounds(polygon.getBounds(), { padding: [24, 24] });

    const btnWilayah  = document.querySelector('[data-map-focus="wilayah-{{ $mapIdSuffix }}"]');
    const btnKantor   = document.querySelector('[data-map-focus="kantor-{{ $mapIdSuffix }}"]');
    const officePanel = document.getElementById('office-grid-panel-{{ $mapIdSuffix }}');
    const mapCaption  = document.getElementById('map-caption-{{ $mapIdSuffix }}');
    const captionWilayah = @json($captionWilayah);
    const captionKantor  = @json($captionKantor);

    const activeClasses   = ['bg-[#008035]', 'text-[#FEC700]'];
    const inactiveClasses = ['text-slate-700', 'hover:text-[#008035]', 'hover:bg-slate-100/80'];

    function setActive(aktif, pasif) {
        if (!aktif || !pasif) return;
        aktif.classList.add(...activeClasses);
        aktif.classList.remove(...inactiveClasses);
        aktif.setAttribute('aria-pressed', 'true');
        pasif.classList.remove(...activeClasses);
        pasif.classList.add(...inactiveClasses);
        pasif.setAttribute('aria-pressed', 'false');
    }

    const focusKantor = () => {
        setActive(btnKantor, btnWilayah);
        if (mapCaption) mapCaption.textContent = captionKantor;
        if (officePanel) officePanel.classList.add('is-focused');
        map.flyTo([lat, lng], 17, { duration: 0.75, easeLinearity: 0.25 });
        marker.openPopup();
    };

    const focusWilayah = () => {
        setActive(btnWilayah, btnKantor);
        if (mapCaption) mapCaption.textContent = captionWilayah;
        if (officePanel) officePanel.classList.remove('is-focused');
        map.closePopup();
        map.flyToBounds(polygon.getBounds(), { padding: [24, 24], duration: 0.6 });
    };

    if (btnWilayah && btnKantor) {
        btnWilayah.addEventListener('click', focusWilayah);
        btnKantor.addEventListener('click', focusKantor);
    }
    marker.on('click', focusKantor);

    // Salin koordinat
    const btnSalin = document.getElementById('salin-koordinat-{{ $mapIdSuffix }}');
    if (btnSalin) {
        const labelAwal = btnSalin.textContent.trim();
        btnSalin.addEventListener('click', () => {
            if (!navigator.clipboard) return;
            navigator.clipboard.writeText(btnSalin.dataset.koordinat).then(() => {
                btnSalin.textContent = 'Koordinat tersalin';
                setTimeout(() => { btnSalin.textContent = labelAwal; }, 1800);
            });
        });
    }
});
</script>