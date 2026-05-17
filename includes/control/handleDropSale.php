<?php

include_once '../modules/secureSessions.php';
include_once '../model/fetchPermission.php';
include_once '../model/insertAudit.php';
include_once '../model/dropSale.php';

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    @sSessionStart();
    $saleId = filter_var($_GET['i'], FILTER_SANITIZE_NUMBER_INT);

    if(empty($saleId)) {
        $_SESSION['errorLog'] = 'يرجى اختيار عملية للإزالة';
        header('Location: ../../sales/');
        exit;
    }

    if(@$_SESSION['eid']) {
        if(fetchPermission($_SESSION['eid'], 'drop_sale') === 0) {
            $_SESSION['errorLog'] = 'لا تمتلك صلاحية هذه العمليه';
            header('Location: ../../view/sales/');
            exit;
        }
    }

    insertAudit('UNKNOWN', "handleDropSale: SALE_ID: $saleId");
    dropSale($saleId);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}