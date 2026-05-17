/* ============================================================
   E7KAM — edit-employee.js
   UI-only interactions for the Edit Employee page.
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

    /* ── Password Toggle (for both fields) ──────────────────── */
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);
            if (!passwordInput) return;

            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Toggle icon
            const icon = this.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            }

            // Update aria-label
            const label = type === 'password' ? 'إظهار كلمة المرور' : 'إخفاء كلمة المرور';
            this.setAttribute('aria-label', label);
        });
    });

    /* ── Password Match Validation (only if both fields are filled) ── */
    const passField = document.getElementById('employee_passphrase');
    const confirmField = document.getElementById('employee_passphrase_confirm');
    const matchHint = document.getElementById('passwordMatchHint');

    function checkPasswordMatch() {
        if (!passField || !confirmField || !matchHint) return;

        const pass = passField.value;
        const confirm = confirmField.value;

        // If both are empty, it's fine (no change)
        if (pass === '' && confirm === '') {
            matchHint.style.display = 'none';
            confirmField.setCustomValidity('');
            return;
        }

        // If only one is filled, or they don't match
        if (pass !== confirm) {
            matchHint.style.display = 'block';
            confirmField.setCustomValidity('كلمة المرور غير متطابقة');
        } else {
            matchHint.style.display = 'none';
            confirmField.setCustomValidity('');
        }
    }

    if (passField && confirmField) {
        passField.addEventListener('input', checkPasswordMatch);
        confirmField.addEventListener('input', checkPasswordMatch);
    }

    /* ── Input focus highlight ──────────────────────────────── */
    const inputs = document.querySelectorAll('.form-control');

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

    /* ── Reset button – clear focus classes and password hint ─ */
    const resetBtn = document.getElementById('resetBtn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            setTimeout(function () {
                inputs.forEach(function (input) {
                    const group = input.closest('.form-group');
                    if (group) group.classList.remove('focused');
                    input.classList.remove('has-value');
                });
                if (matchHint) matchHint.style.display = 'none';
            }, 10);
        });
    }

    /* ── Submit button loading state & final validation ─────── */
    const form = document.getElementById('employeeForm');
    const submitBtn = document.getElementById('submitBtn');

    if (form && submitBtn) {
        form.addEventListener('submit', function (e) {
            // Only prevent if passwords don't match when both are filled
            if (passField && confirmField && passField.value !== confirmField.value) {
                e.preventDefault();
                alert('كلمة المرور غير متطابقة');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> جارٍ الحفظ...';
        });
    }

})();