/* ============================================================
   E7KAM — addProduct.js
   UI-only. No logic, no data manipulation.
   ============================================================ */

(function () {
    'use strict';

    /* ── Sidebar Toggle ──────────────────────────────────────── */
    const sidebar       = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileOverlay = document.getElementById('mobileOverlay');
    const COLLAPSED_KEY = 'e7kam_sidebar_collapsed';

    function isMobile() { return window.innerWidth <= 768; }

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

    if (!isMobile() && localStorage.getItem(COLLAPSED_KEY) === '1') {
        sidebar.classList.add('collapsed');
    }

    sidebarToggle && sidebarToggle.addEventListener('click', function () {
        if (isMobile()) {
            sidebar.classList.contains('mobile-open') ? closeMobileSidebar() : openMobileSidebar();
        } else {
            const collapsed = sidebar.classList.toggle('collapsed');
            localStorage.setItem(COLLAPSED_KEY, collapsed ? '1' : '0');
        }
    });

    mobileOverlay && mobileOverlay.addEventListener('click', closeMobileSidebar);

    window.addEventListener('resize', function () {
        if (!isMobile()) closeMobileSidebar();
    });

    /* ── Live Profit Preview ─────────────────────────────────── */
    const costInput   = document.getElementById('product_cost');
    const priceInput  = document.getElementById('product_price');
    const preview     = document.getElementById('profitPreview');
    const previewLabel= document.getElementById('profitLabel');

    function updateProfit() {
        if (!costInput || !priceInput || !preview || !previewLabel) return;

        const cost  = parseFloat(costInput.value);
        const price = parseFloat(priceInput.value);

        if (isNaN(cost) || isNaN(price) || costInput.value === '' || priceInput.value === '') {
            preview.className = 'profit-preview';
            previewLabel.textContent = 'أدخل التكلفة وسعر البيع لعرض هامش الربح';
            preview.querySelector('i').className = 'fa-solid fa-chart-line';
            return;
        }

        const profit  = price - cost;
        const margin  = cost > 0 ? ((profit / cost) * 100).toFixed(1) : 0;
        const isPos   = profit >= 0;

        preview.className = 'profit-preview ' + (isPos ? 'positive' : 'negative');
        preview.querySelector('i').className = isPos
            ? 'fa-solid fa-circle-check'
            : 'fa-solid fa-circle-exclamation';

        if (isPos) {
            previewLabel.textContent =
                'هامش الربح: ' + profit.toLocaleString('ar-EG', {minimumFractionDigits: 2}) +
                ' ج.م  (' + margin + '%)';
        } else {
            previewLabel.textContent =
                'تحذير: سعر البيع أقل من التكلفة بفارق ' +
                Math.abs(profit).toLocaleString('ar-EG', {minimumFractionDigits: 2}) + ' ج.م';
        }
    }

    costInput  && costInput.addEventListener('input', updateProfit);
    priceInput && priceInput.addEventListener('input', updateProfit);

    /* ── Submit Loading State ────────────────────────────────── */
    const form      = document.getElementById('productForm');
    const submitBtn = document.getElementById('submitBtn');

    form && form.addEventListener('submit', function () {
        if (!submitBtn) return;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> جارٍ الحفظ...';
    });

    /* ── Reset — clear profit preview ───────────────────────── */
    const resetBtn = document.getElementById('resetBtn');
    resetBtn && resetBtn.addEventListener('click', function () {
        setTimeout(updateProfit, 10); // run after reset clears values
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

    /* ── Input focus group highlight ────────────────────────── */
    document.querySelectorAll('.form-control').forEach(function (input) {
        const group = input.closest('.form-group');
        input.addEventListener('focus',  function () { group && group.classList.add('focused'); });
        input.addEventListener('blur',   function () { group && group.classList.remove('focused'); });
    });

})();