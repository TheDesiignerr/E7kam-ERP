<?php

include_once '../modules/secureSessions.php';
include_once '../model/insertSale.php';
include_once '../model/insertAudit.php';
include_once '../model/fetchPermission.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saleAuthor = filter_var($_POST['sale_author'], FILTER_SANITIZE_NUMBER_INT);
    $productId = filter_var($_POST['product_id'], FILTER_SANITIZE_NUMBER_INT);
    $productCode = filter_var($_POST['product_code'], FILTER_SANITIZE_NUMBER_INT);
    $salePrice = filter_var($_POST['sale_price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $saleQuantity = filter_var($_POST['sale_quantity'], FILTER_SANITIZE_NUMBER_INT);

    if(empty($saleAuthor) || empty($saleQuantity)) {
        @sSessionStart();
        $_SESSION['errorLog'] = 'يرجى ملء جميع البيانات، لا يمكن تركها فارغة';
        header('Location: ../../view/sales/addSale.php');
        exit;
    }

    if(empty($salePrice)) {
        $isCustomPrice = false;
    }

    if(!empty($salePrice)) {
        $isCustomPrice = true;
    }

    if(@$_SESSION['eid']) {
        if(fetchPermission($_SESSION['eid'], 'add_sale') === 0) {
            $_SESSION['errorLog'] = 'لا تمتلك صلاحية هذه العمليه';
            header('Location: ../../view/sales/');
            exit;
        }
    }

    insertAudit($saleAuthor, "handleAddSale: PRODUCT_ID: $productId CODE: $productCode PRICE: $salePrice QUANTITY: $saleQUantity");
    insertSale($saleAuthor, $productId, $salePrice, $saleQuantity, $isCustomPrice, $productCode);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}