<?php
function summonSidebar($activePage, $isEmployee) {


    $links = [
        'dashboard'   => ['href' => '../dashboard/',                           'label' => 'لوحة التحكم',   'icon' => 'fa-solid fa-house-chimney'],
        'addProduct'  => ['href' => '../inventory/addProduct.php',             'label' => 'إضافة منتج',    'icon' => 'fa-solid fa-cube'],
        'addCustomer' => ['href' => '../customers/addCustomer.php',            'label' => 'إضافة عميل',    'icon' => 'fa-solid fa-user-plus'],
        'addSale'     => ['href' => '../sales/addSale.php',                    'label' => 'عملية بيع',     'icon' => 'fa-solid fa-cash-register'],
        'addPurchase' => ['href' => '../purchases/addPurchase.php',            'label' => 'عملية شراء',    'icon' => 'fa-solid fa-truck-ramp-box'],
        'inventory'   => ['href' => '../inventory/',                           'label' => 'المخزون',       'icon' => 'fa-solid fa-warehouse'],
        'purchases'   => ['href' => '../purchases/',                           'label' => 'سجل المشتريات', 'icon' => 'fa-solid fa-cart-arrow-down'],
        'sales'       => ['href' => '../sales/',                               'label' => 'سجل المبيعات',  'icon' => 'fa-solid fa-chart-line'],
        'stats'       => ['href' => '../stats/',                               'label' => 'الحسابات',      'icon' => 'fa-solid fa-calculator'],
        'customers'   => ['href' => '../customers/',                           'label' => 'العملاء',        'icon' => 'fa-solid fa-address-book'],
        'employees'   => ['href' => '../employees/',                           'label' => 'العمال',        'icon' => 'fa-solid fa-user-group'],
        'addEmployee' => ['href' => '../employees/addEmployee.php',            'label' => 'إضافة عامل',    'icon' => 'fa-solid fa-user-plus'],
        'vendors'     => ['href' => '../vendors/',                             'label' => 'موردين',        'icon' => 'fa-solid fa-truck'],
        'addVendor'   => ['href' => '../vendors/addVendor.php',                'label' => 'إضافة مورد',    'icon' => 'fa-solid fa-truck-medical'],
        'settings'    => ['href' => '#', 'label' => 'إعدادات الحساب',  'icon' => 'fa-solid fa-user-gear'],
        'logout'      => ['href' => '../../includes/control/handleLogout.php', 'label' => 'تسجيل الخروج',  'icon' => 'fa-solid fa-right-from-bracket'],
    ];

    // Group links by section
    if($isEmployee === true) {
        $sections = [
            'الرئيسية'    => ['dashboard'],
            'العمليات'    => ['addProduct', 'addCustomer', 'addSale', 'addPurchase', 'addVendor'],
            'التقارير'    => ['inventory', 'purchases', 'sales', 'stats', 'customers', 'vendors'],
            'الحساب'    => ['logout'],
        ];
    } else {
        $sections = [
            'الرئيسية'    => ['dashboard'],
            'العمليات'    => ['addProduct', 'addCustomer', 'addSale', 'addPurchase', 'addVendor'],
            'التقارير'    => ['inventory', 'purchases', 'sales', 'stats', 'customers', 'vendors'],
            'العمال'    => ['employees', 'addEmployee'],
            'الحساب'    => ['logout'],
        ];
    }
    

    echo '<nav class="sidebar-nav">';

    foreach($sections as $sectionLabel => $keys) {
        echo '<div class="sidebar-section-label">' . $sectionLabel . '</div>';

        foreach($keys as $key) {
            $link   = $links[$key];
            $active = ($activePage === $key) ? ' active' : '';
            echo '
            <a href="' . $link['href'] . '" class="nav-item' . $active . '">
                <span class="nav-item-icon"><i class="' . $link['icon'] . '"></i></span>
                <span class="nav-item-label">' . $link['label'] . '</span>
            </a>';
        }
    }

    echo '</nav>';
}