<?php

function editEmployee($uid, $eid, $name, $phone, $pass) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    @sSessionStart();

    if($pass === 'UNTOUCHED_PASSWORD' || empty($pass) || !isset($pass)) {
        $q = "UPDATE employees SET
        employee_name = '".mysqli_real_escape_string($conn, $name)."',
        employee_phone = '".mysqli_real_escape_string($conn, $phone)."'
        WHERE employee_author = $uid AND id = $eid";
        mysqli_query($conn, $q);
        $_SESSION['errorLog'] = 'تم تحديث بيانات العامل بنجاح!';
        header('Location: ../../view/employees/');
        exit;
    } else {
        $q = "UPDATE employees SET
        employee_name = '".mysqli_real_escape_string($conn, $name)."',
        employee_phone = '".mysqli_real_escape_string($conn, $phone)."',
        employee_passphrase = '".mysqli_real_escape_string($conn, password_hash($pass, PASSWORD_BCRYPT, ['cost'=>12]))."'
        WHERE employee_author = $uid AND id = $eid";
        mysqli_query($conn, $q);
        $_SESSION['errorLog'] = 'تم تحديث بيانات العامل بنجاح!';
        header('Location: ../../view/employees/');
        exit;
    }
}