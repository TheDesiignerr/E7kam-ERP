<?php
require_once '../../includes/modules/secureSessions.php';
require_once '../../includes/templates/summonSidebar.php';
require_once '../../includes/model/fetchPermission.php';
require_once '../../includes/model/fetchLatestSales.php';
require_once '../../includes/model/calcLowStock.php';
require_once '../../includes/model/calcProfit.php';
require_once '../../includes/model/calcMonthlySales.php';
require_once '../../includes/model/calcMonthlyPurchases.php';
require_once '../../includes/model/calcDailySales.php';
require_once '../../includes/model/calcDailyPurchases.php';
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
    $permission = fetchPermission($_SESSION['eid'], 'view_dashboard');
    $isEmployee = true;
} else {
    $uid   = $_SESSION['uid'];
    $isEmployee = false;
}

$dailyPurchases   = calcDailyPurchases($uid);
$dailySales       = calcDailySales($uid);
$monthlyPurchases = calcMonthlyPurchases($uid);
$monthlySales     = calcMonthlySales($uid);
$totalProfit      = calcProfit($uid);

$latestSales = fetchLatestSales($uid);
$lowStock    = lowStockTable($uid);

// Count low stock items for badge (still used in widget)
$lowStockRows = [];
$tempStock = lowStockTable($uid);
while($r = mysqli_fetch_assoc($tempStock)) $lowStockRows[] = $r;
$lowStockCount = count($lowStockRows);

$latestSalesRows = [];
while($r = mysqli_fetch_assoc($latestSales)) $latestSalesRows[] = $r;

$today = date('d / m / Y');

/* ── Color-coding helpers ────────────────────────────────── */
function saleRowClass(float $price): string {
    if ($price >= 5000) return 'row-tier-high';
    if ($price >= 1000) return 'row-tier-mid';
    return 'row-tier-low';
}
function saleAmountClass(float $price): string {
    if ($price >= 5000) return 'amount-high';
    if ($price >= 1000) return 'amount-mid';
    return 'amount-low';
}

function stockSeverity(int $qty): array {
    if ($qty <= 2) return ['badge-danger',  'row-stock-critical', 'fa-circle-exclamation'];
    if ($qty <= 5) return ['badge-warning', 'row-stock-warning',  'fa-triangle-exclamation'];
    return             ['badge-info',    'row-stock-caution',  'fa-arrow-down'];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إحكام — لوحة التحكم</title>
    <link rel="shortcut icon" href="../../assets/e7kam_icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/main.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
</head>
<body>

<!-- ── Mobile Sidebar Overlay ─────────────────────────────── -->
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

        <?php summonSidebar('dashboard', $isEmployee) ?>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-user-avatar">
                    <?= mb_substr($user, 0, 1) ?>
                </div>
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
                    <span>لوحة التحكم</span>
                </div>
            </div>
            <div class="topbar-left">
                <span class="topbar-date">
                    <i class="fa-regular fa-calendar-days"></i>
                    <?= $today ?>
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
                    <h1 class="page-header-title">لوحة التحكم</h1>
                    <p class="page-header-subtitle">نظرة عامة على أداء المبيعات والمخزون</p>
                </div>
                <div class="page-header-actions">
                    <a href="../sales/addSale.php" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i>
                        عملية بيع
                    </a>
                    <a href="../purchases/addPurchase.php" class="btn btn-outline">
                        <i class="fa-solid fa-cart-plus"></i>
                        عملية شراء
                    </a>
                </div>
            </div>

            <!-- ── Stat Cards ──────────────────────────────── -->
            <div class="grid-stat dash-stats">

                <div class="stat-card stat-card-daily-purchases">
                    <div class="stat-card-icon warning">
                        <i class="fa-solid fa-cart-arrow-down"></i>
                    </div>
                    <div class="stat-card-info">
                        <div class="stat-card-label">مشتريات اليوم</div>
                        <div class="stat-card-value">
                            <?= $dailyPurchases ?>
                            <span class="stat-currency">ج.م</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card stat-card-daily-sales">
                    <div class="stat-card-icon success">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                    <div class="stat-card-info">
                        <div class="stat-card-label">مبيعات اليوم</div>
                        <div class="stat-card-value">
                            <?= $dailySales ?>
                            <span class="stat-currency">ج.م</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card stat-card-monthly-purchases">
                    <div class="stat-card-icon info">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div class="stat-card-info">
                        <div class="stat-card-label">مشتريات الشهر</div>
                        <div class="stat-card-value">
                            <?= $monthlyPurchases ?>
                            <span class="stat-currency">ج.م</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card stat-card-monthly-sales">
                    <div class="stat-card-icon accent">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div class="stat-card-info">
                        <div class="stat-card-label">مبيعات الشهر</div>
                        <div class="stat-card-value">
                            <?= $monthlySales ?>
                            <span class="stat-currency">ج.م</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card stat-card-profit">
                    <div class="stat-card-icon success">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <div class="stat-card-info">
                        <div class="stat-card-label">إجمالي الربح</div>
                        <div class="stat-card-value">
                            <?= $totalProfit ?>
                            <span class="stat-currency">ج.م</span>
                        </div>
                    </div>
                    <div class="profit-shine"></div>
                </div>

            </div>

            <!-- ── Widgets Row ─────────────────────────────── -->
            <div class="dash-widgets">

                <!-- Latest Sales -->
                <div class="card dash-widget">
                    <div class="card-header">
                        <div>
                            <div class="card-title">
                                <i class="fa-solid fa-receipt widget-title-icon"></i>
                                آخر المبيعات
                            </div>
                            <div class="card-subtitle">أحدث العمليات المسجّلة</div>
                        </div>
                        <a href="../sales/" class="btn btn-ghost btn-sm">
                            عرض الكل
                            <i class="fa-solid fa-arrow-left fa-xs"></i>
                        </a>
                    </div>

                    <?php if(empty($latestSalesRows)): ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fa-solid fa-receipt fa-lg" style="color:var(--text-muted)"></i>
                        </div>
                        <div class="empty-state-title">لا توجد مبيعات بعد</div>
                        <div class="empty-state-desc">ستظهر هنا أحدث المبيعات المسجّلة</div>
                    </div>
                    <?php else: ?>

                    <!-- Legend -->
                    <div class="table-legend">
                        <span class="legend-item legend-high"><i class="fa-solid fa-circle fa-xs"></i> ٥٠٠٠+</span>
                        <span class="legend-item legend-mid"><i class="fa-solid fa-circle fa-xs"></i> ١٠٠٠–٤٩٩٩</span>
                        <span class="legend-item legend-low"><i class="fa-solid fa-circle fa-xs"></i> أقل من ١٠٠٠</span>
                    </div>

                    <div class="table-wrapper" style="border:none; border-radius:0;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>المنتج</th>
                                    <th>الكمية</th>
                                    <th>الإجمالي</th>
                                    <th>التاريخ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($latestSalesRows as $row):
                                    $price    = $row['sale_price'];
                                    $rowClass = saleRowClass($price);
                                    $amtClass = saleAmountClass($price);
                                ?>
                                <tr class="<?= $rowClass ?>">
                                    <td>
                                        <span class="product-pill">
                                            <i class="fa-solid fa-box fa-xs"></i>
                                            <?= htmlspecialchars($row['sale_name']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-neutral"><?= number_format($row['sale_quantity']) ?> قطعة</span>
                                    </td>
                                    <td class="sale-amount <?= $amtClass ?>">
                                        <?= number_format($price) ?>
                                        <span class="currency-tag">ج.م</span>
                                    </td>
                                    <td class="muted">
                                        <i class="fa-regular fa-clock fa-xs"></i>
                                        <?= htmlspecialchars($row['created_at']) ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Low Stock Alerts -->
                <div class="card dash-widget dash-stock">
                    <div class="card-header">
                        <div>
                            <div class="card-title">
                                <i class="fa-solid fa-triangle-exclamation widget-title-icon warning-icon"></i>
                                تنبيهات المخزون
                            </div>
                            <div class="card-subtitle">
                                <?php if($lowStockCount > 0): ?>
                                    <span class="badge badge-danger"><?= $lowStockCount ?> منتج بمخزون منخفض</span>
                                <?php else: ?>
                                    <span class="badge badge-success">المخزون بحالة جيدة</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <a href="../inventory/" class="btn btn-ghost btn-sm">
                            المخزون
                            <i class="fa-solid fa-arrow-left fa-xs"></i>
                        </a>
                    </div>

                    <?php if(empty($lowStockRows)): ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fa-solid fa-circle-check fa-lg" style="color:var(--status-success)"></i>
                        </div>
                        <div class="empty-state-title">المخزون ممتاز</div>
                        <div class="empty-state-desc">جميع المنتجات بمستويات مخزون كافية</div>
                    </div>
                    <?php else: ?>

                    <!-- Legend -->
                    <div class="table-legend">
                        <span class="legend-item legend-critical"><i class="fa-solid fa-circle fa-xs"></i> حرج (١–٢)</span>
                        <span class="legend-item legend-warning-stock"><i class="fa-solid fa-circle fa-xs"></i> منخفض (٣–٥)</span>
                        <span class="legend-item legend-caution"><i class="fa-solid fa-circle fa-xs"></i> تحذير (٦+)</span>
                    </div>

                    <ul class="stock-alert-list">
                        <?php foreach($lowStockRows as $row):
                            $qty = (int)$row['product_quantity'];
                            [$badgeClass, $rowClass, $icon] = stockSeverity($qty);
                        ?>
                        <li class="stock-alert-item <?= $rowClass ?>">
                            <div class="stock-alert-info">
                                <span class="stock-alert-name">
                                    <i class="fa-solid fa-cube fa-xs"></i>
                                    <?= htmlspecialchars($row['product_name']) ?>
                                </span>
                            </div>
                            <span class="badge <?= $badgeClass ?>">
                                <i class="fa-solid <?= $icon ?> fa-xs"></i>
                                <?= $qty ?> قطعة
                            </span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>

            </div><!-- /.dash-widgets -->

            <!-- ── Quick Actions ──────────────────────────── -->
            <div class="quick-actions-grid">
                <a href="../inventory/addProduct.php" class="quick-action-card">
                    <div class="quick-action-icon primary">
                        <i class="fa-solid fa-cube"></i>
                    </div>
                    <span>إضافة منتج</span>
                </a>
                <a href="../sales/addSale.php" class="quick-action-card">
                    <div class="quick-action-icon success">
                        <i class="fa-solid fa-cash-register"></i>
                    </div>
                    <span>تسجيل مبيعة</span>
                </a>
                <a href="../purchases/addPurchase.php" class="quick-action-card">
                    <div class="quick-action-icon warning">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                    </div>
                    <span>تسجيل مشتريات</span>
                </a>
                <a href="../inventory/" class="quick-action-card">
                    <div class="quick-action-icon info">
                        <i class="fa-solid fa-warehouse"></i>
                    </div>
                    <span>المخزون</span>
                </a>
                <a href="../customers/" class="quick-action-card">
                    <div class="quick-action-icon accent">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <span>العملاء</span>
                </a>
                <a href="../stats/" class="quick-action-card">
                    <div class="quick-action-icon primary">
                        <i class="fa-solid fa-chart-bar"></i>
                    </div>
                    <span>الحسابات</span>
                </a>
            </div>

        </main><!-- /.page-content -->
    </div><!-- /.main-content -->
</div><!-- /.app-shell -->

<script src="../../includes/js/dashboard.js"></script>
</body>
</html>