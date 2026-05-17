<?php

include_once '../modules/secureSessions.php';
include_once '../model/insertAudit.php';
include_once '../model/editProduct.php';
include_once '../model/fetchPermission.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productAuthor = filter_var($_POST['product_author'], FILTER_SANITIZE_NUMBER_INT);
    $productId = filter_var($_POST['product_id'], FILTER_SANITIZE_NUMBER_INT);
    $productName = filter_var($_POST['product_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $productCost = filter_var($_POST['product_cost'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $productPrice = filter_var($_POST['product_price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $productQuantity = filter_var($_POST['product_quantity'], FILTER_SANITIZE_NUMBER_INT);
    $productCode = filter_var($_POST['product_code'], FILTER_SANITIZE_NUMBER_INT);

    if(@$_SESSION['eid']) {
        if(fetchPermission($_SESSION['eid'], 'edit_product') === 0) {
            $_SESSION['errorLog'] = 'لا تمتلك صلاحية هذه العمليه';
            header('Location: ../../view/inventory/');
            exit;
        }
    }

    insertAudit($productAuthor, "handleEditProduct: PRODUCT_ID: $productId NAME: $productName COST: $productCost PRICE: $productPrice QUANTITY: $productQuantity CODE: $productCode");
    editProduct($productAuthor, $productId, $productName, $productCost, $productPrice, $productQuantity, $productCode);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}