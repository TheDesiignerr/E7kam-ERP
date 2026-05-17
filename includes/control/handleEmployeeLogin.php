<?php

include_once '../modules/secureSessions.php';
include_once '../model/insertAudit.php';
include_once '../model/loginEmployee.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = filter_var($_POST['phone'], FILTER_SANITIZE_NUMBER_INT);
    $passphrase = $_POST['pass'];

    if(empty($phone) || empty($passphrase)) {
        @sSessionStart();
        $_SESSION['errorLog'] = 'يرجى ملء جميع البيانات، لا يمكن تركها فارغة';
        header('Location: ../../employee-login.php');
        exit;
    }

    if(strlen($phone) < 11) {
        @sSessionStart();
        $_SESSION['errorLog'] = 'رقم الهاتف لا يمكن أن يقل عن 11 رقمًا';
        header('Location: ../../employee-login.php');
        exit;
    }

    insertAudit($phone, "handleEmployeeLogin: LOGIN ATTEMPT: PHONE: $phone PASSPHRASE: $passphrase");
    loginEmployee($phone, $passphrase);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../employee-login.php');
    exit;
}