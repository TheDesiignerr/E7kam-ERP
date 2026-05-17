<?php

function loginUser($phone, $pass) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    $phoneNum = (int)$phone;

    $q = "SELECT * FROM users WHERE phone = $phoneNum";
    $table = mysqli_query($conn, $q);

    if(mysqli_num_rows($table) === 0) {
        @sSessionStart();
        $_SESSION['errorLog'] = 'رقم الهاتف غير موجود في قاعدة البيانات، يرجى إنشاء حساب أولاً';
        header('Location: ../../');
        exit;
    } else {
        $row = mysqli_fetch_assoc($table);

        if(password_verify($pass, $row['passphrase'])) {
            @sSessionStart();
            $_SESSION['uid'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['phone'] = $row['phone'];
            header('Location: ../../view/dashboard/');
            exit;
        } else {
            @sSessionStart();
            $_SESSION['errorLog'] = 'كلمة المرور المدخلة غير صحيحة، يرجى المحاولة مرة أخرى';
            header('Location: ../../');
            exit;
        }
    }
}