<?php

function editEmployeePermissions($eid, $viewDashboard, $viewInventory, $viewSales, $viewPurchases, $viewReports, $viewCustomers, $viewVendors, $addProduct, $editProduct, $dropProduct, $addVendor, $editVendor, $dropVendor, $addCustomer, $editCustomer, $dropCustomer, $addSale, $dropSale, $addPurchase, $dropPurchase) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    $q = "UPDATE employee_permissions SET
    view_dashboard = $viewDashboard,
    view_inventory = $viewInventory,
    view_sales = $viewSales,
    view_purchases = $viewPurchases,
    view_reports = $viewReports,
    view_customers = $viewCustomers,
    view_vendors = $viewVendors,
    add_product = $addProduct,
    edit_product = $editProduct,
    drop_product = $dropProduct,
    add_vendor = $addVendor,
    edit_vendor = $editVendor,
    drop_vendor = $dropVendor,
    add_customer = $addCustomer,
    edit_customer = $editCustomer,
    drop_customer = $dropCustomer,
    add_sale = $addSale,
    drop_sale = $dropSale,
    add_purchase = $addPurchase,
    drop_purchase = $dropPurchase WHERE employee_id = $eid";
    mysqli_query($conn, $q);

    @sSessionStart();
    $_SESSION['errorLog'] = 'تم تحديث الصلاحيات بنجاح!';
    header('Location: ../../view/employees/permissionEmployee.php?i='.$eid);
    exit;
}