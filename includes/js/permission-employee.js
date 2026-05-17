/* ============================================================
   E7KAM — permission-employee.js
   UI-only interactions for employee permissions page.
   ============================================================ */

(function () {
    'use strict';

    /* ── Sidebar Toggle (standard) ────────────────────────── */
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

    /* ── (Optional) Select All / None could be added later ─ */

    /* ── Submit button loading state ─────────────────────── */
    const form = document.getElementById('permForm');
    const submitBtn = form?.querySelector('button[type="submit"]');

    if (form && submitBtn) {
        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> جارٍ الحفظ...';
        });
    }

})();