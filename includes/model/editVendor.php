<?php

function editVendor($uid, $vid, $name, $phone, $product, $company) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    $q = "UPDATE vendors SET
    vendor_name = '".mysqli_real_escape_string($conn, $name)."',
    vendor_phone = '".mysqli_real_escape_string($conn, $phone)."',
    vendor_product = '".mysqli_real_escape_string($conn, $product)."',
    vendor_company = '".mysqli_real_escape_string($conn, $company)."'
    WHERE vendor_author = $uid AND id = $vid";
    mysqli_query($conn, $q);

    @sSessionStart();
    $_SESSION['errorLog'] = 'تم تحديث بيانات المورد بنجاح';
    header('Location: ../../view/vendors/');
    exit;
}