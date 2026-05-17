<?php

include_once '../modules/secureSessions.php';
include_once '../model/insertAudit.php';
include_once '../model/dropEmployee.php';

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    $employeeId = filter_var($_GET['i'], FILTER_SANITIZE_NUMBER_INT);

    if(empty($employeeId)) {
        @sSessionStart();
        $_SESSION['errorLog'] = 'يرجى ملء جميع البيانات، لا يمكن تركها فارغة';
        header('Location: ../../view/employees/');
        exit;
    }

    insertAudit('UNKNOWN', "handleDropEmployee: EMPLOYEE_ID: $employeeId");
    dropEmployee($employeeId);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}