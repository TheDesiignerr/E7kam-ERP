<?php

function insertCustomer($uid, $name, $phone, $email, $address) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    if(empty($email)) {
        $email = 'لم يتم تسجيل البيان';
    }

    if(empty($address)) {
        $address = 'لم يتم تسجيل البيان';
    }

    $q = "SELECT customer_phone FROM customers WHERE customer_phone = '".mysqli_real_escape_string($conn, $phone)."' AND customer_author = $uid LIMIT 1";
    $table = mysqli_query($conn, $q);

    if(mysqli_num_rows($table) === 0) {
        $q = "INSERT INTO customers(customer_author, customer_name, customer_phone, customer_email, customer_address) VALUES(
        $uid,
        '".mysqli_real_escape_string($conn, $name)."',
        '".mysqli_real_escape_string($conn, $phone)."',
        '".mysqli_real_escape_string($conn, $email)."',
        '".mysqli_real_escape_string($conn, $address)."')";
        mysqli_query($conn, $q);

        @sSessionStart();
        $_SESSION['errorLog'] = 'تم إضافة العميل بنجاح!';
        header('Location: ../../view/customers/addCustomer.php');
        exit;
    } else {
        @sSessionStart();
        $_SESSION['errorLog'] = 'بيانات العميل موجوده بالفعل!';
        header('Location: ../../view/customers/addCustomer.php');
        exit;
    }
}