<?php

include_once '../modules/secureSessions.php';
include_once '../model/fetchPermission.php';
include_once '../model/insertAudit.php';
include_once '../model/dropCustomer.php';

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    @sSessionStart();

    $customerId = filter_var($_GET['i'], FILTER_SANITIZE_NUMBER_INT);

    if(empty($customerId)) {
        $_SESSION['errorLog'] = 'يرجى اختيار عميل للإزالة';
        header('Location: ../../view/customers/');
        exit;
    }

    if(@$_SESSION['eid']) {
        if(fetchPermission($_SESSION['eid'], 'drop_customer') === 0) {
            $_SESSION['errorLog'] = 'لا تمتلك صلاحية هذه العمليه';
            header('Location: ../../view/customers/');
            exit;
        }
    }

    insertAudit('UNKNOWN', "handleDropCustomer: CUSTOMER_ID: $customerId");
    dropCustomer($customerId);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}