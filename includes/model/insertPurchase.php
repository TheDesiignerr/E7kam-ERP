<?php

function insertPurchase($uid, $name, $cost, $quantity) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    // UPDATE PRODUCTS
    $q = "SELECT * FROM products WHERE product_author = $uid AND product_name = '".mysqli_real_escape_string($conn, $name)."' LIMIT 1";
    $table = mysqli_query($conn, $q);

    if(mysqli_num_rows($table) !== 0) {
        $q = "UPDATE products SET product_cost = $cost, product_quantity = product_quantity + $quantity WHERE product_name = '".mysqli_real_escape_string($conn, $name)."' AND product_author = $uid";
        mysqli_query($conn, $q);

        $q = "INSERT INTO purchases(purchase_author, purchase_name, purchase_cost, purchase_quantity) VALUES(
        $uid,
        '".mysqli_real_escape_string($conn, $name)."',
        $cost,
        $quantity)";
        mysqli_query($conn, $q);

        @sSessionStart();
        $_SESSION['errorLog'] = 'تمت اضافة وتحديث المخزون بنجاح!';
        header('Location: ../../view/purchases/addPurchase.php');
        exit;
    } else {
        $q = "INSERT INTO purchases(purchase_author, purchase_name, purchase_cost, purchase_quantity) VALUES(
        $uid,
        '".mysqli_real_escape_string($conn, $name)."',
        $cost,
        $quantity)";
        mysqli_query($conn, $q);

        $q = "INSERT INTO products(product_author, product_name, product_cost, product_quantity) VALUES(
        $uid,
        '".mysqli_real_escape_string($conn, $name)."',
        $cost,
        $quantity)";
        mysqli_query($conn, $q);

        @sSessionStart();
        $_SESSION['errorLog'] = 'تمت اضافة بنجاح!';
        header('Location: ../../view/purchases/addPurchase.php');
        exit;
    }
}