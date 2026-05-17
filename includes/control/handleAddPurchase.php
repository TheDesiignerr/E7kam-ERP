<?php

include_once '../modules/secureSessions.php';
include_once '../model/insertPurchase.php';
include_once '../model/insertAudit.php';
include_once '../model/fetchPermission.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $purchaseAuthor = filter_var($_POST['purchase_author'], FILTER_SANITIZE_NUMBER_INT);
    $purchaseName = filter_var($_POST['purchase_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $purchaseCost = filter_var($_POST['purchase_cost'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $purchaseQuantity = filter_var($_POST['purchase_quantity'], FILTER_SANITIZE_NUMBER_INT);

    if(empty($purchaseAuthor) || empty($purchaseName) || empty($purchaseCost) || empty($purchaseQuantity)) {
        @sSessionStart();
        $_SESSION['errorLog'] = 'يرجى ملء جميع البيانات، لا يمكن تركها فارغة';
        header('Location: ../../view/purchases/addPurchase.php');
        exit;
    }

    if(@$_SESSION['eid']) {
        if(fetchPermission($_SESSION['eid'], 'add_purchase') === 0) {
            $_SESSION['errorLog'] = 'لا تمتلك صلاحية هذه العمليه';
            header('Location: ../../view/purchases/');
            exit;
        }
    }

    insertAudit($purchaseAuthor, "handleAddPurchase: NAME: $purchaseName COST: $purchaseCost QUANTITY: $purchaseQuantity");
    insertPurchase($purchaseAuthor, $purchaseName, $purchaseCost, $purchaseQuantity);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}