<?php
include_once '../../includes/modules/secureSessions.php';
include_once '../../includes/templates/summonSidebar.php';
include_once '../../includes/model/fetchPermission.php';
include_once '../../includes/model/fetchVendors.php';
include_once '../../includes/model/searchVendors.php';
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
    $permission = fetchPermission($_SESSION['eid'], 'view_vendors');
    $isEmployee = true;
} else {
    $uid   = $_SESSION['uid'];
    $isEmployee = false;
}

$q     = $_GET['q'] ?? '';

// Determine if searching
$isSearch = !empty($q);
if ($isSearch) {
    $result = searchVendors($q, $uid);
} else {
    $result = fetchVendors($uid);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إحكام — الموردين</title>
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
        <?php summonSidebar('vendors', $isEmployee); // highlight vendors section ?>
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
                    <span>الموردين</span>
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
                    <h1 class="page-header-title">الموردين</h1>
                    <p class="page-header-subtitle">إدارة بيانات الموردين والتعاملات</p>
                </div>
                <div class="page-header-actions">
                    <a href="../vendors/addVendor.php" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i> إضافة مورد
                    </a>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="search-bar" style="margin-bottom: var(--space-6);">
                <form action="" method="GET">
                    <span class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="q" placeholder="بحث باسم المورد أو رقم الهاتف..." class="form-control" value="<?= htmlspecialchars($q) ?>">
                    <button type="submit" class="btn btn-primary btn-sm">بحث</button>
                </form>
                <a href="./" class="btn btn-outline btn-sm">إظهار الكل</a>
            </div>

            <!-- Vendors Table -->
            <div class="card">
                <div class="table-wrapper">
                    <table class="data-table vendors-table">
                        <thead>
                            <tr>
                                <th>اسم المورد</th>
                                <th>رقم الهاتف</th>
                                <th>المنتج / البيان</th>
                                <th>الشركة</th>
                                <th>تاريخ الإضافة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td>
                                            <span class="vendor-name">
                                                <i class="fa-solid fa-truck" style="color: var(--text-muted); margin-left: var(--space-2);"></i>
                                                <?= htmlspecialchars($row['vendor_name']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">
                                                <i class="fa-solid fa-phone fa-xs"></i>
                                                <?= htmlspecialchars($row['vendor_phone']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-neutral">
                                                <i class="fa-solid fa-box fa-xs"></i>
                                                <?= htmlspecialchars($row['vendor_product']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-neutral">
                                                <i class="fa-solid fa-building fa-xs"></i>
                                                <?= htmlspecialchars($row['vendor_company']) ?>
                                            </span>
                                        </td>
                                        <td class="muted">
                                            <i class="fa-regular fa-calendar fa-xs"></i>
                                            <?= htmlspecialchars($row['created_at']) ?>
                                        </td>
                                        <td>
                                            <div class="table-actions">
                                                <a href="editVendor.php?i=<?= $row['id'] ?>" class="btn-icon btn-sm btn-outline" data-tooltip="تعديل">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <a href="../../includes/control/handleDropVendor.php?i=<?= $row['id'] ?>"
                                                   class="btn-icon btn-sm btn-danger-outline"
                                                   data-tooltip="حذف"
                                                   onclick="return confirm('هل أنت متأكد من حذف هذا المورد؟')">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="fa-solid fa-truck fa-lg"></i>
                                        </div>
                                        <div class="empty-state-title">لا يوجد موردين</div>
                                        <div class="empty-state-desc">أضف مورداً جديداً ليظهر هنا</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

<script src="../../includes/js/vendors.js"></script>
</body>
</html>