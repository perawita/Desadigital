{{-- Peta Lokasi Kantor Desa & Wilayah Desa (Leaflet + OpenStreetMap) --}}
@once
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
@endonce

@php
    $mapIdSuffix = $mapSuffix ?? 'main';
    $lat = -8.352500;
    $lng = 117.916500;
    $alamatPeta = $portal->footer_alamat ?: 'Desa Karombo, Kecamatan Pekat, Kabupaten Dompu - NTB';
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mt-6">
    {{-- Kiri: Lokasi Kantor Desa --}}
    <div class="lg:col-span-4 relative rounded-xl overflow-hidden border border-slate-300 bg-slate-100 shadow-sm h-72">
        <div class="absolute top-2.5 left-2.5 z-[400] bg-green-700 text-white text-xs font-bold uppercase tracking-wide px-3 py-1.5 rounded shadow">
            Lokasi Kantor Desa
        </div>
        <div id="map-kantor-{{ $mapIdSuffix }}" class="w-full h-full z-0"></div>
    </div>

    {{-- Kanan: Wilayah Desa (Info Koordinat + Peta Poligon) --}}
    <div class="lg:col-span-8 rounded-xl overflow-hidden border border-slate-300 bg-white shadow-sm grid grid-cols-1 md:grid-cols-12 h-auto md:h-72">
        <div class="md:col-span-5 relative p-5 pt-14 flex flex-col justify-center bg-white border-b md:border-b-0 md:border-r border-slate-200">
            <div class="absolute top-2.5 left-2.5 bg-green-700 text-white text-xs font-bold uppercase tracking-wide px-3 py-1.5 rounded shadow">
                Wilayah Desa
            </div>
            <div class="space-y-1.5 text-xs sm:text-sm text-slate-700">
                <div class="grid grid-cols-3 gap-1">
                    <span class="font-medium text-slate-500">Latitude</span>
                    <span class="col-span-2 font-mono text-slate-900">: {{ number_format($lat, 6) }}</span>
                </div>
                <div class="grid grid-cols-3 gap-1">
                    <span class="font-medium text-slate-500">Longitude</span>
                    <span class="col-span-2 font-mono text-slate-900">: {{ number_format($lng, 6) }}</span>
                </div>
                <p class="pt-2 text-slate-700 leading-relaxed">{{ $alamatPeta }}</p>
                <div class="pt-2">
                    <a href="https://www.openstreetmap.org/?mlat={{ $lat }}&mlon={{ $lng }}#map=15/{{ $lat }}/{{ $lng }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1 text-green-700 hover:text-green-900 font-semibold text-xs sm:text-sm underline underline-offset-4">
                        <span>Buka Peta</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>
        </div>
        <div class="md:col-span-7 relative h-64 md:h-full bg-slate-100">
            <div id="map-wilayah-{{ $mapIdSuffix }}" class="w-full h-full z-0"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof L === 'undefined') return;
    const lat = {{ $lat }};
    const lng = {{ $lng }};

    const kantorEl = document.getElementById('map-kantor-{{ $mapIdSuffix }}');
    if (kantorEl && !kantorEl._leaflet_id) {
        const mapKantor = L.map(kantorEl, { zoomControl: false }).setView([lat, lng], 15);
        L.control.zoom({ position: 'topright' }).addTo(mapKantor);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(mapKantor);
        L.marker([lat, lng]).addTo(mapKantor)
            .bindPopup('<strong>Kantor {{ e($portal->nama_desa ?? "Desa Karombo") }}</strong>');
    }

    const wilayahEl = document.getElementById('map-wilayah-{{ $mapIdSuffix }}');
    if (wilayahEl && !wilayahEl._leaflet_id) {
        const mapWilayah = L.map(wilayahEl, { zoomControl: false }).setView([lat, lng], 14);
        L.control.zoom({ position: 'topright' }).addTo(mapWilayah);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(mapWilayah);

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
            color: '#dc2626',
            weight: 2,
            fillColor: '#3b82f6',
            fillOpacity: 0.32,
        }).addTo(mapWilayah);
        mapWilayah.fitBounds(polygon.getBounds(), { padding: [16, 16] });
    }
});
</script>
