<?php
include_once '../../includes/modules/secureSessions.php';
include_once '../../includes/templates/summonSidebar.php';
include_once '../../includes/model/fetchEmployee.php';          // to get employee name
include_once '../../includes/model/fetchEmployeePermissions.php'; // to get current permissions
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
$uid   = $_SESSION['uid'];
$isEmployee = false;
$eid   = filter_var($_GET['i'] ?? 0, FILTER_SANITIZE_NUMBER_INT);

// Fetch employee data (ensure it belongs to current user)
$empResult = fetchEmployee($uid, $eid);
$employee = mysqli_fetch_assoc($empResult);
if (!$employee) {
    $_SESSION['errorLog'] = 'العامل غير موجود';
    header('Location: ../employees/');
    exit;
}

// Fetch current permissions (or defaults)
$permResult = fetchEmployeePermissions($eid);
$perms = $permResult ? mysqli_fetch_assoc($permResult) : [];

// Define permission groups for display
$viewPermissions = [
    'view_dashboard' => 'لوحة التحكم',
    'view_inventory' => 'المخزون',
    'view_sales'     => 'المبيعات',
    'view_purchases' => 'المشتريات',
    'view_reports'   => 'التقارير',
    'view_customers' => 'العملاء',
    'view_vendors' => 'الموردين',
];

$productPermissions = [
    'add_product'  => 'إضافة منتج',
    'edit_product' => 'تعديل منتج',
    'drop_product' => 'حذف منتج',
];

$vendorPermissions = [
    'add_vendor'  => 'إضافة مورد',
    'edit_vendor' => 'تعديل مورد',
    'drop_vendor' => 'حذف مورد',
];

$customerPermissions = [
    'add_customer'  => 'إضافة عميل',
    'edit_customer' => 'تعديل عميل',
    'drop_customer' => 'حذف عميل',
];

$salePermissions = [
    'add_sale'  => 'تسجيل مبيعة',
    'drop_sale' => 'حذف مبيعة',
];

$purchasePermissions = [
    'add_purchase'  => 'تسجيل مشتريات',
    'drop_purchase' => 'حذف مشتريات',
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إحكام — صلاحيات العامل</title>
    <link rel="shortcut icon" href="../../assets/e7kam_icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/main.css">
    <link rel="stylesheet" href="../../css/permission-employee.css">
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
        <?php
            if(@$permission === 0) {
                exit;
            }
            ?>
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
                    <span>صلاحيات: <?= htmlspecialchars($employee['employee_name']) ?></span>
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
                    <h1 class="page-header-title">صلاحيات العامل</h1>
                    <p class="page-header-subtitle">
                        <?= htmlspecialchars($employee['employee_name']) ?> — رقم الهاتف: <?= htmlspecialchars($employee['employee_phone']) ?>
                    </p>
                </div>
                <div class="page-header-actions">
                    <a href="../employees/" class="btn btn-outline">
                        <i class="fa-solid fa-arrow-right"></i> العودة للعمال
                    </a>
                </div>
            </div>

            <!-- Permissions Form Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fa-solid fa-lock" style="color:var(--brand-accent); margin-left:var(--space-2);"></i>
                        تعديل الصلاحيات
                    </div>
                    <div class="card-subtitle">حدد الصلاحيات التي تريد منحها لهذا العامل</div>
                </div>
                <div class="card-body">
                    <form action="../../includes/control/handleEmployeePermissions.php" method="POST" id="permForm">

                        <input type="hidden" name="employee_id" value="<?= $eid ?>">

                        <!-- VIEW PERMISSIONS -->
                        <div class="permission-group">
                            <h3 class="group-title">صلاحيات العرض</h3>
                            <div class="permission-grid">
                                <?php foreach ($viewPermissions as $key => $label): ?>
                                    <label class="permission-item">
                                        <input type="checkbox" name="<?= $key ?>" value="1"
                                            <?= isset($perms[$key]) && $perms[$key] ? 'checked' : '' ?>>
                                        <span class="permission-label"><?= $label ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- PRODUCT PERMISSIONS -->
                        <div class="permission-group">
                            <h3 class="group-title">المنتجات</h3>
                            <div class="permission-grid">
                                <?php foreach ($productPermissions as $key => $label): ?>
                                    <label class="permission-item">
                                        <input type="checkbox" name="<?= $key ?>" value="1"
                                            <?= isset($perms[$key]) && $perms[$key] ? 'checked' : '' ?>>
                                        <span class="permission-label"><?= $label ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- VENDOR PERMISSIONS -->
                        <div class="permission-group">
                            <h3 class="group-title">الموردين</h3>
                            <div class="permission-grid">
                                <?php foreach ($vendorPermissions as $key => $label): ?>
                                    <label class="permission-item">
                                        <input type="checkbox" name="<?= $key ?>" value="1"
                                            <?= isset($perms[$key]) && $perms[$key] ? 'checked' : '' ?>>
                                        <span class="permission-label"><?= $label ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- CUSTOMER PERMISSIONS -->
                        <div class="permission-group">
                            <h3 class="group-title">العملاء</h3>
                            <div class="permission-grid">
                                <?php foreach ($customerPermissions as $key => $label): ?>
                                    <label class="permission-item">
                                        <input type="checkbox" name="<?= $key ?>" value="1"
                                            <?= isset($perms[$key]) && $perms[$key] ? 'checked' : '' ?>>
                                        <span class="permission-label"><?= $label ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- SALE PERMISSIONS -->
                        <div class="permission-group">
                            <h3 class="group-title">المبيعات</h3>
                            <div class="permission-grid">
                                <?php foreach ($salePermissions as $key => $label): ?>
                                    <label class="permission-item">
                                        <input type="checkbox" name="<?= $key ?>" value="1"
                                            <?= isset($perms[$key]) && $perms[$key] ? 'checked' : '' ?>>
                                        <span class="permission-label"><?= $label ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- PURCHASE PERMISSIONS -->
                        <div class="permission-group">
                            <h3 class="group-title">المشتريات</h3>
                            <div class="permission-grid">
                                <?php foreach ($purchasePermissions as $key => $label): ?>
                                    <label class="permission-item">
                                        <input type="checkbox" name="<?= $key ?>" value="1"
                                            <?= isset($perms[$key]) && $perms[$key] ? 'checked' : '' ?>>
                                        <span class="permission-label"><?= $label ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-accent btn-lg">
                                <i class="fa-solid fa-floppy-disk"></i> حفظ الصلاحيات
                            </button>
                            <button type="reset" class="btn btn-outline btn-lg">
                                <i class="fa-solid fa-rotate-left"></i> إعادة تعيين
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="../../includes/js/permission-employee.js"></script>
</body>
</html>