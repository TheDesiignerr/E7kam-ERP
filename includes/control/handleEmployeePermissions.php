<?php

include_once '../modules/secureSessions.php';
include_once '../model/insertAudit.php';
include_once '../model/editEmployeePermissions.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employeeId = filter_var($_POST['employee_id'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $viewDash = filter_var($_POST['view_dashboard'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $viewInv = filter_var($_POST['view_inventory'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $viewSales = filter_var($_POST['view_sales'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $viewPurchases = filter_var($_POST['view_purchases'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $viewReports = filter_var($_POST['view_reports'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $viewCustomers = filter_var($_POST['view_customers'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $viewVendors = filter_var($_POST['view_vendors'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $addProduct = filter_var($_POST['add_product'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $editProduct = filter_var($_POST['edit_product'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $dropProduct = filter_var($_POST['drop_product'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $addVendor = filter_var($_POST['add_vendor'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $editVendor = filter_var($_POST['edit_vendor'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $dropVendor = filter_var($_POST['drop_vendor'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $addCustomer = filter_var($_POST['add_customer'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $editCustomer = filter_var($_POST['edit_customer'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $dropCustomer = filter_var($_POST['drop_customer'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $addSale = filter_var($_POST['add_sale'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $dropSale = filter_var($_POST['drop_sale'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $addPurchase = filter_var($_POST['add_purchase'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $dropPurchase = filter_var($_POST['drop_purchase'] ?? 0, FILTER_SANITIZE_NUMBER_INT);

    insertAudit($employeeId, "handleEmployeePermissions: PERMISSIONS UPDATED: $viewDash $viewInv $viewSales $viewPurchases $viewReports $viewCustomers $viewVendors $addProduct $editProduct $dropProduct $addVendor $editVendor $dropVendor $addCustomer $editCustomer $dropCustomer $addSale $dropSale $addPurchase $dropPurchase");
    editEmployeePermissions(
    $employeeId,
    $viewDash,
    $viewInv,
    $viewSales,
    $viewPurchases,
    $viewReports,
    $viewCustomers,
    $viewVendors,
    $addProduct,
    $editProduct,
    $dropProduct,
    $addVendor,
    $editVendor,
    $dropVendor,
    $addCustomer,
    $editCustomer,
    $dropCustomer,
    $addSale,
    $dropSale,
    $addPurchase,
    $dropPurchase
    );
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}