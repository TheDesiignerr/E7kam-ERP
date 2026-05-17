/* ============================================================
   E7KAM — inventory.js
   UI-only interactions for the Inventory page.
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

    /* ── Tooltips (simple fallback for custom tooltip) ──────── */
    document.querySelectorAll('[data-tooltip]').forEach(function (el) {
        el.addEventListener('mouseenter', function (e) {
            const tooltip = document.createElement('span');
            tooltip.className = 'tooltip-custom';
            tooltip.textContent = el.getAttribute('data-tooltip');
            tooltip.style.cssText = `
                position: absolute;
                background: var(--brand-primary);
                color: white;
                font-size: var(--text-xs);
                padding: 4px 8px;
                border-radius: var(--radius-sm);
                white-space: nowrap;
                z-index: 1000;
                pointer-events: none;
                top: -30px;
                left: 50%;
                transform: translateX(-50%);
            `;
            el.style.position = 'relative';
            el.appendChild(tooltip);
        });
        el.addEventListener('mouseleave', function () {
            const tip = el.querySelector('.tooltip-custom');
            if (tip) tip.remove();
        });
    });

    /* ── Optional: row hover effect (already in CSS) ────────── */
})();