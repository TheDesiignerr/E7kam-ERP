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

$errorMsg = '';
if(isset($_SESSION['errorLog'])) {
    $errorMsg = $_SESSION['errorLog'];
    unset($_SESSION['errorLog']);
}

$user  = $_SESSION['username'];
$phone = $_SESSION['phone'];
if(@$_SESSION['eid']) {
    $uid   = $_SESSION['oid'];
    $permission = fetchPermission($_SESSION['eid'], 'add_product');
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
    <title>إحكام — إضافة منتج</title>
    <link rel="shortcut icon" href="../../assets/e7kam_icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/main.css">
    <link rel="stylesheet" href="../../css/product.css">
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

        <?php summonSidebar('addProduct', $isEmployee) ?>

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
                    <span>إضافة منتج</span>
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
                    <h1 class="page-header-title">إضافة منتج جديد</h1>
                    <p class="page-header-subtitle">أدخل بيانات المنتج لإضافته إلى المخزون</p>
                </div>
                <div class="page-header-actions">
                    <a href="../inventory/" class="btn btn-outline">
                        <i class="fa-solid fa-warehouse"></i>
                        عرض المخزون
                    </a>
                </div>
            </div>

            <!-- ── Form Card ───────────────────────────────── -->
            <div class="form-card-wrapper">
                <div class="card product-form-card">

                    <div class="card-header">
                        <div>
                            <div class="card-title">
                                <i class="fa-solid fa-cube" style="color:var(--brand-accent);margin-left:var(--space-2)"></i>
                                بيانات المنتج
                            </div>
                            <div class="card-subtitle">الحقول المميزة بـ <span style="color:var(--status-danger)">*</span> إلزامية</div>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="../../includes/control/handleAddProduct.php" method="POST" class="product-form" id="productForm" novalidate>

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
                                        placeholder="مثال: شاشة سامسونج 27 بوصة"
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
                                        placeholder="مثال:01548970468046879"
                                        required
                                        autocomplete="off"
                                    >
                                </div>
                            </div>

                            <!-- ── Price row divider ──────────────────── -->
                            <div class="price-row-header">التسعير</div>

                            <!-- ── Cost + Sell Price (red / green) ───── -->
                            <div class="form-row">

                                <!-- Cost — red: money going OUT -->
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
                                            required
                                        >
                                        <span class="input-suffix">ج.م</span>
                                    </div>
                                </div>

                                <!-- Sell Price — green: money coming IN -->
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
                                            required
                                        >
                                        <span class="input-suffix">ج.م</span>
                                    </div>
                                </div>

                            </div><!-- /.form-row -->

                            <!-- ── Profit Preview ─────────────────────── -->
                            <div class="profit-preview" id="profitPreview">
                                <i class="fa-solid fa-chart-line"></i>
                                <span id="profitLabel">أدخل التكلفة وسعر البيع لعرض هامش الربح</span>
                            </div>

                            <!-- ── Quantity (blue/info) ───────────────── -->
                            <div class="form-group field-qty form-group-qty">
                                <label class="form-label" for="product_quantity">
                                    <span class="field-label-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                                    الكمية الابتدائية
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
                                    >
                                    <span class="input-suffix">قطعة</span>
                                </div>
                                <span class="form-hint">اتركها صفر إذا لم تُضَف للمخزون بعد</span>
                            </div>

                            <!-- Hidden author -->
                            <input type="hidden" name="product_author" value="<?= $uid ?>">

                            <!-- ── Actions ────────────────────────────── -->
                            <div class="form-actions">
                                <button type="submit" class="btn btn-accent btn-lg" id="submitBtn">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    حفظ المنتج
                                </button>
                                <button type="reset" class="btn btn-outline btn-lg" id="resetBtn">
                                    <i class="fa-solid fa-rotate-left"></i>
                                    إعادة تعيين
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- ── Tips Sidebar ────────────────────────── -->
                <div class="form-tips">
                    <div class="tips-card card">
                        <div class="card-header">
                            <div class="card-title">
                                <i class="fa-solid fa-lightbulb" style="color:var(--brand-accent);margin-left:var(--space-2)"></i>
                                تلميحات
                            </div>
                        </div>
                        <div class="card-body tips-body">
                            <div class="tip-item">
                                <div class="tip-icon" style="background:rgba(26,39,68,.08);color:var(--brand-primary)">
                                    <i class="fa-solid fa-tag"></i>
                                </div>
                                <div class="tip-text">استخدم اسمًا واضحًا ومميزًا لكل منتج لتسهيل البحث لاحقًا.</div>
                            </div>
                            <div class="tip-item">
                                <div class="tip-icon" style="background:rgba(185,28,28,.08);color:#B91C1C">
                                    <i class="fa-solid fa-arrow-trend-down"></i>
                                </div>
                                <div class="tip-text">التكلفة هي ما دفعته للمورد — باللون الأحمر لأنه مال يخرج.</div>
                            </div>
                            <div class="tip-item">
                                <div class="tip-icon" style="background:var(--status-success-bg);color:var(--status-success)">
                                    <i class="fa-solid fa-arrow-trend-up"></i>
                                </div>
                                <div class="tip-text">سعر البيع باللون الأخضر — تأكد أنه أعلى من التكلفة.</div>
                            </div>
                            <div class="tip-item">
                                <div class="tip-icon" style="background:var(--status-info-bg);color:var(--status-info)">
                                    <i class="fa-solid fa-boxes-stacked"></i>
                                </div>
                                <div class="tip-text">يمكنك تحديث الكمية لاحقًا من المخزون عند استلام الشحنات.</div>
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