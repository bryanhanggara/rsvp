<div id="modal-bg" class="modal-bg" onclick="if(event.target===this)closeRsvpModal()">
    <div id="modal-box" class="modal"></div>
</div>

<script>
(function () {
    const THEME_KEY = 'pkse_rsvp_theme';
    function skyToggleInner() {
        return '<svg class="sky-stars" viewBox="0 0 20 16" aria-hidden="true"><circle cx="4" cy="4" r="1.4"/><circle cx="12" cy="3" r="1"/><circle cx="8" cy="10" r="1.2"/></svg>'
            + '<span class="sky-orb" aria-hidden="true"></span>'
            + '<svg class="sky-cloud" viewBox="0 0 32 18" aria-hidden="true"><path d="M7 17h18a5.5 5.5 0 0 0 .7-10.9A7 7 0 0 0 12.6 4.4 5.5 5.5 0 0 0 7 17Z"/></svg>';
    }
    window.applyRsvpTheme = function (t) {
        document.documentElement.dataset.theme = t;
        document.querySelectorAll('.sky-toggle').forEach(function (el) {
            el.innerHTML = skyToggleInner();
            el.title = t === 'dark' ? 'Beralih ke mode terang' : 'Beralih ke mode gelap';
        });
    };
    window.toggleRsvpTheme = function () {
        const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem(THEME_KEY, next); } catch (e) {}
        window.applyRsvpTheme(next);
        window.dispatchEvent(new CustomEvent('rsvp-theme-change', { detail: next }));
    };
    window.toggleRsvpSb = function (open) {
        const sb = document.getElementById('sidebar');
        const ov = document.getElementById('sb-overlay');
        if (sb) sb.classList.toggle('open', open);
        if (ov) ov.classList.toggle('open', open);
    };
    window.openRsvpModal = function (html, wide) {
        const box = document.getElementById('modal-box');
        const bg = document.getElementById('modal-bg');
        if (!box || !bg) return;
        box.className = wide ? 'modal wide' : 'modal';
        box.innerHTML = html;
        bg.classList.add('open');
    };
    window.closeRsvpModal = function () {
        const bg = document.getElementById('modal-bg');
        if (bg) bg.classList.remove('open');
    };
    window.openLightbox = function (src, title) {
        const safeTitle = String(title || 'Bukti RSVP').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
        window.openRsvpModal(
            '<div class="modal-head"><h3>' + safeTitle + '</h3>'
            + '<button type="button" class="btn btn-ghost btn-icon" onclick="closeRsvpModal()" aria-label="Tutup">'
            + '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>'
            + '</button></div>'
            + '<img class="lightbox-img" src="' + src + '" alt="' + safeTitle + '">',
            true
        );
    };
    window.openConfirmForm = function (formId, title, message, btnLabel) {
        window.openRsvpModal(
            '<div class="modal-head"><h3>' + title + '</h3>'
            + '<button type="button" class="btn btn-ghost btn-icon" onclick="closeRsvpModal()" aria-label="Tutup">'
            + '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>'
            + '</button></div>'
            + '<p class="secondary" style="font-size:13.5px">' + message + '</p>'
            + '<div class="modal-foot">'
            + '<button type="button" class="btn btn-ghost" onclick="closeRsvpModal()">Batal</button>'
            + '<button type="button" class="btn btn-danger" id="cf-submit-btn">' + btnLabel + '</button>'
            + '</div>',
            false
        );
        document.getElementById('cf-submit-btn').onclick = function () {
            const f = document.getElementById(formId);
            if (f) f.submit();
        };
    };
    window.openGuideModal = function () {
        window.openRsvpModal(
            '<div class="modal-head"><h3>Cara absen</h3>'
            + '<button type="button" class="btn btn-ghost btn-icon" onclick="closeRsvpModal()" aria-label="Tutup">'
            + '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>'
            + '</button></div>'
            + '<div class="guide-mascot-banner">'
            + '<svg viewBox="0 0 120 120" aria-hidden="true"><use href="#mascot-beswan"/></svg>'
            + '<div><strong>Halo Beswan!</strong><span>Cuma 3 langkah singkat buat kirim bukti kehadiran kamu.</span></div>'
            + '</div>'
            + '<div style="display:flex;flex-direction:column;gap:12px">'
            + '<div class="guide-step"><span class="ico-badge ib-navy"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M8 3.2v3.3M16 3.2v3.3M3.5 9.5h17"/></svg></span><div><strong>1. Pilih acara</strong><span>Ketuk acara yang ingin kamu absen dari Daftar Acara.</span></div></div>'
            + '<div class="guide-step"><span class="ico-badge ib-cyan"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M4 8.5A2 2 0 0 1 6 6.5h2.2l1.3-2h5l1.3 2H18a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"/><circle cx="12" cy="13" r="3.3"/></svg></span><div><strong>2. Upload foto bukti</strong><span>Unggah foto selfie atau dokumentasi hadir (JPG/PNG).</span></div></div>'
            + '<div class="guide-step"><span class="ico-badge ib-ok"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><circle cx="12" cy="12" r="8.5"/><path d="m8.3 12.2 2.6 2.6 4.9-5.1"/></svg></span><div><strong>3. Poin otomatis masuk</strong><span>Setelah diverifikasi admin, poin langsung masuk ke rekap.</span></div></div>'
            + '</div>'
            + '<div class="modal-foot"><button type="button" class="btn btn-primary btn-sm" onclick="closeRsvpModal()">Mengerti</button></div>',
            false
        );
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') window.closeRsvpModal();
    });

    function initSeeMore() {
        var containers = document.querySelectorAll('[data-see-more]');
        if (!containers.length) return;
        var isMobile = window.innerWidth <= 640;

        containers.forEach(function (el) {
            if (el.dataset.smReady === '1') return;
            el.dataset.smReady = '1';

            var items = Array.prototype.slice.call(el.children);
            var deskCount = parseInt(el.dataset.seeMore || '6', 10);
            var mobCount = parseInt(el.dataset.seeMoreMobile || String(deskCount), 10);
            var initial = isMobile ? mobCount : deskCount;
            var step = parseInt(el.dataset.seeMoreStep || '8', 10);
            var label = el.dataset.seeMoreLabel || 'item';

            if (items.length <= initial) return;

            var shown = initial;
            var wrap = document.createElement('div');
            wrap.className = 'see-more-wrap';
            var isDesktopOnly = el.classList.contains('d-table') || !!el.closest('.d-table');
            var isMobileOnly = el.classList.contains('m-cards') || !!el.closest('.m-cards');
            if (isDesktopOnly) wrap.classList.add('d-table');
            if (isMobileOnly) wrap.classList.add('m-cards');
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'see-more-btn';
            wrap.appendChild(btn);
            var anchor = el.tagName === 'TBODY'
                ? (el.closest('.table-wrap') || el.closest('table') || el)
                : el;
            anchor.parentNode.insertBefore(wrap, anchor.nextSibling);

            var chev = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';

            function render() {
                items.forEach(function (item, idx) {
                    item.classList.toggle('sm-hidden', idx >= shown);
                });
                var remain = items.length - shown;
                if (remain > 0) {
                    btn.classList.remove('is-open');
                    btn.innerHTML = 'Lihat ' + remain + ' ' + label + ' lainnya ' + chev;
                } else {
                    btn.classList.add('is-open');
                    btn.innerHTML = 'Tampilkan lebih sedikit ' + chev;
                }
            }

            btn.addEventListener('click', function () {
                if (shown < items.length) {
                    shown = Math.min(items.length, shown + step);
                } else {
                    shown = initial;
                    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                render();
            });

            render();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSeeMore);
    } else {
        initSeeMore();
    }

    const saved = (function () { try { return localStorage.getItem(THEME_KEY) === 'dark' ? 'dark' : 'light'; } catch (e) { return 'light'; } })();
    window.applyRsvpTheme(saved);
})();
</script>
