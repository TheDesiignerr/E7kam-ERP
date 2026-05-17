<?php

include_once '../modules/secureSessions.php';
include_once '../model/fetchPermission.php';
include_once '../model/insertAudit.php';
include_once '../model/dropVendor.php';

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    @sSessionStart();

    $vendorId = filter_var($_GET['i'], FILTER_SANITIZE_NUMBER_INT);

    if(empty($vendorId)) {
        $_SESSION['errorLog'] = 'يرجى اختيار عميل للإزالة';
        header('Location: ../../view/vendors/');
        exit;
    }

    if(@$_SESSION['eid']) {
        if(fetchPermission($_SESSION['eid'], 'drop_vendor') === 0) {
            $_SESSION['errorLog'] = 'لا تمتلك صلاحية هذه العمليه';
            header('Location: ../../view/vendors/');
            exit;
        }
    }

    insertAudit('UNKNOWN', "handleDropVendor: VENDOR_ID: $vendorId");
    dropVendor($vendorId);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}