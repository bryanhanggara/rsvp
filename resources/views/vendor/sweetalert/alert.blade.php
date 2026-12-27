<script>
(function () {
    if (window.__rsvpAlertInit) return;
    window.__rsvpAlertInit = true;

    var VARIANT_META = {
        success: {
            tag: 'Berhasil',
            btn: 'Mantap, lanjut',
            autoMs: 4500,
            svg: '<svg class="rsvp-pop-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path class="draw-path" d="m5 12.6 4.6 4.6L19 7.8"/></svg>'
        },
        error: {
            tag: 'Gagal',
            btn: 'Mengerti',
            autoMs: 0,
            svg: '<svg class="rsvp-pop-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path class="draw-path" d="M16 8 8 16M8 8l8 8"/></svg>'
        },
        warning: {
            tag: 'Perhatian',
            btn: 'Oke, paham',
            autoMs: 0,
            svg: '<svg class="rsvp-pop-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path class="draw-path" d="M12 8.2v5.4"/><circle cx="12" cy="16.8" r="1.1" fill="currentColor" stroke="none"/></svg>'
        },
        info: {
            tag: 'Info',
            btn: 'Siap',
            autoMs: 4500,
            svg: '<svg class="rsvp-pop-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path class="draw-path" d="M12 10.6v6"/><circle cx="12" cy="7.4" r="1.1" fill="currentColor" stroke="none"/></svg>'
        },
        question: {
            tag: 'Konfirmasi',
            btn: 'Ya, lanjutkan',
            autoMs: 0,
            svg: '<svg class="rsvp-pop-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path class="draw-path" d="M9.4 9.5a2.7 2.7 0 0 1 5.2.9c0 1.8-2.6 2.2-2.6 3.9"/><circle cx="12" cy="17.2" r="1.1" fill="currentColor" stroke="none"/></svg>'
        }
    };

    function esc(str) {
        return String(str == null ? '' : str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    var activeBg = null;
    var activeTimer = null;
    var remainingMs = 0;
    var timerStart = 0;
    var barEl = null;

    function clearTimer() {
        if (activeTimer) {
            clearTimeout(activeTimer);
            activeTimer = null;
        }
    }

    function closePopup(resolveFn, confirmed) {
        clearTimer();
        var bg = activeBg;
        activeBg = null;
        barEl = null;
        if (bg) {
            bg.classList.remove('open');
            setTimeout(function () {
                if (bg.parentNode) bg.parentNode.removeChild(bg);
            }, 260);
        }
        if (typeof resolveFn === 'function') {
            resolveFn({ isConfirmed: !!confirmed, isDismissed: !confirmed });
        }
    }

    function startAutoClose(ms, resolveFn) {
        clearTimer();
        if (!ms || ms <= 0) return;
        remainingMs = ms;
        timerStart = Date.now();
        if (barEl) {
            barEl.style.transition = 'none';
            barEl.style.transform = 'scaleX(1)';
            barEl.offsetWidth;
            barEl.style.transition = 'transform ' + ms + 'ms linear';
            barEl.style.transform = 'scaleX(0)';
        }
        activeTimer = setTimeout(function () {
            closePopup(resolveFn, false);
        }, ms);
    }

    function pauseAutoClose() {
        if (!activeTimer || remainingMs <= 0) return;
        var elapsed = Date.now() - timerStart;
        remainingMs = Math.max(0, remainingMs - elapsed);
        clearTimer();
        if (barEl) {
            var computed = getComputedStyle(barEl).transform;
            barEl.style.transition = 'none';
            barEl.style.transform = computed;
        }
    }

    function resumeAutoClose(resolveFn) {
        if (activeTimer || remainingMs <= 0) return;
        timerStart = Date.now();
        if (barEl) {
            barEl.offsetWidth;
            barEl.style.transition = 'transform ' + remainingMs + 'ms linear';
            barEl.style.transform = 'scaleX(0)';
        }
        activeTimer = setTimeout(function () {
            closePopup(resolveFn, false);
        }, remainingMs);
    }

    window.showRsvpAlert = function (rawCfg) {
        return new Promise(function (resolve) {
            var cfg = rawCfg || {};
            var type = String(cfg.icon || cfg.type || 'info').toLowerCase();
            if (!VARIANT_META[type]) type = 'info';
            var meta = VARIANT_META[type];

            var title = cfg.title || meta.tag;
            var text = cfg.text || cfg.html || '';
            var showCancel = !!cfg.showCancelButton;
            var rawConfirm = cfg.confirmButtonText ? String(cfg.confirmButtonText).trim() : '';
            var confirmText = (!rawConfirm || rawConfirm.toUpperCase() === 'OK')
                ? (showCancel ? 'Ya, lanjutkan' : meta.btn)
                : rawConfirm;
            var cancelText = cfg.cancelButtonText || 'Batal';
            var autoMs = showCancel ? 0 : (typeof cfg.timer === 'number' ? cfg.timer : meta.autoMs);

            if (activeBg) {
                closePopup(null, false);
            }

            var bg = document.createElement('div');
            bg.className = 'rsvp-pop-bg';
            bg.setAttribute('role', 'dialog');
            bg.setAttribute('aria-modal', 'true');
            bg.setAttribute('aria-label', String(title));

            var sparksHtml = type === 'success'
                ? '<div class="rsvp-pop-sparks" aria-hidden="true"><i></i><i></i><i></i><i></i></div>'
                : '';

            var barHtml = autoMs > 0
                ? '<div class="rsvp-pop-bar-wrap" aria-hidden="true"><div class="rsvp-pop-bar"></div></div>'
                : '';

            var cancelHtml = showCancel
                ? '<button type="button" class="rsvp-pop-btn rsvp-pop-btn-ghost" data-rsvp-cancel>' + esc(cancelText) + '</button>'
                : '';

            bg.innerHTML =
                '<div class="rsvp-pop is-' + type + '">' +
                    '<div class="rsvp-pop-hero">' +
                        '<svg class="orn orn-spin" style="width:130px;height:130px;right:-34px;bottom:-48px;opacity:.18" aria-hidden="true"><use href="#ast-ice"/></svg>' +
                        '<svg class="orn" style="width:52px;height:52px;left:18px;top:16px;opacity:.75" aria-hidden="true"><use href="#m-flower"/></svg>' +
                        '<svg class="orn" style="width:24px;height:24px;left:78px;top:52px;opacity:.9" aria-hidden="true"><use href="#p-spark"/></svg>' +
                        '<button type="button" class="rsvp-pop-close" data-rsvp-close aria-label="Tutup">' +
                            '<svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>' +
                        '</button>' +
                    '</div>' +
                    '<div class="rsvp-pop-emblem-wrap">' +
                        sparksHtml +
                        '<div class="rsvp-pop-emblem"><div class="rsvp-pop-emblem-inner">' + meta.svg + '</div></div>' +
                    '</div>' +
                    '<div class="rsvp-pop-body">' +
                        '<div class="rsvp-pop-tag">' + esc(meta.tag) + '</div>' +
                        '<div class="rsvp-pop-title">' + esc(title) + '</div>' +
                        (text ? '<div class="rsvp-pop-text">' + esc(text) + '</div>' : '') +
                        '<div class="rsvp-pop-actions">' +
                            cancelHtml +
                            '<button type="button" class="rsvp-pop-btn rsvp-pop-btn-primary" data-rsvp-ok>' + esc(confirmText) + '</button>' +
                        '</div>' +
                    '</div>' +
                    barHtml +
                '</div>';

            document.body.appendChild(bg);
            activeBg = bg;
            barEl = bg.querySelector('.rsvp-pop-bar');
            var card = bg.querySelector('.rsvp-pop');

            requestAnimationFrame(function () {
                bg.classList.add('open');
                if (autoMs > 0) startAutoClose(autoMs, resolve);
            });

            bg.addEventListener('click', function (e) {
                if (e.target === bg) closePopup(resolve, false);
            });
            var okBtn = bg.querySelector('[data-rsvp-ok]');
            var closeBtn = bg.querySelector('[data-rsvp-close]');
            var cancelBtn = bg.querySelector('[data-rsvp-cancel]');
            if (okBtn) okBtn.addEventListener('click', function () { closePopup(resolve, true); });
            if (closeBtn) closeBtn.addEventListener('click', function () { closePopup(resolve, false); });
            if (cancelBtn) cancelBtn.addEventListener('click', function () { closePopup(resolve, false); });

            if (autoMs > 0 && card) {
                card.addEventListener('mouseenter', pauseAutoClose);
                card.addEventListener('mouseleave', function () { resumeAutoClose(resolve); });
            }

            var escHandler = function (e) {
                if (e.key === 'Escape' && activeBg === bg) {
                    document.removeEventListener('keydown', escHandler);
                    closePopup(resolve, false);
                }
            };
            document.addEventListener('keydown', escHandler);
        });
    };
})();
</script>

@if (Session::has('alert.delete') || Session::has('alert.config'))
    <script>
        (function () {
            function runAlertInit() {
                @if (Session::has('alert.delete'))
                    var deleteCfg = {!! Session::pull('alert.delete') !!};
                    document.addEventListener('click', function (event) {
                        var confirmDeleteElement = event.target.closest('[data-confirm-delete]');
                        if (confirmDeleteElement) {
                            event.preventDefault();
                            window.showRsvpAlert(Object.assign({ icon: 'warning', showCancelButton: true }, deleteCfg)).then(function (result) {
                                if (result.isConfirmed) {
                                    var form = document.createElement('form');
                                    form.action = confirmDeleteElement.href;
                                    form.method = 'POST';
                                    form.innerHTML = `@csrf @method('DELETE')`;
                                    document.body.appendChild(form);
                                    form.submit();
                                }
                            });
                        }
                    });
                @endif

                @if (Session::has('alert.config'))
                    window.showRsvpAlert({!! Session::pull('alert.config') !!});
                @endif
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', runAlertInit);
            } else {
                runAlertInit();
            }
        })();
    </script>
@endif
