<?php
include_once '../../includes/modules/secureSessions.php';
include_once '../../includes/templates/summonSidebar.php';
include_once '../../includes/model/fetchVendorInfo.php'; // returns vendor data if belongs to user
include_once '../../includes/model/fetchPermission.php'; // returns vendor data if belongs to user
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
    $permission = fetchPermission($_SESSION['eid'], 'edit_vendor');
    $isEmployee = true;
} else {
    $uid   = $_SESSION['uid'];
    $isEmployee = false;
}
$vid   = filter_var($_GET['i'] ?? 0, FILTER_SANITIZE_NUMBER_INT);

// Fetch vendor data (ensures it belongs to current user)
$result = fetchVendorInfo($vid, $uid);
$row    = mysqli_fetch_assoc($result);

if (!$row) {
    $_SESSION['errorLog'] = 'المورد غير موجود';
    header('Location: ../vendors/');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إحكام — تعديل مورد</title>
    <link rel="shortcut icon" href="../../assets/e7kam_icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/main.css">
    <link rel="stylesheet" href="../../css/edit-vendor.css">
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
        <?php summonSidebar('vendors', $isEmployee); ?>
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

    <?php
    if(@$permission === 0) {
        exit;
    }
    ?>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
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
                    <a href="../vendors/">الموردين</a>
                    <span class="sep"><i class="fa-solid fa-chevron-left fa-xs"></i></span>
                    <span>تعديل مورد</span>
                </div>
            </div>
            <div class="topbar-left">
                <span class="topbar-date"><i class="fa-regular fa-calendar-days"></i> <?= date('d / m / Y') ?></span>
                <a href="../../includes/control/handleLogout.php" class="topbar-icon-btn" data-tooltip="تسجيل الخروج">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </header>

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
                        تعديل: <?= htmlspecialchars($row['vendor_name'] ?? 'مورد') ?>
                    </h1>
                    <p class="page-header-subtitle">قم بتعديل بيانات المورد ثم احفظ التغييرات</p>
                </div>
                <div class="page-header-actions">
                    <a href="../vendors/" class="btn btn-outline">
                        <i class="fa-solid fa-arrow-right"></i> العودة للموردين
                    </a>
                </div>
            </div>

            <!-- Form Card -->
            <div class="form-card-wrapper">
                <div class="card vendor-form-card">

                    <div class="card-header">
                        <div>
                            <div class="card-title">
                                <i class="fa-solid fa-pen-to-square" style="color:var(--brand-accent);margin-left:var(--space-2)"></i>
                                بيانات المورد
                            </div>
                            <div class="card-subtitle">الحقول المميزة بـ <span style="color:var(--status-danger)">*</span> إلزامية</div>
                        </div>
                        <!-- Vendor ID badge -->
                        <span class="badge badge-neutral">
                            <i class="fa-solid fa-fingerprint fa-xs"></i>
                            رقم المورد: <?= htmlspecialchars($vid) ?>
                        </span>
                    </div>

                    <div class="card-body">
                        <form action="../../includes/control/handleEditVendor.php" method="POST" class="vendor-form" id="vendorForm" novalidate>

                            <!-- Vendor Name (navy) -->
                            <div class="form-group field-name">
                                <label class="form-label" for="vendor_name">
                                    <span class="field-label-icon"><i class="fa-solid fa-truck"></i></span>
                                    اسم المورد
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-truck"></i></span>
                                    <input type="text" id="vendor_name" name="vendor_name"
                                           class="form-control" placeholder="أدخل اسم المورد"
                                           value="<?= htmlspecialchars($row['vendor_name'] ?? '') ?>"
                                           required autofocus autocomplete="off">
                                </div>
                            </div>

                            <!-- Phone (info blue) -->
                            <div class="form-group field-phone">
                                <label class="form-label" for="vendor_phone">
                                    <span class="field-label-icon"><i class="fa-solid fa-phone"></i></span>
                                    رقم الهاتف
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-phone"></i></span>
                                    <input type="tel" id="vendor_phone" name="vendor_phone"
                                           class="form-control" placeholder="٠١٢٣٤٥٦٧٨٩"
                                           value="<?= htmlspecialchars($row['vendor_phone'] ?? '') ?>"
                                           required autocomplete="off">
                                </div>
                            </div>

                            <!-- Product (neutral) -->
                            <div class="form-group field-product">
                                <label class="form-label" for="vendor_product">
                                    <span class="field-label-icon"><i class="fa-solid fa-box"></i></span>
                                    المنتج / البيان
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-box"></i></span>
                                    <input type="text" id="vendor_product" name="vendor_product"
                                           class="form-control" placeholder="مثال: مواد غذائية"
                                           value="<?= htmlspecialchars($row['vendor_product'] ?? 'لم يتم تسجيل البيان') ?>">
                                </div>
                            </div>

                            <!-- Company (neutral) -->
                            <div class="form-group field-company">
                                <label class="form-label" for="vendor_company">
                                    <span class="field-label-icon"><i class="fa-solid fa-building"></i></span>
                                    الشركة
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-building"></i></span>
                                    <input type="text" id="vendor_company" name="vendor_company"
                                           class="form-control" placeholder="اسم الشركة"
                                           value="<?= htmlspecialchars($row['vendor_company'] ?? 'لم يتم تسجيل البيان') ?>">
                                </div>
                            </div>

                            <!-- Hidden fields -->
                            <input type="hidden" name="vendor_author" value="<?= htmlspecialchars($uid) ?>">
                            <input type="hidden" name="vendor_id" value="<?= htmlspecialchars($vid) ?>">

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
                                <a href="../vendors/" class="btn btn-ghost btn-lg">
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
                                معلومات المورد
                            </div>
                        </div>
                        <div class="card-body tips-body">

                            <!-- Current values summary -->
                            <div class="vendor-info-summary">
                                <div class="info-row">
                                    <span class="info-label"><i class="fa-solid fa-truck fa-xs"></i> الاسم الحالي</span>
                                    <span class="info-value"><?= htmlspecialchars($row['vendor_name'] ?? '—') ?></span>
                                </div>
                                <div class="info-row field-phone-row">
                                    <span class="info-label"><i class="fa-solid fa-phone fa-xs"></i> الهاتف</span>
                                    <span class="info-value phone-value"><?= htmlspecialchars($row['vendor_phone'] ?? '—') ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fa-solid fa-box fa-xs"></i> المنتج</span>
                                    <span class="info-value"><?= htmlspecialchars($row['vendor_product'] ?? '—') ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fa-solid fa-building fa-xs"></i> الشركة</span>
                                    <span class="info-value"><?= htmlspecialchars($row['vendor_company'] ?? '—') ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fa-regular fa-calendar fa-xs"></i> تاريخ الإضافة</span>
                                    <span class="info-value"><?= htmlspecialchars($row['created_at'] ?? '—') ?></span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div><!-- /.form-card-wrapper -->

        </main>
    </div>
</div>

<script src="../../includes/js/edit-vendor.js"></script>
</body>
</html>