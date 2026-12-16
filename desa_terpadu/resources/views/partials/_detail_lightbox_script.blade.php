<script>
    (function () {
        /* Copy / Share URL button */
        document.querySelectorAll('[data-share-url]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const url = btn.dataset.shareUrl || window.location.href;
                const title = btn.dataset.shareTitle || document.title;
                if (navigator.share) {
                    try { await navigator.share({ title, url }); return; } catch (_) {}
                }
                try {
                    await navigator.clipboard.writeText(url);
                    const lbl = btn.querySelector('[data-share-label]');
                    if (lbl) {
                        const prev = lbl.textContent;
                        lbl.textContent = 'Tautan Tersalin!';
                        setTimeout(() => { lbl.textContent = prev; }, 2200);
                    }
                } catch (_) {}
            });
        });

        /* Deskripsi panjang: potong lalu buka dengan tombol */
        const isi = document.getElementById('deskripsi-isi');
        const tDesk = document.getElementById('deskripsi-toggle');
        if (isi && tDesk && isi.dataset.panjang === '1') {
            isi.classList.add('pd-clamp');
            tDesk.hidden = false;
            tDesk.addEventListener('click', () => {
                const buka = isi.classList.toggle('pd-clamp') === false;
                tDesk.setAttribute('aria-expanded', buka ? 'true' : 'false');
                tDesk.textContent = buka ? 'Tampilkan lebih sedikit' : 'Baca selengkapnya';
                if (!buka) isi.scrollIntoView({ block: 'nearest' });
            });
        }

        /* Daftar yang panjang: tampilkan sebagian dulu */
        function batasi(itemSel, tombolId, batas, satuan) {
            const items = Array.from(document.querySelectorAll(itemSel));
            const tombol = document.getElementById(tombolId);
            if (!tombol || items.length <= batas) return;
            const sisa = items.length - batas;
            let terbuka = false;
            function render() {
                items.forEach((el, i) => el.classList.toggle('hidden', !terbuka && i >= batas));
                tombol.textContent = terbuka ? 'Tampilkan lebih sedikit' : 'Tampilkan ' + sisa + ' ' + satuan + ' lainnya';
                tombol.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
            }
            tombol.hidden = false;
            tombol.addEventListener('click', () => { terbuka = !terbuka; render(); });
            render();
        }
        batasi('[data-produk]', 'produk-toggle', 10, 'produk');
        batasi('[data-foto-item]', 'galeri-toggle', 9, 'foto');

        /* Lightbox galeri */
        const dlg = document.getElementById('lightbox');
        if (!dlg || typeof dlg.showModal !== 'function') return;
        const gridLinks = Array.from(document.querySelectorAll('#galeri-grid [data-foto]'));
        const allTriggers = Array.from(document.querySelectorAll('[data-foto]'));
        const links = gridLinks.length ? gridLinks : allTriggers;
        const img = document.getElementById('lb-img');
        const cap = document.getElementById('lb-caption');
        const cnt = document.getElementById('lb-counter');
        if (!links.length || !img) return;
        let cur = 0;

        function tampil(i) {
            cur = (i + links.length) % links.length;
            const a = links[cur];
            img.src = a.getAttribute('href');
            img.alt = a.dataset.caption || '';
            if (cap) cap.textContent = a.dataset.caption || '';
            if (cnt) cnt.textContent = (cur + 1) + ' / ' + links.length;
        }
        allTriggers.forEach((a) => a.addEventListener('click', (e) => {
            e.preventDefault();
            const idx = parseInt(a.dataset.index || '0', 10);
            tampil(Number.isNaN(idx) ? 0 : idx);
            dlg.showModal();
        }));
        const closeBtn = document.getElementById('lb-close');
        const prevBtn = document.getElementById('lb-prev');
        const nextBtn = document.getElementById('lb-next');
        if (closeBtn) closeBtn.addEventListener('click', () => dlg.close());
        if (prevBtn) prevBtn.addEventListener('click', () => tampil(cur - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => tampil(cur + 1));
        dlg.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') tampil(cur - 1);
            if (e.key === 'ArrowRight') tampil(cur + 1);
        });
        dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
        let x0 = null;
        dlg.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
        dlg.addEventListener('touchend', (e) => {
            if (x0 === null) return;
            const dx = e.changedTouches[0].clientX - x0;
            if (Math.abs(dx) > 50) tampil(cur + (dx < 0 ? 1 : -1));
            x0 = null;
        });
    })();
</script>
