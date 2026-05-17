/* ============================================================
   E7KAM — login.js
   UI-only interactions for the login page.
   No logic, no form handling, no data manipulation.
   ============================================================ */

(function () {
    'use strict';

    /* ── Password Toggle ────────────────────────────────────── */
    const toggleBtn = document.getElementById('togglePass');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (toggleBtn && passwordInput && eyeIcon) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            eyeIcon.classList.toggle('fa-eye', !isHidden);
            eyeIcon.classList.toggle('fa-eye-slash', isHidden);
            toggleBtn.setAttribute('aria-label', isHidden ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
        });
    }

    /* ── Input Focus Animations ─────────────────────────────── */
    const inputs = document.querySelectorAll('.form-control');

    inputs.forEach(function (input) {
        const group = input.closest('.form-group');

        input.addEventListener('focus', function () {
            if (group) group.classList.add('focused');
        });

        input.addEventListener('blur', function () {
            if (group) group.classList.remove('focused');
            // Visual filled state
            if (input.value.trim()) {
                input.classList.add('has-value');
            } else {
                input.classList.remove('has-value');
            }
        });
    });

    /* ── Feature Items Hover Ripple ─────────────────────────── */
    const featureItems = document.querySelectorAll('.feature-item');

    featureItems.forEach(function (item) {
        item.addEventListener('mouseenter', function () {
            item.style.transform = 'translateX(-4px)';
        });
        item.addEventListener('mouseleave', function () {
            item.style.transform = '';
        });
    });

    /* ── Contact link micro pulse ───────────────────────────── */
    const contactLink = document.querySelector('.contact-link');
    if (contactLink) {
        let pulse = null;

        function startPulse() {
            pulse = setInterval(function () {
                contactLink.style.boxShadow = '0 0 0 6px rgba(26,39,68,.1)';
                setTimeout(function () {
                    contactLink.style.boxShadow = '';
                }, 350);
            }, 3500);
        }

        // Start pulsing after 4 seconds on page
        setTimeout(startPulse, 4000);

        contactLink.addEventListener('mouseenter', function () {
            clearInterval(pulse);
            contactLink.style.boxShadow = '';
        });
    }

})();