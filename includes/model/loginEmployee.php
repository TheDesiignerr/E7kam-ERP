<?php

function loginEmployee($phone, $pass) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    $phoneNum = (int)$phone;

    $q = "SELECT * FROM employees WHERE employee_phone = $phoneNum";
    $table = mysqli_query($conn, $q);

    if(mysqli_num_rows($table) === 0) {
        @sSessionStart();
        $_SESSION['errorLog'] = 'رقم الهاتف غير موجود في قاعدة البيانات، يرجى إنشاء حساب أولاً';
        header('Location: ../../employee-login.php');
        exit;
    } else {
        $row = mysqli_fetch_assoc($table);

        if(password_verify($pass, $row['employee_passphrase'])) {
            @sSessionStart();
            $_SESSION['oid'] = $row['employee_author'];
            $_SESSION['eid'] = $row['id'];
            $_SESSION['username'] = $row['employee_name'];
            $_SESSION['phone'] = $row['employee_phone'];
            header('Location: ../../view/dashboard/');
            exit;
        } else {
            @sSessionStart();
            $_SESSION['errorLog'] = 'كلمة المرور المدخلة غير صحيحة، يرجى المحاولة مرة أخرى';
            header('Location: ../../employee-login.php');
            exit;
        }
    }
}