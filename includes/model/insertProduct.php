<?php

function insertProduct($author, $name, $cost, $price, $quantity, $code) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    if(empty($code)) {
        $code = 0;
    }

    $q = "SELECT * FROM products WHERE product_name = '".mysqli_real_escape_string($conn, $name)."' AND product_author = $author";
    $table = mysqli_query($conn, $q);

    if(mysqli_num_rows($table) === 0) {
        $q = "INSERT INTO products(product_author, product_name, product_cost, product_price, product_quantity, product_barcode) VALUES($author, '".mysqli_real_escape_string($conn, $name)."', $cost, $price, $quantity, $code)";

        mysqli_query($conn, $q);

        @sSessionStart();
        $_SESSION['errorLog'] = 'تم اضافة المنتج بنجاح!';
        header('Location: ../../view/inventory/addProduct.php');
        exit;
    } else {
        $q = "UPDATE products SET product_quantity = product_quantity + $quantity, product_cost = $cost, product_price = $price WHERE product_author = $author AND product_name = '".mysqli_real_escape_string($conn, $name)."'";
        
        mysqli_query($conn, $q);

        @sSessionStart();
        $_SESSION['errorLog'] = 'تم تحديث المنتج بنجاح!';
        header('Location: ../../view/inventory/addProduct.php');
        exit;
    }
}