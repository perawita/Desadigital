import {
    Map as MapLibreMap,
    Marker as MapLibreMarker,
    NavigationControl,
    AttributionControl,
} from 'maplibre-gl';
import 'maplibre-gl/dist/maplibre-gl.css';

const SPEED_MULTIPLIER = {
    lambat: 1.45,
    normal: 1.0,
    cepat: 0.62,
};

function isWebGLSupported() {
    try {
        const canvas = document.createElement('canvas');
        return !!(
            window.WebGLRenderingContext &&
            (canvas.getContext('webgl2') || canvas.getContext('webgl') || canvas.getContext('experimental-webgl'))
        );
    } catch (_) {
        return false;
    }
}

function createPinElement(label) {
    const wrap = document.createElement('div');
    wrap.className = 'csm-pin-wrap';
    wrap.setAttribute('role', 'img');
    wrap.setAttribute('aria-label', label);

    wrap.innerHTML = `
        <span class="csm-pin-radar" aria-hidden="true"></span>
        <div class="csm-pin-badge">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#052E16" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>
        </div>
        <span class="csm-pin-stem" aria-hidden="true"></span>
    `;
    return wrap;
}

function buildSatelliteStyle(lat, lng) {
    const boundaryRing = [
        [lng + 0.0035, lat + 0.0085],
        [lng + 0.0065, lat + 0.0055],
        [lng + 0.0045, lat + 0.0010],
        [lng + 0.0050, lat - 0.0045],
        [lng + 0.0010, lat - 0.0080],
        [lng - 0.0040, lat - 0.0065],
        [lng - 0.0055, lat - 0.0010],
        [lng - 0.0025, lat + 0.0045],
        [lng + 0.0035, lat + 0.0085],
    ];

    return {
        version: 8,
        projection: { type: 'globe' },
        sources: {
            'esri-satellite': {
                type: 'raster',
                tiles: [
                    'https://mt0.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
                    'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
                    'https://mt2.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
                    'https://mt3.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
                ],
                tileSize: 256,
                maxzoom: 20,
                attribution: 'Imagery &copy; Google',
            },
            'desa-boundary': {
                type: 'geojson',
                data: {
                    type: 'Feature',
                    geometry: {
                        type: 'Polygon',
                        coordinates: [boundaryRing],
                    },
                },
            },
        },
        layers: [
            {
                id: 'space-bg',
                type: 'background',
                paint: {
                    'background-color': '#03120b',
                },
            },
            {
                id: 'esri-satellite-layer',
                type: 'raster',
                source: 'esri-satellite',
                paint: {
                    'raster-saturation': 0.08,
                    'raster-contrast': 0.04,
                },
            },
            {
                id: 'desa-boundary-fill',
                type: 'fill',
                source: 'desa-boundary',
                minzoom: 11.5,
                paint: {
                    'fill-color': '#FEC700',
                    'fill-opacity': 0.16,
                },
            },
            {
                id: 'desa-boundary-line',
                type: 'line',
                source: 'desa-boundary',
                minzoom: 11.5,
                paint: {
                    'line-color': '#FEC700',
                    'line-width': 2.5,
                    'line-dasharray': [3, 2],
                },
            },
        ],
    };
}

function initLeafletFallback(mapEl, config, callbacks) {
    if (typeof window.L === 'undefined' || mapEl._leaflet_id) return false;

    const { lat, lng, nama, alamat } = config;
    mapEl.innerHTML = '';

    const lMap = window.L.map(mapEl, { zoomControl: false, scrollWheelZoom: false }).setView([lat, lng], 15);
    window.L.control.zoom({ position: 'topright' }).addTo(lMap);
    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap',
    }).addTo(lMap);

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
    const polygon = window.L.polygon(boundaryCoords, {
        color: '#008035',
        weight: 2.5,
        dashArray: '6, 5',
        fillColor: '#FEC700',
        fillOpacity: 0.22,
    }).addTo(lMap);

    const customPin = window.L.divIcon({
        className: '',
        html: '<div class="portal-custom-pin"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FEC700" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>',
        iconSize: [34, 34],
        iconAnchor: [17, 17],
        popupAnchor: [0, -18],
    });
    const marker = window.L.marker([lat, lng], { icon: customPin }).addTo(lMap)
        .bindPopup(`<strong>${nama}</strong><br><span style="font-size:12px;color:#475569;">${alamat}</span>`);

    callbacks.setStatus?.('Mode Peta Standar (OpenStreetMap)');
    callbacks.onShowFinalCard?.();

    return {
        mode: 'leaflet',
        focusKantor: () => {
            lMap.flyTo([lat, lng], 17, { duration: 0.75 });
            marker.openPopup();
        },
        focusWilayah: () => {
            lMap.closePopup();
            lMap.flyToBounds(polygon.getBounds(), { padding: [24, 24], duration: 0.65 });
        },
        replay: null,
    };
}

export function mountCinematicSatelliteMap(rootEl) {
    if (!rootEl || rootEl.dataset.csmMounted === '1') return;
    rootEl.dataset.csmMounted = '1';

    const suffix = rootEl.dataset.mapSuffix || 'main';
    const lat = parseFloat(rootEl.dataset.lat || '-8.1813375');
    const lng = parseFloat(rootEl.dataset.lng || '117.7172656');
    const nama = rootEl.dataset.nama || 'Kantor Desa Karombo';
    const alamat = rootEl.dataset.alamat || 'RP98+FW6, Persiapan Karombo, Kec. Pekat, Kabupaten Dompu, Nusa Tenggara Bar. 84261';
    const animEnabled = rootEl.dataset.animasiAktif !== '0';
    const speedKey = rootEl.dataset.kecepatan || 'normal';
    const speedFactor = SPEED_MULTIPLIER[speedKey] || 1.0;

    const mapEl = document.getElementById(`map-unified-${suffix}`);
    const statusPill = document.getElementById(`map-scene-status-${suffix}`);
    const infoCard = document.getElementById(`map-office-overlay-${suffix}`);
    const btnWilayah = document.querySelector(`[data-map-focus="wilayah-${suffix}"]`);
    const btnKantor = document.querySelector(`[data-map-focus="kantor-${suffix}"]`);
    const btnLihatLokasi = document.getElementById(`btn-lihat-lokasi-${suffix}`);
    const officePanel = document.getElementById(`office-grid-panel-${suffix}`);
    const mapCaption = document.getElementById(`map-caption-${suffix}`);
    const btnSalin = document.getElementById(`salin-koordinat-${suffix}`);

    if (!mapEl) return;

    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const shouldAnimate = animEnabled && !reducedMotion;

    const setStatus = (text) => {
        if (statusPill && text) statusPill.textContent = text;
    };

    const showFinalCard = () => {
        if (infoCard) {
            infoCard.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');
            infoCard.classList.add('opacity-100', 'translate-y-0');
        }
    };

    const hideFinalCard = () => {
        if (infoCard) {
            infoCard.classList.add('opacity-0', 'translate-y-4', 'pointer-events-none');
            infoCard.classList.remove('opacity-100', 'translate-y-0');
        }
    };

    const activeClasses = ['bg-[#008035]', 'text-[#FEC700]'];
    const inactiveClasses = ['text-slate-700', 'hover:text-[#008035]', 'hover:bg-slate-100/80'];
    const setTabActive = (aktif, pasif) => {
        if (!aktif || !pasif) return;
        aktif.classList.add(...activeClasses);
        aktif.classList.remove(...inactiveClasses);
        aktif.setAttribute('aria-pressed', 'true');
        pasif.classList.remove(...activeClasses);
        pasif.classList.add(...inactiveClasses);
        pasif.setAttribute('aria-pressed', 'false');
    };

    let controller = null;

    const switchToFallback = () => {
        if (controller?.mode === 'leaflet') return;
        controller = initLeafletFallback(
            mapEl,
            { lat, lng, nama, alamat },
            { setStatus, onShowFinalCard: showFinalCard }
        );
    };

    if (!isWebGLSupported()) {
        switchToFallback();
    } else {
        try {
            const initialCenter = shouldAnimate ? [108.0, -2.0] : [lng, lat];
            const initialZoom = shouldAnimate ? 1.55 : 16.5;
            const initialPitch = shouldAnimate ? 0 : 46;

            const map = new MapLibreMap({
                container: mapEl,
                style: buildSatelliteStyle(lat, lng),
                center: initialCenter,
                zoom: initialZoom,
                pitch: initialPitch,
                bearing: 0,
                interactive: true,
                scrollZoom: false,
                attributionControl: false,
            });

            map.addControl(new NavigationControl({ showCompass: true, visualizePitch: true }), 'top-right');
            map.addControl(new AttributionControl({ compact: true }), 'bottom-right');

            let tileLoadedCount = 0;
            let tileErrorCount = 0;
            let hasFallenBack = false;

            map.on('sourcedata', (e) => {
                if (e.sourceId === 'esri-satellite' && e.isSourceLoaded) {
                    tileLoadedCount++;
                }
            });

            map.on('error', (err) => {
                const msg = String(err?.error?.message || err?.message || '');
                if (msg.includes('esri-satellite') || err?.sourceId === 'esri-satellite') {
                    tileErrorCount++;
                    if (tileErrorCount >= 4 && tileLoadedCount === 0 && !hasFallenBack) {
                        hasFallenBack = true;
                        try { map.remove(); } catch (_) {}
                        switchToFallback();
                    }
                }
            });

            const latInput = document.getElementById('wy-lokasi-lat');
            const lngInput = document.getElementById('wy-lokasi-lng');
            const isEditorMode = !!(latInput && lngInput);

            const markerEl = createPinElement(nama);
            const marker = new MapLibreMarker({
                element: markerEl,
                anchor: 'bottom',
                draggable: isEditorMode,
            }).setLngLat([lng, lat]);
            let markerAdded = false;

            if (isEditorMode) {
                const syncCoordsToInputs = (newLngLat) => {
                    latInput.value = newLngLat.lat.toFixed(7);
                    lngInput.value = newLngLat.lng.toFixed(7);
                    latInput.dispatchEvent(new Event('input', { bubbles: true }));
                };
                marker.on('dragend', () => syncCoordsToInputs(marker.getLngLat()));
                map.on('click', (e) => {
                    marker.setLngLat(e.lngLat);
                    if (!markerAdded) {
                        marker.addTo(map);
                        markerAdded = true;
                    }
                    syncCoordsToInputs(e.lngLat);
                });
                const syncInputsToMap = () => {
                    const nLat = parseFloat(String(latInput.value).replace(',', '.'));
                    const nLng = parseFloat(String(lngInput.value).replace(',', '.'));
                    if (Number.isFinite(nLat) && Number.isFinite(nLng) && nLat >= -90 && nLat <= 90 && nLng >= -180 && nLng <= 180) {
                        marker.setLngLat([nLng, nLat]);
                        map.easeTo({ center: [nLng, nLat], duration: 450 });
                    }
                };
                latInput.addEventListener('change', syncInputsToMap);
                lngInput.addEventListener('change', syncInputsToMap);
            }

            const dropPin = () => {
                if (!markerAdded) {
                    marker.addTo(map);
                    markerAdded = true;
                }
                requestAnimationFrame(() => {
                    markerEl.classList.add('is-dropped');
                });
            };

            let animAbortToken = 0;
            let hasPlayedOnce = false;

            const sleep = (ms, token) =>
                new Promise((resolve) => {
                    const id = setTimeout(() => resolve(token === animAbortToken), ms);
                    if (token !== animAbortToken) {
                        clearTimeout(id);
                        resolve(false);
                    }
                });

            const flyScene = (opts, token) =>
                new Promise((resolve) => {
                    if (token !== animAbortToken) return resolve(false);
                    let settled = false;
                    const done = () => {
                        if (settled) return;
                        settled = true;
                        map.off('moveend', onEnd);
                        resolve(token === animAbortToken);
                    };
                    const onEnd = () => done();
                    map.on('moveend', onEnd);
                    map.flyTo({ essential: true, ...opts });
                    setTimeout(done, (opts.duration || 1400) + 450);
                });

            const runCinematicSequence = async () => {
                const token = ++animAbortToken;
                hasPlayedOnce = true;
                hideFinalCard();

                if (!shouldAnimate) {
                    map.jumpTo({ center: [lng, lat], zoom: 16.5, pitch: 46, bearing: 0 });
                    setStatus(`Satelit Aktif · ${nama}`);
                    dropPin();
                    showFinalCard();
                    return;
                }

                // Scene 1: Bumi / Peta Geografis dari Atas
                map.jumpTo({ center: [108.0, -2.0], zoom: 1.55, pitch: 0, bearing: 0 });
                setStatus('Scene 1 · Perspektif Bumi dari Atas');
                if (!(await sleep(Math.round(550 * speedFactor), token))) return;

                // Scene 2: Zoom Menuju Indonesia
                setStatus('Scene 2 · Mengarah ke Kepulauan Indonesia');
                if (!(await flyScene({
                    center: [114.2, -3.4],
                    zoom: 4.35,
                    pitch: 18,
                    bearing: -8,
                    duration: Math.round(1500 * speedFactor),
                    curve: 1.35,
                }, token))) return;

                // Scene 3: Mendekati Pulau Lombok & Nusa Tenggara
                setStatus('Scene 3 · Mendekati Pulau Lombok & NTB');
                if (!(await flyScene({
                    center: [116.35, -8.58],
                    zoom: 8.15,
                    pitch: 32,
                    bearing: 12,
                    duration: Math.round(1550 * speedFactor),
                    curve: 1.25,
                }, token))) return;

                // Scene 4: Memperbesar Wilayah Desa Karombo
                setStatus(`Scene 4 · Memperbesar Wilayah Desa`);
                if (!(await flyScene({
                    center: [lng, lat],
                    zoom: 13.7,
                    pitch: 42,
                    bearing: 16,
                    duration: Math.round(1650 * speedFactor),
                    curve: 1.25,
                }, token))) return;

                // Scene 5: Berhenti Tepat pada Titik Koordinat Kantor Desa Karombo
                setStatus(`Scene 5 · Lokasi ${nama}`);
                if (!(await flyScene({
                    center: [lng, lat],
                    zoom: 16.8,
                    pitch: 48,
                    bearing: 0,
                    duration: Math.round(1450 * speedFactor),
                    curve: 1.15,
                }, token))) return;

                // Scene 6: Animasi Pin Lokasi Muncul
                setStatus(`Lokasi Terdeteksi · ${nama}`);
                dropPin();
                if (!(await sleep(360, token))) return;

                // Scene 7: Tampilkan Kartu Informasi Kantor Desa
                setTabActive(btnKantor, btnWilayah);
                if (officePanel) officePanel.classList.add('is-focused');
                if (mapCaption) mapCaption.textContent = `Lokasi ${nama}`;
                showFinalCard();
            };

            // Jika pengguna menggeser peta secara manual saat animasi berlangsung, hentikan flight & tampilkan pin/kartu langsung
            map.on('dragstart', () => {
                if (animAbortToken > 0 && !infoCard?.classList.contains('opacity-100')) {
                    animAbortToken++;
                    dropPin();
                    showFinalCard();
                }
            });

            let styleReady = false;
            let inView = false;

            const tryAutoStart = () => {
                if (hasPlayedOnce) return;
                if (!shouldAnimate) {
                    if (styleReady) runCinematicSequence();
                    return;
                }
                if (styleReady && inView) {
                    runCinematicSequence();
                }
            };

            const markStyleReady = () => {
                if (styleReady) return;
                styleReady = true;
                tryAutoStart();
            };

            map.once('styledata', () => {
                try { map.resize(); } catch (_) {}
                markStyleReady();
            });
            map.once('load', () => {
                try { map.resize(); } catch (_) {}
                markStyleReady();
            });
            setTimeout(markStyleReady, 450);

            const isCurrentlyVisible = () => {
                const rect = rootEl.getBoundingClientRect();
                const vh = window.innerHeight || document.documentElement.clientHeight;
                return rect.top < vh * 0.92 && rect.bottom > 40;
            };

            const triggerInView = () => {
                if (inView) return;
                inView = true;
                tryAutoStart();
            };

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(
                    (entries) => {
                        if (entries.some((entry) => entry.isIntersecting)) {
                            observer.disconnect();
                            triggerInView();
                        }
                    },
                    { threshold: 0.05, rootMargin: '80px 0px' }
                );
                observer.observe(rootEl);
                const onScrollCheck = () => {
                    if (isCurrentlyVisible()) {
                        window.removeEventListener('scroll', onScrollCheck);
                        observer.disconnect();
                        triggerInView();
                    }
                };
                window.addEventListener('scroll', onScrollCheck, { passive: true });
                if (isCurrentlyVisible()) {
                    window.removeEventListener('scroll', onScrollCheck);
                    observer.disconnect();
                    triggerInView();
                }
            } else {
                triggerInView();
            }

            controller = {
                mode: 'maplibre',
                focusKantor: () => {
                    animAbortToken++;
                    dropPin();
                    showFinalCard();
                    map.flyTo({ center: [lng, lat], zoom: 17.0, pitch: 48, bearing: 0, duration: 900, essential: true });
                },
                focusWilayah: () => {
                    animAbortToken++;
                    map.flyTo({ center: [lng, lat], zoom: 14.0, pitch: 35, bearing: 10, duration: 900, essential: true });
                },
            };
        } catch (_) {
            switchToFallback();
        }
    }

    if (btnWilayah && btnKantor) {
        btnWilayah.addEventListener('click', () => {
            setTabActive(btnWilayah, btnKantor);
            if (officePanel) officePanel.classList.remove('is-focused');
            if (mapCaption) mapCaption.textContent = rootEl.dataset.captionWilayah || 'Batas wilayah desa';
            controller?.focusWilayah?.();
        });
        btnKantor.addEventListener('click', () => {
            setTabActive(btnKantor, btnWilayah);
            if (officePanel) officePanel.classList.add('is-focused');
            if (mapCaption) mapCaption.textContent = rootEl.dataset.captionKantor || `Lokasi ${nama}`;
            controller?.focusKantor?.();
        });
    }

    btnLihatLokasi?.addEventListener('click', () => {
        setTabActive(btnKantor, btnWilayah);
        if (officePanel) officePanel.classList.add('is-focused');
        controller?.focusKantor?.();
    });

    if (btnSalin) {
        const labelAwal = btnSalin.textContent.trim();
        btnSalin.addEventListener('click', () => {
            if (!navigator.clipboard) return;
            navigator.clipboard.writeText(btnSalin.dataset.koordinat || `${lat}, ${lng}`).then(() => {
                btnSalin.textContent = 'Koordinat tersalin';
                setTimeout(() => { btnSalin.textContent = labelAwal; }, 1800);
            });
        });
    }
}

function mountAllCinematicMaps() {
    document.querySelectorAll('[data-cinematic-map]').forEach((el) => mountCinematicSatelliteMap(el));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountAllCinematicMaps);
} else {
    mountAllCinematicMaps();
}
