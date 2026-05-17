<?php

function editProduct($uid, $pid, $name, $cost, $price, $quantity, $code) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    $q = "UPDATE products SET product_name = '".mysqli_real_escape_string($conn, $name)."', product_cost = $cost, product_price = $price, product_quantity = $quantity, product_barcode = $code WHERE product_author = $uid AND id = $pid";
    mysqli_query($conn, $q);

    @sSessionStart();
    $_SESSION['errorLog'] = 'تم تحديث المنتج بنجاح';
    header('Location: ../../view/inventory/');
    exit;
}