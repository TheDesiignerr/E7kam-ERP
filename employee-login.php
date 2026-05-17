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
    <title>إحكام — دخول الموظفين</title>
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

        <!-- Left Panel: Brand (slightly different for employees) -->
        <div class="brand-panel">
            <div class="brand-panel-inner">

                <div class="brand-logo-wrap">
                    <div class="brand-logo">
                        <img src="assets/e7kam_logo.png" alt="شعار إحكام">
                    </div>
                </div>

                <div class="brand-text">
                    <h1 class="brand-name">إحكام</h1>
                    <p class="brand-tagline">بوابة الموظفين</p>
                </div>

                <div class="brand-features">
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fa-solid fa-clock"></i></span>
                        <span>تسجيل وقت الحضور والانصراف</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                        <span>متابعة المهام اليومية</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fa-solid fa-file-invoice"></i></span>
                        <span>عرض التقارير المحدودة</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fa-solid fa-headset"></i></span>
                        <span>تواصل مع الإدارة</span>
                    </div>
                </div>

                <div class="brand-footer-note">
                    <i class="fa-solid fa-shield-halved"></i>
                    دخول آمن للموظفين
                </div>
            </div>
        </div>

        <!-- Right Panel: Employee Login Form -->
        <div class="form-panel">
            <div class="form-panel-inner">

                <!-- Mobile Logo -->
                <div class="mobile-brand">
                    <div class="brand-logo brand-logo-sm">
                        <img src="assets/e7kam_icon.png" alt="شعار إحكام">
                    </div>
                    <span class="brand-name-sm">إحكام</span>
                </div>

                <div class="form-header">
                    <h2 class="form-title">دخول الموظفين</h2>
                    <p class="form-subtitle">الرجاء إدخال بيانات الدخول الخاصة بك</p>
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

                <form action="includes/control/handleEmployeeLogin.php" method="POST" class="login-form" id="employeeLoginForm" novalidate>

                    <!-- Employee ID or Email Field (use email for simplicity) -->
                    <div class="form-group">
                        <label class="form-label" for="email">
                            رقم الهاتف
                            <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-icon"><i class="fa-solid fa-envelope"></i></span>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="form-control"
                                placeholder="01XXXXXXXXX"
                                required
                                autofocus
                                autocomplete="phone"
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
                        <span class="btn-label">دخول</span>
                        <span class="btn-arrow"><i class="fa-solid fa-arrow-left"></i></span>
                        <span class="btn-loading hidden" id="loginSpinner">
                            <i class="fa-solid fa-circle-notch fa-spin"></i>
                        </span>
                    </button>

                </form>

                <!-- Divider -->
                <div class="divider-text">أو</div>

                <!-- Back to main login -->
                <div class="employee-login-link" style="text-align: center; margin-top: var(--space-4);">
                    <a href="./" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-arrow-right"></i>
                        العودة لتسجيل الدخول الرئيسي
                    </a>
                </div>

                <!-- System Tag -->
                <p class="system-version" style="margin-top: var(--space-6);">
                    <i class="fa-regular fa-copyright"></i>
                    إحكام &mdash; نظام إدارة المخازن والتوزيع <?= date('Y') ?>
                </p>

            </div>
        </div>

    </div><!-- /.login-wrapper -->

    <script src="includes/js/login.js"></script>
</body>
</html>