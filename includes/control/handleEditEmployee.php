<?php

include_once '../modules/secureSessions.php';
include_once '../model/insertAudit.php';
include_once '../model/editEmployee.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    @sSessionStart();

    $employeeAuthor = filter_var($_POST['employee_author'], FILTER_SANITIZE_NUMBER_INT);
    $employeeId = filter_var($_POST['employee_id'], FILTER_SANITIZE_NUMBER_INT);
    $employeeName = filter_var($_POST['employee_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $employeePhone = filter_var($_POST['employee_phone'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $employeePassphrase = $_POST['employee_passphrase_confirm'] ?? 'UNTOUCHED_PASSWORD';

    if(empty($employeeAuthor) || empty($employeeId)) {
        $_SESSION['errorLog'] = 'يرجى ملء جميع البيانات، لا يمكن تركها فارغة';
        header('Location: ../../view/employees/editEmployee.php');
        exit;
    }

    insertAudit($employeeAuthor, "handleEditEmployee: EMPLOYEE_ID: $employeeId NAME: $employeeName PHONE: $employeePhone PASSPHRASE: $employeePassphrase");
    editEmployee($employeeAuthor, $employeeId, $employeeName, $employeePhone, $employeePassphrase);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}