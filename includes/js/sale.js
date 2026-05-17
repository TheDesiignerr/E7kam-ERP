/* ============================================================
   E7KAM — sale.js
   UI-only interactions for the Add Sale page.
   ============================================================ */

(function () {
    'use strict';

    /* ── Sidebar Toggle (desktop collapse + mobile open) ─────── */
    const sidebar       = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileOverlay = document.getElementById('mobileOverlay');

    const MOBILE_BP = 768;
    const COLLAPSED_KEY = 'e7kam_sidebar_collapsed';

    function isMobile() {
        return window.innerWidth <= MOBILE_BP;
    }

    function openMobileSidebar() {
        sidebar.classList.add('mobile-open');
        mobileOverlay.classList.add('visible');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileSidebar() {
        sidebar.classList.remove('mobile-open');
        mobileOverlay.classList.remove('visible');
        document.body.style.overflow = '';
    }

    function toggleDesktopSidebar() {
        const collapsed = sidebar.classList.toggle('collapsed');
        localStorage.setItem(COLLAPSED_KEY, collapsed ? '1' : '0');
    }

    // Restore collapsed state on desktop
    if (!isMobile() && localStorage.getItem(COLLAPSED_KEY) === '1') {
        sidebar.classList.add('collapsed');
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            if (isMobile()) {
                sidebar.classList.contains('mobile-open')
                    ? closeMobileSidebar()
                    : openMobileSidebar();
            } else {
                toggleDesktopSidebar();
            }
        });
    }

    if (mobileOverlay) {
        mobileOverlay.addEventListener('click', closeMobileSidebar);
    }

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            closeMobileSidebar();
            if (localStorage.getItem(COLLAPSED_KEY) === '1') {
                sidebar.classList.add('collapsed');
            }
        }
    });

    /* ── Input/select focus highlight ───────────────────────── */
    const inputs = document.querySelectorAll('.form-control, select.form-control');

    inputs.forEach(function (input) {
        const group = input.closest('.form-group');

        input.addEventListener('focus', function () {
            if (group) group.classList.add('focused');
        });

        input.addEventListener('blur', function () {
            if (group) group.classList.remove('focused');
            if (input.value.trim()) {
                input.classList.add('has-value');
            } else {
                input.classList.remove('has-value');
            }
        });
    });

    /* ── Reset button – clear focus classes ─────────────────── */
    const resetBtn = document.getElementById('resetBtn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            setTimeout(function () {
                inputs.forEach(function (input) {
                    const group = input.closest('.form-group');
                    if (group) group.classList.remove('focused');
                    input.classList.remove('has-value');
                });
            }, 10);
        });
    }

    /* ── Submit button loading state ────────────────────────── */
    const form = document.getElementById('saleForm');
    const submitBtn = document.getElementById('submitBtn');

    if (form && submitBtn) {
        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> جارٍ التسجيل...';
        });
    }

})();