<?php

function insertVendor($uid, $name, $phone, $product, $company) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    if(empty($product)) {
        $product = 'لم يتم تسجيل البيان';
    }

    if(empty($company)) {
        $company = 'لم يتم تسجيل البيان';
    }

    $q = "SELECT vendor_phone FROM vendors WHERE vendor_phone = '".mysqli_real_escape_string($conn, $phone)."' AND vendor_author = $uid LIMIT 1";
    $table = mysqli_query($conn, $q);

    if(mysqli_num_rows($table) === 0) {
        $q = "INSERT INTO vendors(vendor_author, vendor_name, vendor_phone, vendor_product, vendor_company) VALUES(
        $uid,
        '".mysqli_real_escape_string($conn, $name)."',
        '".mysqli_real_escape_string($conn, $phone)."',
        '".mysqli_real_escape_string($conn, $product)."',
        '".mysqli_real_escape_string($conn, $company)."')";
        mysqli_query($conn, $q);

        @sSessionStart();
        $_SESSION['errorLog'] = 'تم إضافة العميل بنجاح!';
        header('Location: ../../view/vendors/addVendor.php');
        exit;
    } else {
        @sSessionStart();
        $_SESSION['errorLog'] = 'بيانات العميل موجوده بالفعل!';
        header('Location: ../../view/vendors/addVendor.php');
        exit;
    }
}