<?php

function editCustomer($uid, $cid, $name, $phone, $email, $address) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    $q = "UPDATE customers SET
    customer_name = '".mysqli_real_escape_string($conn, $name)."',
    customer_phone = '".mysqli_real_escape_string($conn, $phone)."',
    customer_email = '".mysqli_real_escape_string($conn, $email)."',
    customer_address = '".mysqli_real_escape_string($conn, $address)."'
    WHERE customer_author = $uid AND id = $cid";
    mysqli_query($conn, $q);

    @sSessionStart();
    $_SESSION['errorLog'] = 'تم تحديث بيانات العميل بنجاح';
    header('Location: ../../view/customers/');
    exit;
}