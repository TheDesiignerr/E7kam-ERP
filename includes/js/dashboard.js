/* ============================================================
   E7KAM — dashboard.js
   UI-only interactions for the dashboard page.
   No logic, no data manipulation.
   ============================================================ */

(function () {
    'use strict';

    /* ── Sidebar Toggle (desktop collapse + mobile open) ─────── */
    const sidebar       = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mainContent   = document.getElementById('mainContent');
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
            // Restore desktop collapsed state
            if (localStorage.getItem(COLLAPSED_KEY) === '1') {
                sidebar.classList.add('collapsed');
            }
        }
    });

    /* ── Stat Card — Count-Up Animation ─────────────────────── */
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
            // Preserve comma formatting
            el.textContent = Math.round(current).toLocaleString('ar-EG');
            if (step >= steps) clearInterval(timer);
        }, stepTime);
    }

    // Run count-up when cards enter viewport
    const statValues = document.querySelectorAll('.stat-card-value');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    // Only animate the number text node, skip .stat-currency span
                    const el = entry.target;
                    const textNode = Array.from(el.childNodes).find(n => n.nodeType === 3);
                    if (textNode) animateCountUp(textNode);
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.4 });

        statValues.forEach(function (el) { observer.observe(el); });
    }

    /* ── Quick Action Cards — Ripple on Click ────────────────── */
    document.querySelectorAll('.quick-action-card').forEach(function (card) {
        card.addEventListener('click', function (e) {
            const ripple = document.createElement('span');
            ripple.style.cssText = `
                position:absolute;
                border-radius:50%;
                background:rgba(26,39,68,.08);
                width:80px;height:80px;
                margin-top:-40px;margin-right:-40px;
                top:${e.offsetY}px;right:${e.offsetX}px;
                animation:rippleAnim .5s ease forwards;
                pointer-events:none;
            `;
            card.style.position = 'relative';
            card.style.overflow = 'hidden';
            card.appendChild(ripple);
            setTimeout(function () { ripple.remove(); }, 520);
        });
    });

    // Inject ripple keyframe once
    if (!document.getElementById('rippleStyle')) {
        const s = document.createElement('style');
        s.id = 'rippleStyle';
        s.textContent = '@keyframes rippleAnim{from{transform:scale(0);opacity:1}to{transform:scale(3.5);opacity:0}}';
        document.head.appendChild(s);
    }

    /* ── Stock Alert Items — Hover Slide ─────────────────────── */
    document.querySelectorAll('.stock-alert-item').forEach(function (item) {
        item.style.transition = 'background .18s ease, transform .18s ease';
        item.addEventListener('mouseenter', function () {
            item.style.transform = 'translateX(-3px)';
        });
        item.addEventListener('mouseleave', function () {
            item.style.transform = '';
        });
    });

    /* ── Auto-dismiss page error ─────────────────────────────── */
    const pageError = document.getElementById('pageError');
    if (pageError) {
        setTimeout(function () {
            pageError.style.transition = 'opacity .4s ease, transform .4s ease';
            pageError.style.opacity    = '0';
            pageError.style.transform  = 'translateY(-8px)';
            setTimeout(function () { pageError.remove(); }, 430);
        }, 5000);
    }

    /* ── Table Row Hover — Highlight amount ──────────────────── */
    document.querySelectorAll('.data-table tbody tr').forEach(function (row) {
        row.addEventListener('mouseenter', function () {
            const amt = row.querySelector('.sale-amount');
            if (amt) amt.style.transform = 'scale(1.04)';
        });
        row.addEventListener('mouseleave', function () {
            const amt = row.querySelector('.sale-amount');
            if (amt) amt.style.transform = '';
        });
    });

})();