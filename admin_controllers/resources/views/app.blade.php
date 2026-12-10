<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SID PLATFORM - Portal Super Admin')</title>

    <!-- Favicons & Web Manifest Metadata -->
    <link rel="icon" type="image/png" href="{{ asset('favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="apple-mobile-web-app-title" content="SID Platform">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#07352D">

    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Tailwind CSS CDN Configured with Forest & Lime Tokens -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: {
                            DEFAULT: '#07352D',
                            dark: '#04221C',
                            light: '#0E483E',
                            surface: '#124138',
                        },
                        lime: {
                            DEFAULT: '#A5CE58',
                            hover: '#93B94C',
                            light: '#BDE077',
                            soft: '#E8F5D0',
                        },
                        bgMint: '#F0F8F5',
                        softGreen: '#DDEBDD',
                        textPrimary: '#183D35',
                        textMuted: '#52776D',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    },
                    borderRadius: {
                        'card': '16px',
                        'box': '14px',
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(7, 53, 45, 0.06), 0 2px 6px -1px rgba(7, 53, 45, 0.04)',
                        'card-hover': '0 20px 35px -5px rgba(7, 53, 45, 0.12), 0 8px 12px -3px rgba(7, 53, 45, 0.06)',
                        'glow-lime': '0 0 25px rgba(165, 206, 88, 0.35)',
                        'glow-forest': '0 10px 30px rgba(7, 53, 45, 0.25)',
                    },
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        body {
            background-color: #F0F8F5;
            color: #183D35;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Custom Scrollbar bernuansa Forest/Lime */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F0F8F5;
        }
        ::-webkit-scrollbar-thumb {
            background: #A5CE58;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #93B94C;
        }

        /* ── Bento Grid System (Forest & Lime) ── */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 18px;
            align-items: stretch;
        }
        .bento-card {
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(7, 53, 45, 0.06), 0 2px 6px -1px rgba(7, 53, 45, 0.04);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .bento-card:hover {
            box-shadow: 0 14px 28px -6px rgba(7, 53, 45, 0.11), 0 4px 10px -2px rgba(7, 53, 45, 0.05);
        }
        .bento-hero {
            background: #07352D;
            color: #ffffff;
            border: 1px solid #04221C;
            border-radius: 16px;
            padding: 24px 28px;
            box-shadow: 0 10px 30px rgba(7, 53, 45, 0.18);
            position: relative;
            overflow: hidden;
        }
        .bento-span-12 { grid-column: span 12 / span 12; }
        .bento-span-8  { grid-column: span 8 / span 8; }
        .bento-span-7  { grid-column: span 7 / span 7; }
        .bento-span-6  { grid-column: span 6 / span 6; }
        .bento-span-5  { grid-column: span 5 / span 5; }
        .bento-span-4  { grid-column: span 4 / span 4; }
        .bento-span-3  { grid-column: span 3 / span 3; }

        @media (max-width: 1100px) {
            .bento-span-8, .bento-span-7, .bento-span-6, .bento-span-5 {
                grid-column: span 12 / span 12;
            }
            .bento-span-4, .bento-span-3 {
                grid-column: span 6 / span 6;
            }
        }
        @media (max-width: 640px) {
            .bento-grid { gap: 14px; }
            .bento-span-12, .bento-span-8, .bento-span-7, .bento-span-6, .bento-span-5, .bento-span-4, .bento-span-3 {
                grid-column: span 12 / span 12;
            }
        }

        /* ── Custom Form Fields (Selaras dengan Desa Terpadu, Alpine-Safe) ── */
        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):not([type="submit"]):not([type="button"]),
        main select,
        main textarea,
        [x-show] input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):not([type="submit"]):not([type="button"]),
        [x-show] select,
        [x-show] textarea {
            border: 1.5px solid #cbd5e1 !important;
            border-radius: 11px !important;
            background-color: #f8fafc !important;
            color: #0f172a !important;
            transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
        }
        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):hover,
        main select:hover,
        main textarea:hover,
        [x-show] input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):hover,
        [x-show] select:hover,
        [x-show] textarea:hover {
            border-color: #94a3b8 !important;
        }
        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):focus,
        main select:focus,
        main textarea:focus,
        [x-show] input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):focus,
        [x-show] select:focus,
        [x-show] textarea:focus {
            background-color: #ffffff !important;
            border-color: #07352D !important;
            box-shadow: 0 0 0 3px rgba(7, 53, 45, 0.12) !important;
            outline: none !important;
        }
        main select,
        [x-show] select {
            -webkit-appearance: none;
            appearance: none;
            padding-right: 34px !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' stroke='%2307352D' stroke-width='2.2' viewBox='0 0 24 24'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 15px 15px;
            cursor: pointer;
        }
        input[type="date"] {
            font-variant-numeric: tabular-nums;
            cursor: pointer;
        }
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: .75;
            filter: hue-rotate(105deg) saturate(1.4);
        }
        input[type="checkbox"],
        input[type="radio"] {
            accent-color: #07352D;
            cursor: pointer;
        }
        .custom-ta-wrap {
            display: flex;
            flex-direction: column;
            gap: 4px;
            width: 100%;
        }
        .custom-ta-meta {
            text-align: right;
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
        }

        /* ── Table Pill Badges (Never Wrap Mid-Pill) ── */
        table td span.rounded-full,
        table td button.rounded-full,
        table th {
            white-space: nowrap;
        }

        /* ── Side Drawer Resizer Handle & Responsive Container ── */
        .fixed.inset-0.flex.justify-end > div.relative.z-10 {
            container-type: inline-size;
            container-name: drawer;
            overflow-x: hidden !important;
            box-sizing: border-box;
        }
        @container drawer (max-width: 520px) {
            .drawer-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }
            .drawer-info-grid {
                grid-template-columns: minmax(0, 1fr) !important;
            }
            .drawer-actions-bar > button {
                flex: 1 1 auto;
                justify-content: center;
            }
        }
        @container drawer (min-width: 780px) {
            .drawer-kpi-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            }
            .drawer-info-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            }
            .drawer-two-col-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }
        }
        @media (max-width: 639px) {
            .drawer-resize-handle {
                display: none !important;
            }
        }
        .drawer-resize-handle {
            position: relative;
            z-index: 20;
            width: 14px;
            margin-right: -7px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: ew-resize;
            touch-action: none;
            user-select: none;
            flex-shrink: 0;
        }
        .drawer-resize-grip {
            width: 5px;
            height: 52px;
            border-radius: 9999px;
            background: rgba(165, 206, 88, 0.85);
            border: 1px solid rgba(7, 53, 45, 0.25);
            box-shadow: 0 2px 8px rgba(7, 53, 45, 0.22);
            transition: transform .15s ease, background-color .15s ease, height .15s ease;
        }
        .drawer-resize-handle:hover .drawer-resize-grip,
        .drawer-resize-handle.is-dragging .drawer-resize-grip {
            background: #A5CE58;
            height: 72px;
            transform: scaleX(1.18);
        }

        /* ── Custom Select Option Dropdown (Alpine-Safe) ── */
        .admin-select-hidden {
            position: absolute !important;
            opacity: 0 !important;
            pointer-events: none !important;
            width: 1px !important;
            height: 1px !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .admin-select-wrap {
            position: relative;
            width: 100%;
        }
        .admin-select-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 11px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.35;
            text-align: left;
            cursor: pointer;
            transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
        }
        .admin-select-btn:hover {
            border-color: #94a3b8;
        }
        .admin-select-btn.is-open,
        .admin-select-btn:focus {
            background: #ffffff;
            border-color: #07352D;
            box-shadow: 0 0 0 3px rgba(7, 53, 45, 0.12);
            outline: none;
        }
        .admin-select-btn:disabled {
            opacity: .55;
            cursor: not-allowed;
        }
        .admin-select-popup {
            position: fixed;
            z-index: 9999;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            box-shadow: 0 18px 36px -8px rgba(7, 53, 45, 0.22), 0 4px 12px rgba(15, 23, 42, 0.08);
            padding: 6px;
            display: none;
            min-width: 190px;
        }
        .admin-select-search-wrap {
            padding: 4px 4px 6px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 4px;
        }
        .admin-select-search {
            width: 100%;
            padding: 6px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 12px;
            background: #f8fafc;
            color: #0f172a;
            outline: none;
        }
        .admin-select-search:focus {
            border-color: #07352D;
            background: #fff;
        }
        .admin-select-list {
            max-height: 240px;
            overflow-y: auto;
            overscroll-behavior: contain;
        }
        .admin-select-opt {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 7px 10px;
            border-radius: 9px;
            border: none;
            background: transparent;
            color: #1e293b;
            font-size: 12px;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
            transition: background .12s ease, color .12s ease;
        }
        .admin-select-opt:hover {
            background: #f0fdf4;
            color: #07352D;
        }
        .admin-select-opt.is-selected {
            background: #07352D;
            color: #ffffff;
            font-weight: 700;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-bgMint text-textPrimary antialiased selection:bg-lime selection:text-forest">
    @yield('content')
    @stack('scripts')
    <script>
        (function () {
            function enhanceTextarea(ta) {
                if (!ta || ta.dataset.taEnhanced === '1') return;
                ta.dataset.taEnhanced = '1';

                var wrap = document.createElement('div');
                wrap.className = 'custom-ta-wrap';
                var meta = document.createElement('div');
                meta.className = 'custom-ta-meta';

                ta.parentNode.insertBefore(wrap, ta);
                wrap.appendChild(ta);
                wrap.appendChild(meta);

                function sync() {
                    var len = (ta.value || '').length;
                    meta.textContent = len + ' karakter';
                    ta.style.overflowY = 'hidden';
                    ta.style.height = 'auto';
                    if (ta.offsetParent !== null) {
                        ta.style.height = Math.max(ta.scrollHeight, 76) + 'px';
                    }
                }
                ta._syncTa = sync;
                ta.addEventListener('input', sync);
                sync();
            }

            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('textarea').forEach(enhanceTextarea);
                var observer = new MutationObserver(function () {
                    document.querySelectorAll('textarea').forEach(function (ta) {
                        enhanceTextarea(ta);
                        if (typeof ta._syncTa === 'function') ta._syncTa();
                    });
                });
                observer.observe(document.body, { attributes: true, subtree: true, attributeFilter: ['style', 'class'] });
            });
        })();

        /* ── Custom Select Option Dropdown (Alpine x-model Compatible) ── */
        (function () {
            var activePopup = null;
            var activeBtn = null;
            var activeSelect = null;

            function ensurePopup() {
                if (activePopup) return activePopup;
                activePopup = document.createElement('div');
                activePopup.className = 'admin-select-popup';
                document.body.appendChild(activePopup);
                return activePopup;
            }

            function closePopup() {
                if (activePopup) activePopup.style.display = 'none';
                if (activeBtn) activeBtn.classList.remove('is-open');
                activeBtn = null;
                activeSelect = null;
            }

            function getSelectedText(sel) {
                if (!sel || !sel.options || sel.options.length === 0) return '-- Pilih --';
                var idx = sel.selectedIndex >= 0 ? sel.selectedIndex : 0;
                return sel.options[idx] ? sel.options[idx].textContent.trim() : '-- Pilih --';
            }

            function renderPopup(sel, btn) {
                var popup = ensurePopup();
                var opts = Array.from(sel.options || []);
                var showSearch = opts.length > 6;

                popup.innerHTML = (showSearch
                    ? '<div class="admin-select-search-wrap"><input type="text" class="admin-select-search" placeholder="Cari pilihan..."></div>'
                    : '') + '<div class="admin-select-list"></div>';

                var listEl = popup.querySelector('.admin-select-list');
                var searchEl = popup.querySelector('.admin-select-search');

                function fill(keyword) {
                    listEl.innerHTML = '';
                    var q = (keyword || '').toLowerCase().trim();
                    var visibleCount = 0;

                    opts.forEach(function (opt) {
                        if (opt.disabled && opt.value === '' && q !== '') return;
                        var label = opt.textContent.trim();
                        if (q && label.toLowerCase().indexOf(q) === -1) return;
                        visibleCount++;

                        var item = document.createElement('button');
                        item.type = 'button';
                        item.className = 'admin-select-opt' + (opt.value === sel.value ? ' is-selected' : '');
                        item.innerHTML = '<span class="truncate">' + label.replace(/</g, '&lt;') + '</span>' +
                            (opt.value === sel.value ? '<span style="color:#A5CE58;font-weight:900">&#10003;</span>' : '');
                        item.addEventListener('click', function () {
                            sel.value = opt.value;
                            sel.dispatchEvent(new Event('input', { bubbles: true }));
                            sel.dispatchEvent(new Event('change', { bubbles: true }));
                            if (typeof sel._syncCustomBtn === 'function') sel._syncCustomBtn();
                            closePopup();
                        });
                        listEl.appendChild(item);
                    });

                    if (visibleCount === 0) {
                        var empty = document.createElement('div');
                        empty.style.cssText = 'padding:10px;text-align:center;font-size:11px;color:#64748b';
                        empty.textContent = 'Tidak ada pilihan cocok';
                        listEl.appendChild(empty);
                    }
                }

                fill('');
                if (searchEl) {
                    searchEl.addEventListener('input', function () { fill(searchEl.value); });
                }

                popup.style.display = 'block';
                var rect = btn.getBoundingClientRect();
                var pw = Math.max(rect.width, 200);
                popup.style.width = pw + 'px';
                var top = rect.bottom + 6;
                var left = Math.min(rect.left, window.innerWidth - pw - 12);
                if (top + 260 > window.innerHeight && rect.top > 260) {
                    top = Math.max(12, rect.top - popup.offsetHeight - 6);
                }
                popup.style.top = top + 'px';
                popup.style.left = Math.max(12, left) + 'px';
                if (searchEl) setTimeout(function () { searchEl.focus(); }, 20);
            }

            function enhanceSelect(sel) {
                if (!sel || sel.dataset.customSelectEnhanced === '1' || sel.multiple) return;
                sel.dataset.customSelectEnhanced = '1';

                var wrap = document.createElement('div');
                wrap.className = 'admin-select-wrap';
                if (sel.className.indexOf('w-full') === -1 && sel.closest('.flex')) {
                    wrap.style.width = 'auto';
                    wrap.style.minWidth = '160px';
                }

                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'admin-select-btn';

                var labelSpan = document.createElement('span');
                labelSpan.className = 'truncate';
                var arrowSpan = document.createElement('span');
                arrowSpan.innerHTML = '<svg width="14" height="14" fill="none" stroke="#07352D" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>';
                arrowSpan.style.flexShrink = '0';

                btn.appendChild(labelSpan);
                btn.appendChild(arrowSpan);

                sel.parentNode.insertBefore(wrap, sel);
                wrap.appendChild(sel);
                wrap.appendChild(btn);
                sel.classList.add('admin-select-hidden');

                function syncBtn() {
                    labelSpan.textContent = getSelectedText(sel);
                    btn.disabled = !!sel.disabled;
                }
                sel._syncCustomBtn = syncBtn;

                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (sel.disabled) return;
                    if (activeSelect === sel && activePopup && activePopup.style.display === 'block') {
                        closePopup();
                        return;
                    }
                    closePopup();
                    activeSelect = sel;
                    activeBtn = btn;
                    btn.classList.add('is-open');
                    renderPopup(sel, btn);
                });

                sel.addEventListener('change', syncBtn);
                sel.addEventListener('input', syncBtn);

                var optObserver = new MutationObserver(syncBtn);
                optObserver.observe(sel, { childList: true, subtree: true, attributes: true });
                setInterval(syncBtn, 400);
                syncBtn();
            }

            document.addEventListener('click', function (e) {
                if (activePopup && !activePopup.contains(e.target) && (!activeBtn || !activeBtn.contains(e.target))) {
                    closePopup();
                }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closePopup();
            });
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('select').forEach(enhanceSelect);
                initResizableDrawers();
            });

            function initResizableDrawers() {
                document.querySelectorAll('.fixed.inset-0.flex.justify-end > div.relative.z-10').forEach(function (panel) {
                    if (panel.dataset.resizeAttached) return;
                    panel.dataset.resizeAttached = '1';

                    var handle = document.createElement('div');
                    handle.className = 'drawer-resize-handle';
                    handle.title = 'Seret untuk memperbesar/memperkecil (klik 2x untuk reset)';
                    handle.innerHTML = '<div class="drawer-resize-grip"></div>';
                    panel.parentElement.insertBefore(handle, panel);

                    function syncHandleVisibility() {
                        var hidden = panel.style.display === 'none' || window.getComputedStyle(panel).display === 'none';
                        handle.style.display = hidden ? 'none' : 'flex';
                    }
                    var visObs = new MutationObserver(syncHandleVisibility);
                    visObs.observe(panel, { attributes: true, attributeFilter: ['style', 'class'] });
                    syncHandleVisibility();

                    var dragging = false;
                    var startX = 0;
                    var startWidth = 0;

                    function startDrag(clientX) {
                        dragging = true;
                        startX = clientX;
                        startWidth = panel.getBoundingClientRect().width;
                        handle.classList.add('is-dragging');
                        document.body.style.userSelect = 'none';
                        document.body.style.cursor = 'ew-resize';
                    }

                    function onMove(clientX) {
                        if (!dragging) return;
                        var nextWidth = startWidth + (startX - clientX);
                        var minW = Math.min(420, Math.max(300, window.innerWidth - 28));
                        var maxW = Math.max(minW, Math.min(1120, Math.floor(window.innerWidth * 0.90)));
                        nextWidth = Math.max(minW, Math.min(maxW, nextWidth));
                        panel.style.maxWidth = 'none';
                        panel.style.width = nextWidth + 'px';
                    }

                    function stopDrag() {
                        if (!dragging) return;
                        dragging = false;
                        handle.classList.remove('is-dragging');
                        document.body.style.userSelect = '';
                        document.body.style.cursor = '';
                    }

                    handle.addEventListener('mousedown', function (e) {
                        e.preventDefault();
                        startDrag(e.clientX);
                    });
                    window.addEventListener('mousemove', function (e) {
                        onMove(e.clientX);
                    });
                    window.addEventListener('mouseup', stopDrag);

                    handle.addEventListener('touchstart', function (e) {
                        if (e.touches && e.touches[0]) {
                            startDrag(e.touches[0].clientX);
                        }
                    }, { passive: true });
                    window.addEventListener('touchmove', function (e) {
                        if (dragging && e.touches && e.touches[0]) {
                            onMove(e.touches[0].clientX);
                        }
                    }, { passive: true });
                    window.addEventListener('touchend', stopDrag);

                    handle.addEventListener('dblclick', function () {
                        panel.style.width = '';
                        panel.style.maxWidth = '';
                    });
                });
            }
        })();
    </script>
</body>
</html>
