<?php

include_once '../modules/secureSessions.php';
include_once '../model/fetchPermission.php';
include_once '../model/insertAudit.php';
include_once '../model/dropProduct.php';

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    @sSessionStart();

    $productId = filter_var($_GET['i'], FILTER_SANITIZE_NUMBER_INT);

    if(empty($productId)) {
        $_SESSION['errorLog'] = 'يرجى اختيار منتج للإزالة';
        header('Location: ../../view/inventory/');
        exit;
    }

    if(@$_SESSION['eid']) {
        if(fetchPermission($_SESSION['eid'], 'drop_product') === 0) {
            $_SESSION['errorLog'] = 'لا تمتلك صلاحية هذه العمليه';
            header('Location: ../../view/inventory/');
            exit;
        }
    }

    insertAudit('UNKNOWN', "handleDropProduct: PRODUCT_ID: $productId");
    dropProduct($productId);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}