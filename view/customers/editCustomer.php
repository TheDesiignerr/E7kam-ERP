<?php
include_once '../../includes/modules/secureSessions.php';
include_once '../../includes/templates/summonSidebar.php';
include_once '../../includes/model/fetchCustomerInfo.php';
include_once '../../includes/model/fetchPermission.php';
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
if(@$_SESSION['eid']) {
    $uid   = $_SESSION['oid'];
    $permission = fetchPermission($_SESSION['eid'], 'edit_customer');
    $isEmployee = true;
} else {
    $uid   = $_SESSION['uid'];
    $isEmployee = false;
}
$cid   = filter_var(@$_GET['i'], FILTER_SANITIZE_NUMBER_INT);

$result = fetchCustomerInfo($cid, $uid);
$row    = mysqli_fetch_assoc($result);

if (!$row) {
    $_SESSION['errorLog'] = 'العميل غير موجود';
    header('Location: ../customers/');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إحكام — تعديل عميل</title>
    <link rel="shortcut icon" href="../../assets/e7kam_icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/main.css">
    <link rel="stylesheet" href="../../css/edit-customer.css">
</head>
<body>

<div class="mobile-overlay" id="mobileOverlay"></div>

<div class="app-shell">

    <!-- ── Sidebar ────────────────────────────────────────── -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-logo">
                <img src="../../assets/e7kam_logo.png" alt="إحكام">
            </div>
            <span class="sidebar-brand-name">إحكام</span>
        </div>

        <?php summonSidebar('customers', $isEmployee) ?>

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

    <!-- ── Main Content ───────────────────────────────────── -->
    <div class="main-content" id="mainContent">

        <!-- ── Topbar ─────────────────────────────────────── -->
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
                    <a href="../customers/">العملاء</a>
                    <span class="sep"><i class="fa-solid fa-chevron-left fa-xs"></i></span>
                    <span>تعديل عميل</span>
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

        <!-- ── Page Content ───────────────────────────────── -->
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

            <?php
            if(@$permission === 0) {
                exit;
            }
            ?>

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-info">
                    <h1 class="page-header-title">
                        تعديل: <?= htmlspecialchars($row['customer_name'] ?? 'عميل') ?>
                    </h1>
                    <p class="page-header-subtitle">قم بتعديل بيانات العميل ثم احفظ التغييرات</p>
                </div>
                <div class="page-header-actions">
                    <a href="../customers/" class="btn btn-outline">
                        <i class="fa-solid fa-arrow-right"></i>
                        العودة للعملاء
                    </a>
                </div>
            </div>

            <!-- ── Form Card ───────────────────────────────── -->
            <div class="form-card-wrapper">
                <div class="card customer-form-card">

                    <div class="card-header">
                        <div>
                            <div class="card-title">
                                <i class="fa-solid fa-user-pen" style="color:var(--brand-accent);margin-left:var(--space-2)"></i>
                                بيانات العميل
                            </div>
                            <div class="card-subtitle">الحقول المميزة بـ <span style="color:var(--status-danger)">*</span> إلزامية</div>
                        </div>
                        <!-- Customer ID badge -->
                        <span class="badge badge-neutral">
                            <i class="fa-solid fa-fingerprint fa-xs"></i>
                            رقم العميل: <?= htmlspecialchars($cid) ?>
                        </span>
                    </div>

                    <div class="card-body">
                        <form action="../../includes/control/handleEditCustomer.php" method="POST" class="customer-form" id="customerForm" novalidate>

                            <!-- ── Customer Name (navy) ──────────── -->
                            <div class="form-group field-name">
                                <label class="form-label" for="customer_name">
                                    <span class="field-label-icon"><i class="fa-solid fa-user"></i></span>
                                    اسم العميل
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                                    <input
                                        type="text"
                                        id="customer_name"
                                        name="customer_name"
                                        class="form-control"
                                        placeholder="أدخل اسم العميل"
                                        value="<?= htmlspecialchars($row['customer_name'] ?? '') ?>"
                                        autofocus
                                        required
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <!-- ── Phone (info blue) ────────────── -->
                            <div class="form-group field-phone">
                                <label class="form-label" for="customer_phone">
                                    <span class="field-label-icon"><i class="fa-solid fa-phone"></i></span>
                                    رقم الهاتف
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-phone"></i></span>
                                    <input
                                        type="tel"
                                        id="customer_phone"
                                        name="customer_phone"
                                        class="form-control"
                                        placeholder="٠١٢٣٤٥٦٧٨٩"
                                        value="<?= htmlspecialchars($row['customer_phone'] ?? '') ?>"
                                        required
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <!-- ── Email (neutral) ───────────────── -->
                            <div class="form-group field-email">
                                <label class="form-label" for="customer_email">
                                    <span class="field-label-icon"><i class="fa-solid fa-envelope"></i></span>
                                    البريد الإلكتروني
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-envelope"></i></span>
                                    <input
                                        type="email"
                                        id="customer_email"
                                        name="customer_email"
                                        class="form-control"
                                        placeholder="customer@example.com"
                                        value="<?= htmlspecialchars($row['customer_email'] ?? '') ?>"
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <!-- ── Address (neutral) ─────────────── -->
                            <div class="form-group field-address">
                                <label class="form-label" for="customer_address">
                                    <span class="field-label-icon"><i class="fa-solid fa-location-dot"></i></span>
                                    العنوان
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-location-dot"></i></span>
                                    <input
                                        type="text"
                                        id="customer_address"
                                        name="customer_address"
                                        class="form-control"
                                        placeholder="الرياض، شارع الملك فهد"
                                        value="<?= htmlspecialchars($row['customer_address'] ?? '') ?>"
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <!-- Hidden fields -->
                            <input type="hidden" name="customer_author" value="<?= htmlspecialchars($uid) ?>">
                            <input type="hidden" name="customer_id"     value="<?= htmlspecialchars($cid) ?>">

                            <!-- ── Actions ────────────────────────────── -->
                            <div class="form-actions">
                                <button type="submit" class="btn btn-accent btn-lg" id="submitBtn">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    حفظ التعديلات
                                </button>
                                <button type="reset" class="btn btn-outline btn-lg" id="resetBtn">
                                    <i class="fa-solid fa-rotate-left"></i>
                                    استعادة القيم
                                </button>
                                <a href="../customers/" class="btn btn-ghost btn-lg">
                                    <i class="fa-solid fa-xmark"></i>
                                    إلغاء
                                </a>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- ── Info Sidebar ────────────────────────── -->
                <div class="form-tips">
                    <div class="tips-card card">
                        <div class="card-header">
                            <div class="card-title">
                                <i class="fa-solid fa-circle-info" style="color:var(--brand-accent);margin-left:var(--space-2)"></i>
                                معلومات العميل
                            </div>
                        </div>
                        <div class="card-body tips-body">

                            <!-- Current values summary -->
                            <div class="customer-info-summary">
                                <div class="info-row">
                                    <span class="info-label"><i class="fa-solid fa-user fa-xs"></i> الاسم الحالي</span>
                                    <span class="info-value"><?= htmlspecialchars($row['customer_name'] ?? '—') ?></span>
                                </div>
                                <div class="info-row field-phone-row">
                                    <span class="info-label"><i class="fa-solid fa-phone fa-xs"></i> الهاتف</span>
                                    <span class="info-value phone-value"><?= htmlspecialchars($row['customer_phone'] ?? '—') ?></span>
                                </div>
                                <div class="info-row field-email-row">
                                    <span class="info-label"><i class="fa-solid fa-envelope fa-xs"></i> البريد</span>
                                    <span class="info-value email-value"><?= htmlspecialchars($row['customer_email'] ?? '—') ?></span>
                                </div>
                                <div class="info-row field-address-row">
                                    <span class="info-label"><i class="fa-solid fa-location-dot fa-xs"></i> العنوان</span>
                                    <span class="info-value address-value"><?= htmlspecialchars($row['customer_address'] ?? '—') ?></span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div><!-- /.form-card-wrapper -->

        </main>
    </div>
</div>

<script src="../../includes/js/edit-customer.js"></script>
</body>
</html>