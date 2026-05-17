<?php
include_once '../../includes/modules/secureSessions.php';
include_once '../../includes/templates/summonSidebar.php';
include_once '../../includes/model/fetchEmployeeInfo.php'; // returns employee data if belongs to user
@sSessionStart();

if(!$_SESSION['username']) {
    $_SESSION['errorLog'] = 'تم رفض الوصول، يرجى تسجيل الدخول';
    header('Location: ../../');
    exit;
}

$errorMsg = '';
if(isset($_SESSION['errorLog'])) {
    $errorMsg = $_SESSION['errorLog'];
    unset($_SESSION['errorLog']);
}

$user  = $_SESSION['username'];
$phone = $_SESSION['phone'];
$isEmployee = false;
$uid   = $_SESSION['uid']; // only admin can edit employees
$eid   = filter_var($_GET['i'] ?? 0, FILTER_SANITIZE_NUMBER_INT);

// Fetch employee data (ensures it belongs to current user)
$result = fetchEmployeeInfo($eid, $uid);
$row    = mysqli_fetch_assoc($result);

if (!$row) {
    $_SESSION['errorLog'] = 'العامل غير موجود';
    header('Location: ../employees/');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إحكام — تعديل عامل</title>
    <link rel="shortcut icon" href="../../assets/e7kam_icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/main.css">
    <link rel="stylesheet" href="../../css/edit-employee.css">
</head>
<body>

<div class="mobile-overlay" id="mobileOverlay"></div>

<div class="app-shell">

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-logo">
                <img src="../../assets/e7kam_logo.png" alt="إحكام">
            </div>
            <span class="sidebar-brand-name">إحكام</span>
        </div>

        <?php summonSidebar('employees', $isEmployee); // highlight employees section ?>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-user-avatar"><?= mb_substr($user, 0, 1) ?></div>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name"><?= htmlspecialchars($user) ?></div>
                    <div class="sidebar-user-role"><?= htmlspecialchars($phone) ?></div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">

        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-right">
                <button class="sidebar-toggle" id="sidebarToggle" aria-label="تبديل القائمة">
                    <span></span><span></span><span></span>
                </button>
                <div class="topbar-breadcrumb">
                    <span>إحكام</span>
                    <span class="sep"><i class="fa-solid fa-chevron-left fa-xs"></i></span>
                    <a href="../dashboard/">لوحة التحكم</a>
                    <span class="sep"><i class="fa-solid fa-chevron-left fa-xs"></i></span>
                    <a href="../employees/">العمال</a>
                    <span class="sep"><i class="fa-solid fa-chevron-left fa-xs"></i></span>
                    <span>تعديل عامل</span>
                </div>
            </div>
            <div class="topbar-left">
                <span class="topbar-date">
                    <i class="fa-regular fa-calendar-days"></i>
                    <?= date('d / m / Y') ?>
                </span>
                <a href="../../includes/control/handleLogout.php" class="topbar-icon-btn" data-tooltip="تسجيل الخروج">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </header>

        <!-- Page Content -->
        <main class="page-content">

            <?php if($errorMsg): ?>
            <div class="alert alert-danger mb-4" id="pageError">
                <i class="fa-solid fa-circle-exclamation alert-icon"></i>
                <div class="alert-body"><?= htmlspecialchars($errorMsg) ?></div>
                <button class="alert-dismiss" onclick="this.parentElement.remove()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-info">
                    <h1 class="page-header-title">
                        تعديل: <?= htmlspecialchars($row['employee_name'] ?? 'عامل') ?>
                    </h1>
                    <p class="page-header-subtitle">قم بتعديل بيانات العامل ثم احفظ التغييرات</p>
                </div>
                <div class="page-header-actions">
                    <a href="../employees/" class="btn btn-outline">
                        <i class="fa-solid fa-arrow-right"></i>
                        العودة للعمال
                    </a>
                </div>
            </div>

            <!-- Form Card -->
            <div class="form-card-wrapper">
                <div class="card employee-form-card">

                    <div class="card-header">
                        <div>
                            <div class="card-title">
                                <i class="fa-solid fa-user-pen" style="color:var(--brand-accent);margin-left:var(--space-2)"></i>
                                بيانات العامل
                            </div>
                            <div class="card-subtitle">الحقول المميزة بـ <span style="color:var(--status-danger)">*</span> إلزامية</div>
                        </div>
                        <!-- Employee ID badge -->
                        <span class="badge badge-neutral">
                            <i class="fa-solid fa-fingerprint fa-xs"></i>
                            رقم العامل: <?= htmlspecialchars($eid) ?>
                        </span>
                    </div>

                    <div class="card-body">
                        <form action="../../includes/control/handleEditEmployee.php" method="POST" class="employee-form" id="employeeForm" novalidate>

                            <!-- Employee Name (navy) -->
                            <div class="form-group field-name">
                                <label class="form-label" for="employee_name">
                                    <span class="field-label-icon"><i class="fa-solid fa-user"></i></span>
                                    اسم العامل
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                                    <input
                                        type="text"
                                        id="employee_name"
                                        name="employee_name"
                                        class="form-control"
                                        placeholder="أدخل اسم العامل"
                                        value="<?= htmlspecialchars($row['employee_name'] ?? '') ?>"
                                        required
                                        autofocus
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <!-- Phone (info blue) -->
                            <div class="form-group field-phone">
                                <label class="form-label" for="employee_phone">
                                    <span class="field-label-icon"><i class="fa-solid fa-phone"></i></span>
                                    رقم الهاتف
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-phone"></i></span>
                                    <input
                                        type="tel"
                                        id="employee_phone"
                                        name="employee_phone"
                                        class="form-control"
                                        placeholder="٠١٢٣٤٥٦٧٨٩"
                                        value="<?= htmlspecialchars($row['employee_phone'] ?? '') ?>"
                                        required
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <!-- New Password (optional, accent/gold) -->
                            <div class="form-group field-passphrase">
                                <label class="form-label" for="employee_passphrase">
                                    <span class="field-label-icon"><i class="fa-solid fa-lock"></i></span>
                                    كلمة مرور جديدة
                                </label>
                                <div class="input-group password-group">
                                    <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                                    <input
                                        type="password"
                                        id="employee_passphrase"
                                        name="employee_passphrase"
                                        class="form-control"
                                        placeholder="اترك فارغاً للإبقاء على كلمة المرور الحالية"
                                        autocomplete="new-password"
                                    >
                                    <button type="button" class="toggle-password" data-target="employee_passphrase" aria-label="إظهار كلمة المرور">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                                <span class="form-hint">اتركه فارغاً إذا لم ترد التغيير</span>
                            </div>

                            <!-- Confirm New Password -->
                            <div class="form-group field-passphrase-confirm">
                                <label class="form-label" for="employee_passphrase_confirm">
                                    <span class="field-label-icon"><i class="fa-solid fa-lock"></i></span>
                                    تأكيد كلمة المرور الجديدة
                                </label>
                                <div class="input-group password-group">
                                    <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                                    <input
                                        type="password"
                                        id="employee_passphrase_confirm"
                                        name="employee_passphrase_confirm"
                                        class="form-control"
                                        placeholder="أعد إدخال كلمة المرور الجديدة"
                                        autocomplete="new-password"
                                    >
                                    <button type="button" class="toggle-password" data-target="employee_passphrase_confirm" aria-label="إظهار كلمة المرور">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                                <span class="form-hint" id="passwordMatchHint" style="color: var(--status-danger); display: none;">كلمة المرور غير متطابقة</span>
                            </div>

                            <!-- Hidden fields -->
                            <input type="hidden" name="employee_author" value="<?= htmlspecialchars($uid) ?>">
                            <input type="hidden" name="employee_id" value="<?= htmlspecialchars($eid) ?>">

                            <!-- Form actions -->
                            <div class="form-actions">
                                <button type="submit" class="btn btn-accent btn-lg" id="submitBtn">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    حفظ التعديلات
                                </button>
                                <button type="reset" class="btn btn-outline btn-lg" id="resetBtn">
                                    <i class="fa-solid fa-rotate-left"></i>
                                    استعادة القيم
                                </button>
                                <a href="../employees/" class="btn btn-ghost btn-lg">
                                    <i class="fa-solid fa-xmark"></i>
                                    إلغاء
                                </a>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- Info Sidebar -->
                <div class="form-tips">
                    <div class="tips-card card">
                        <div class="card-header">
                            <div class="card-title">
                                <i class="fa-solid fa-circle-info" style="color:var(--brand-accent);margin-left:var(--space-2)"></i>
                                معلومات العامل
                            </div>
                        </div>
                        <div class="card-body tips-body">

                            <!-- Current values summary -->
                            <div class="employee-info-summary">
                                <div class="info-row">
                                    <span class="info-label"><i class="fa-solid fa-user fa-xs"></i> الاسم الحالي</span>
                                    <span class="info-value"><?= htmlspecialchars($row['employee_name'] ?? '—') ?></span>
                                </div>
                                <div class="info-row field-phone-row">
                                    <span class="info-label"><i class="fa-solid fa-phone fa-xs"></i> الهاتف</span>
                                    <span class="info-value phone-value"><?= htmlspecialchars($row['employee_phone'] ?? '—') ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fa-regular fa-calendar fa-xs"></i> تاريخ الإضافة</span>
                                    <span class="info-value"><?= htmlspecialchars($row['created_at'] ?? '—') ?></span>
                                </div>
                            </div>

                            <div class="tip-item">
                                <div class="tip-icon" style="background:var(--status-warning-bg);color:var(--status-warning)">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </div>
                                <div class="tip-text">إذا تركت حقلي كلمة المرور فارغين، ستبقى كلمة المرور الحالية كما هي.</div>
                            </div>

                        </div>
                    </div>
                </div>

            </div><!-- /.form-card-wrapper -->

        </main>
    </div>
</div>

<script src="../../includes/js/edit-employee.js"></script>
</body>
</html>