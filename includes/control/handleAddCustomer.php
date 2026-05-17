<?php

include_once '../modules/secureSessions.php';
include_once '../model/insertCustomer.php';
include_once '../model/insertAudit.php';
include_once '../model/fetchPermission.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerAuthor = filter_var($_POST['customer_author'], FILTER_SANITIZE_NUMBER_INT);
    $customerName = filter_var($_POST['customer_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $customerPhone = filter_var($_POST['customer_phone'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $customerEmail = filter_var($_POST['customer_email'], FILTER_SANITIZE_EMAIL);
    $customerAddress = filter_var($_POST['customer_address'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if(empty($customerAuthor) || empty($customerName) || empty($customerPhone)) {
        @sSessionStart();
        $_SESSION['errorLog'] = 'يرجى ملء جميع البيانات، لا يمكن تركها فارغة';
        header('Location: ../../view/customers/');
        exit;
    }

    if(@$_SESSION['eid']) {
        if(fetchPermission($_SESSION['eid'], 'add_customer') === 0) {
            $_SESSION['errorLog'] = 'لا تمتلك صلاحية هذه العمليه';
            header('Location: ../../view/customers/');
            exit;
        };
    }

    insertAudit($customerAuthor, "handleAddCustomer: NAME: $customerName PHONE: $customerPhone EMAIL: $customerEmail ADDRESS: $customerAddress");
    insertCustomer($customerAuthor, $customerName, $customerPhone, $customerEmail, $customerAddress);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}