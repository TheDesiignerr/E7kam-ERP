/* ============================================================
   E7KAM — stats.js
   UI-only interactions for the Stats page.
   Includes sidebar toggle and count-up animation for stat values.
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

    /* ── Count-Up Animation (same as dashboard) ─────────────── */
    function animateCountUp(el) {
        const raw    = el.textContent.replace(/[^0-9.]/g, '');
        const target = parseFloat(raw);
        if (isNaN(target) || target === 0) return;

        const duration  = 900;
        const steps     = 40;
        const stepTime  = duration / steps;
        const increment = target / steps;
        let current     = 0;
        let step        = 0;

        const timer = setInterval(function () {
            step++;
            current = step >= steps ? target : current + increment;
            el.textContent = Math.round(current).toLocaleString('ar-EG');
            if (step >= steps) clearInterval(timer);
        }, stepTime);
    }

    const statValues = document.querySelectorAll('.stat-card-value');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    // find the numeric text node (skip .stat-currency span)
                    const textNode = Array.from(el.childNodes).find(n => n.nodeType === 3);
                    if (textNode) animateCountUp(textNode);
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.4 });

        statValues.forEach(function (el) { observer.observe(el); });
    } else {
        // fallback: just run once
        statValues.forEach(function (el) {
            const textNode = Array.from(el.childNodes).find(n => n.nodeType === 3);
            if (textNode) textNode.textContent = textNode.textContent.replace(/[^0-9.]/g, '');
        });
    }

})();