<?php
include_once '../../includes/modules/secureSessions.php';
include_once '../../includes/templates/summonSidebar.php';
include_once '../../includes/model/fetchProductInfo.php';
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
    $permission = fetchPermission($_SESSION['eid'], 'edit_product');
    $isEmployee = true;
} else {
    $uid   = $_SESSION['uid'];
    $isEmployee = false;
}
$pid   = filter_var(@$_GET['i'], FILTER_SANITIZE_NUMBER_INT);

$table = fetchProductInfo($pid, $uid);
$row   = mysqli_fetch_assoc($table);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إحكام — تعديل منتج</title>
    <link rel="shortcut icon" href="../../assets/e7kam_icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/main.css">
    <link rel="stylesheet" href="../../css/product.css"><!-- reuses same color system -->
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

        <?php summonSidebar('inventory', $isEmployee) ?>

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
        <?php
            if(@$permission === 0) {
                exit;
            }
            ?>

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
                    <a href="../inventory/">المخزون</a>
                    <span class="sep"><i class="fa-solid fa-chevron-left fa-xs"></i></span>
                    <span>تعديل منتج</span>
                </div>
            </div>
            <div class="topbar-left">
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

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-info">
                    <h1 class="page-header-title">
                        تعديل: <?= htmlspecialchars($row['product_name'] ?? 'منتج') ?>
                    </h1>
                    <p class="page-header-subtitle">قم بتعديل بيانات المنتج ثم احفظ التغييرات</p>
                </div>
                <div class="page-header-actions">
                    <a href="../inventory/" class="btn btn-outline">
                        <i class="fa-solid fa-arrow-right"></i>
                        العودة للمخزون
                    </a>
                </div>
            </div>

            <!-- ── Form Card ───────────────────────────────── -->
            <div class="form-card-wrapper">
                <div class="card product-form-card">

                    <div class="card-header">
                        <div>
                            <div class="card-title">
                                <i class="fa-solid fa-pen-to-square" style="color:var(--brand-accent);margin-left:var(--space-2)"></i>
                                بيانات المنتج
                            </div>
                            <div class="card-subtitle">الحقول المميزة بـ <span style="color:var(--status-danger)">*</span> إلزامية</div>
                        </div>
                        <!-- Product ID badge -->
                        <span class="badge badge-neutral">
                            <i class="fa-solid fa-fingerprint fa-xs"></i>
                            رقم المنتج: <?= htmlspecialchars($pid) ?>
                        </span>
                    </div>

                    <div class="card-body">
                        <form action="../../includes/control/handleEditProduct.php" method="POST" class="product-form" id="productForm" novalidate>

                            <!-- ── Product Name (navy/brand) ──────────── -->
                            <div class="form-group field-name">
                                <label class="form-label" for="product_name">
                                    <span class="field-label-icon"><i class="fa-solid fa-tag"></i></span>
                                    اسم المنتج
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-tag"></i></span>
                                    <input
                                        type="text"
                                        id="product_name"
                                        name="product_name"
                                        class="form-control"
                                        placeholder="أدخل اسم المنتج"
                                        value="<?= htmlspecialchars($row['product_name'] ?? '') ?>"
                                        autofocus
                                        required
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <!-- ── Product Barcode (navy/brand) ──────────── -->
                            <div class="form-group field-name">
                                <label class="form-label" for="product_code">
                                    <span class="field-label-icon"><i class="fa-solid fa-barcode"></i></span>
                                    كود المنتج
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-barcode"></i></span>
                                    <input
                                        type="text"
                                        id="product_name"
                                        name="product_code"
                                        class="form-control"
                                        placeholder="أدخل كود المنتج"
                                        value="<?= htmlspecialchars($row['product_barcode'] ?? '') ?>"
                                        autofocus
                                        required
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <!-- ── Price row divider ──────────────────── -->
                            <div class="price-row-header">التسعير</div>

                            <!-- ── Cost + Sell Price (red / green) ───── -->
                            <div class="form-row">

                                <!-- Cost — red -->
                                <div class="form-group field-cost">
                                    <label class="form-label" for="product_cost">
                                        <span class="field-label-icon"><i class="fa-solid fa-arrow-trend-down"></i></span>
                                        التكلفة
                                        <span class="required">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-icon"><i class="fa-solid fa-arrow-trend-down"></i></span>
                                        <input
                                            type="number"
                                            id="product_cost"
                                            name="product_cost"
                                            class="form-control"
                                            step="0.01"
                                            min="0"
                                            placeholder="0.00"
                                            value="<?= htmlspecialchars($row['product_cost'] ?? '') ?>"
                                            required
                                        >
                                        <span class="input-suffix">ج.م</span>
                                    </div>
                                </div>

                                <!-- Sell Price — green -->
                                <div class="form-group field-price">
                                    <label class="form-label" for="product_price">
                                        <span class="field-label-icon"><i class="fa-solid fa-arrow-trend-up"></i></span>
                                        سعر البيع
                                        <span class="required">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-icon"><i class="fa-solid fa-arrow-trend-up"></i></span>
                                        <input
                                            type="number"
                                            id="product_price"
                                            name="product_price"
                                            class="form-control"
                                            step="0.01"
                                            min="0"
                                            placeholder="0.00"
                                            value="<?= htmlspecialchars($row['product_price'] ?? '') ?>"
                                            required
                                        >
                                        <span class="input-suffix">ج.م</span>
                                    </div>
                                </div>

                            </div><!-- /.form-row -->

                            <!-- ── Profit Preview ─────────────────────── -->
                            <div class="profit-preview" id="profitPreview">
                                <i class="fa-solid fa-chart-line"></i>
                                <span id="profitLabel">جارٍ حساب هامش الربح...</span>
                            </div>

                            <!-- ── Quantity (blue) ────────────────────── -->
                            <div class="form-group field-qty form-group-qty">
                                <label class="form-label" for="product_quantity">
                                    <span class="field-label-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                                    الكمية الحالية
                                </label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                                    <input
                                        type="number"
                                        id="product_quantity"
                                        name="product_quantity"
                                        class="form-control"
                                        min="0"
                                        placeholder="0"
                                        value="<?= htmlspecialchars($row['product_quantity'] ?? 0) ?>"
                                    >
                                    <span class="input-suffix">قطعة</span>
                                </div>
                                <span class="form-hint">تعديل الكمية يؤثر مباشرة على المخزون</span>
                            </div>

                            <!-- Hidden fields -->
                            <input type="hidden" name="product_author" value="<?= $_SESSION['uid'] ?>">
                            <input type="hidden" name="product_id"     value="<?= htmlspecialchars($pid) ?>">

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
                                <a href="../inventory/" class="btn btn-ghost btn-lg">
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
                                معلومات المنتج
                            </div>
                        </div>
                        <div class="card-body tips-body">

                            <!-- Current values summary -->
                            <div class="product-info-summary">
                                <div class="info-row">
                                    <span class="info-label"><i class="fa-solid fa-tag fa-xs"></i> الاسم الحالي</span>
                                    <span class="info-value"><?= htmlspecialchars($row['product_name'] ?? '—') ?></span>
                                </div>
                                <div class="info-row field-cost-row">
                                    <span class="info-label"><i class="fa-solid fa-arrow-trend-down fa-xs"></i> التكلفة</span>
                                    <span class="info-value cost-value"><?= number_format((float)($row['product_cost'] ?? 0), 2) ?> ج.م</span>
                                </div>
                                <div class="info-row field-price-row">
                                    <span class="info-label"><i class="fa-solid fa-arrow-trend-up fa-xs"></i> سعر البيع</span>
                                    <span class="info-value price-value"><?= number_format((float)($row['product_price'] ?? 0), 2) ?> ج.م</span>
                                </div>
                                <div class="info-row field-qty-row">
                                    <span class="info-label"><i class="fa-solid fa-boxes-stacked fa-xs"></i> الكمية</span>
                                    <span class="info-value qty-value"><?= htmlspecialchars($row['product_quantity'] ?? 0) ?> قطعة</span>
                                </div>
                            </div>

                            <div class="tip-item">
                                <div class="tip-icon" style="background:var(--status-warning-bg);color:var(--status-warning)">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </div>
                                <div class="tip-text">التعديل يؤثر على جميع التقارير والحسابات المرتبطة بهذا المنتج.</div>
                            </div>

                        </div>
                    </div>
                </div>

            </div><!-- /.form-card-wrapper -->

        </main>
    </div>
</div>

<script src="../../includes/js/product.js"></script>
</body>
</html>