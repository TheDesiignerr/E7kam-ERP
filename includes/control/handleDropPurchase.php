<?php

include_once '../modules/secureSessions.php';
include_once '../model/fetchPermission.php';
include_once '../model/insertAudit.php';
include_once '../model/dropPurchase.php';

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    @sSessionStart();
    
    $purchaseId = filter_var($_GET['i'], FILTER_SANITIZE_NUMBER_INT);

    if(empty($purchaseId)) {
        $_SESSION['errorLog'] = 'يرجى اختيار عملية للإزالة';
        header('Location: ../../view/purchases/');
        exit;
    }

    if(@$_SESSION['eid']) {
        if(fetchPermission($_SESSION['eid'], 'drop_purchase') === 0) {
            $_SESSION['errorLog'] = 'لا تمتلك صلاحية هذه العمليه';
            header('Location: ../../view/purchases/');
            exit;
        }
    }

    insertAudit('UNKNOWN', "handleDropPurchase: PURCHASE_ID: $purchaseId");
    dropPurchase($purchaseId);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}