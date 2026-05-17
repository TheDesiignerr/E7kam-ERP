<?php
include_once '../../includes/modules/secureSessions.php';
include_once '../../includes/templates/summonSidebar.php';
include_once '../../includes/model/fetchPermission.php';
@sSessionStart();

if(!$_SESSION['username']) {
    $_SESSION['errorLog'] = 'تم رفض الوصول، يرجى تسجيل الدخول';
    header('Location: ../../');
    exit;
}

if(isset($_SESSION['errorLog'])) {
    echo '<script>alert("'.$_SESSION['errorLog'].'");</script>';
    unset($_SESSION['errorLog']);
}

$user = $_SESSION['username'];
$phone = $_SESSION['phone'];
if(@$_SESSION['eid']) {
    $uid   = $_SESSION['oid'];
    $permission = fetchPermission($_SESSION['eid'], 'add_vendor');
    $isEmployee = true;
} else {
    $uid   = $_SESSION['uid'];
    $isEmployee = false;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إحكام — إضافة مورد</title>
    <link rel="shortcut icon" href="../../assets/e7kam_icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/main.css">
    <link rel="stylesheet" href="../../css/vendors.css">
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
        <?php summonSidebar('addVendor', $isEmployee); ?>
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
                    <span>إضافة مورد</span>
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

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-info">
                    <h1 class="page-header-title">إضافة مورد جديد</h1>
                    <p class="page-header-subtitle">أدخل بيانات المورد لإضافته إلى القائمة</p>
                </div>
                <div class="page-header-actions">
                    <a href="../vendors/" class="btn btn-outline">
                        <i class="fa-solid fa-arrow-right"></i> العودة للموردين
                    </a>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card" style="max-width: 700px;">
                <div class="card-header">
                    <div>
                        <div class="card-title">
                            <i class="fa-solid fa-truck" style="color:var(--brand-accent); margin-left:var(--space-2);"></i>
                            بيانات المورد
                        </div>
                        <div class="card-subtitle">الحقول المميزة بـ <span style="color:var(--status-danger);">*</span> إلزامية</div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="../../includes/control/handleAddVendor.php" method="POST" class="vendor-form" id="vendorForm" novalidate>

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
                                       class="form-control" placeholder="مثال: مواد غذائية">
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
                                       class="form-control" placeholder="اسم الشركة">
                            </div>
                        </div>

                        <!-- Hidden author -->
                        <input type="hidden" name="vendor_author" value="<?= htmlspecialchars($uid) ?>">

                        <!-- Form actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-accent btn-lg" id="submitBtn">
                                <i class="fa-solid fa-floppy-disk"></i>
                                حفظ المورد
                            </button>
                            <button type="reset" class="btn btn-outline btn-lg" id="resetBtn">
                                <i class="fa-solid fa-rotate-left"></i>
                                إعادة تعيين
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>
</div>

<script src="../../includes/js/add-vendor.js"></script>
</body>
</html>