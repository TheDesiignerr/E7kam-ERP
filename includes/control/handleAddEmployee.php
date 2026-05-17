<?php

include_once '../modules/secureSessions.php';
include_once '../model/insertAudit.php';
include_once '../model/insertEmployee.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employeeAuthor = filter_var($_POST['employee_author'], FILTER_SANITIZE_NUMBER_INT);
    $employeeName = filter_var($_POST['employee_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $employeePhone = filter_var($_POST['employee_phone'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $employeePassphrase = $_POST['employee_passphrase'];

    if(empty($employeeName) || empty($employeePhone) || empty($employeePassphrase)) {
        @sSessionStart();
        $_SESSION['errorLog'] = 'يرجى ملء جميع البيانات، لا يمكن تركها فارغة';
        header('Location: ../../view/employees/addEmployee.php');
        exit;
    }

    insertAudit($employeeAuthor, "handleAddEmployee: NAME: $employeeName PHONE: $employeePhone PASSPHRASE: $employeePassphrase");
    insertEmployee($employeeAuthor, $employeeName, $employeePhone, $employeePassphrase);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}