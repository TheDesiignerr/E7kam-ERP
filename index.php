<?php
include_once 'includes/modules/secureSessions.php';
@sSessionStart();
$errorMsg = '';
if(isset($_SESSION['errorLog'])) {
    $errorMsg = $_SESSION['errorLog'];
    unset($_SESSION['errorLog']);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إحكام — تسجيل الدخول</title>
    <link rel="shortcut icon" href="assets/e7kam_icon.png" type="image/x-icon">
    <!-- Font Awesome 6 Free -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

    <!-- ── Background Geometry ────────────────────────── -->
    <div class="login-bg">
        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>
        <div class="bg-shape shape-3"></div>
        <div class="bg-grid"></div>
    </div>

    <!-- ── Main Wrapper ───────────────────────────────── -->
    <div class="login-wrapper">

        <!-- Left Panel: Brand -->
        <div class="brand-panel">
            <div class="brand-panel-inner">

                <div class="brand-logo-wrap">
                    <div class="brand-logo">
                        <img src="assets/e7kam_logo.png" alt="شعار إحكام">
                    </div>
                </div>

                <div class="brand-text">
                    <h1 class="brand-name">إحكام</h1>
                    <p class="brand-tagline">منصة التحكم الكامل في<br>عمليات المخازن والتوزيع</p>
                </div>

                <div class="brand-features">
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                        <span>إدارة المخازن والمنتجات</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fa-solid fa-truck-fast"></i></span>
                        <span>متابعة التوزيع والطلبات</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fa-solid fa-chart-pie"></i></span>
                        <span>تقارير وتحليلات فورية</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fa-solid fa-users-gear"></i></span>
                        <span>إدارة الموظفين والصلاحيات</span>
                    </div>
                </div>

                <div class="brand-footer-note">
                    <i class="fa-solid fa-shield-halved"></i>
                    نظام متكامل لإدارة أعمالك باحترافية
                </div>
            </div>
        </div>

        <!-- Right Panel: Login Form -->
        <div class="form-panel">
            <div class="form-panel-inner">

                <!-- Mobile Logo (hidden on desktop) -->
                <div class="mobile-brand">
                    <div class="brand-logo brand-logo-sm">
                        <img src="assets/e7kam_icon.png" alt="شعار إحكام">
                    </div>
                    <span class="brand-name-sm">إحكام</span>
                </div>

                <div class="form-header">
                    <h2 class="form-title">مرحباً بك</h2>
                    <p class="form-subtitle">سجّل دخولك للمتابعة إلى لوحة التحكم</p>
                </div>

                <?php if($errorMsg): ?>
                <div class="alert alert-danger login-alert" id="phpError">
                    <i class="fa-solid fa-circle-exclamation alert-icon"></i>
                    <div class="alert-body">
                        <div class="alert-title">خطأ في تسجيل الدخول</div>
                        <?= htmlspecialchars($errorMsg) ?>
                    </div>
                    <button class="alert-dismiss" onclick="this.parentElement.remove()">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <?php endif; ?>

                <form action="includes/control/handleLogin.php" method="POST" class="login-form" id="loginForm" novalidate>

                    <!-- Phone Field -->
                    <div class="form-group">
                        <label class="form-label" for="phone">
                            رقم الهاتف
                            <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-icon"><i class="fa-solid fa-mobile-screen-button"></i></span>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="form-control"
                                placeholder="01XXXXXXXXX"
                                required
                                autofocus
                                autocomplete="tel"
                                inputmode="numeric"
                                dir="ltr"
                            >
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label class="form-label" for="password">
                            كلمة المرور
                            <span class="required">*</span>
                        </label>
                        <div class="input-group password-group">
                            <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                            <input
                                type="password"
                                id="password"
                                name="pass"
                                class="form-control"
                                placeholder="أدخل كلمة المرور"
                                required
                                autocomplete="current-password"
                            >
                            <button type="button" class="toggle-password" id="togglePass" aria-label="إظهار كلمة المرور">
                                <i class="fa-solid fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-accent btn-login" id="loginBtn">
                        <span class="btn-label">دخول إلى النظام</span>
                        <span class="btn-arrow"><i class="fa-solid fa-arrow-left"></i></span>
                        <span class="btn-loading hidden" id="loginSpinner">
                            <i class="fa-solid fa-circle-notch fa-spin"></i>
                        </span>
                    </button>

                </form>

                <!-- Divider -->
                <div class="divider-text">أو</div>

                <!-- Employee Login Link -->
                <div class="employee-login-link" style="text-align: center; margin-top: var(--space-4);">
                    <a href="employee-login.php" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-user-tie"></i>
                        تسجيل دخول الموظفين
                    </a>
                </div>

                <!-- Contact -->
                <div class="contact-box" style="margin-top: var(--space-4);">
                    <p class="contact-label">لإنشاء حساب جديد، تواصل مع مزود الخدمة</p>
                    <a href="tel:+201030857960" class="contact-link" dir="ltr">
                        <i class="fa-solid fa-phone contact-link-icon"></i>
                        <span>01030857960</span>
                    </a>
                </div>

                <!-- System Tag -->
                <p class="system-version">
                    <i class="fa-regular fa-copyright"></i>
                    إحكام &mdash; نظام إدارة المخازن والتوزيع <?= date('Y') ?>
                </p>

            </div>
        </div>

    </div><!-- /.login-wrapper -->

    <script src="includes/js/login.js"></script>
</body>
</html>