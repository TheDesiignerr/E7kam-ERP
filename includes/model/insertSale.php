<?php

function insertSale($author, $pid, $price, $quantity, $isCustomPrice, $prodcutCode) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    if(empty($pid)) {
        $q = "SELECT id FROM products WHERE product_barcode = $prodcutCode AND product_author = $author";
        $table = mysqli_query($conn, $q);
        $row = mysqli_fetch_assoc($table);

        $pid = $row['id'];
    }

    if($isCustomPrice === true) {
        // Get item name & quantity
        $q = "SELECT * FROM products WHERE id = $pid";
        $table = mysqli_query($conn, $q);
        $row = mysqli_fetch_assoc($table);

        $pName = $row['product_name'];
        $pQuantity = $row['product_name'];

        if($quantity > $pQuantity) {
            @sSessionStart();
            $_SESSION['errorLog'] = 'لا يمكن إتمام البيع، الكمية المطلوبة أكبر من المخزون المتوفر.';
            header('Location: ../../view/sales/addSale.php');
            exit;
        }

        // Update item quantity
        $q = "UPDATE products SET product_quantity = product_quantity - $quantity WHERE id = $pid AND product_author = $author";
        mysqli_query($conn, $q);

        // Add sale record
        $q = "INSERT INTO sales(sale_author, sale_name, sale_price, sale_quantity) VALUES(
        $author,
        '".mysqli_real_escape_string($conn, $pName)."',
        ".$price * $quantity.",
        $quantity)";
        mysqli_query($conn, $q);

        @sSessionStart();
        $_SESSION['errorLog'] = 'تمت اضافة بنجاح!';
        header('Location: ../../view/sales/addSale.php');
        exit;
    }

    if($isCustomPrice === false) {
        // Get item name & price
        $q = "SELECT * FROM products WHERE id = $pid";
        $table = mysqli_query($conn, $q);
        $row = mysqli_fetch_assoc($table);

        $pName = $row['product_name'];
        $pQuantity = $row['product_quantity'];
        $pPrice = $row['product_price'];

        if($quantity > $pQuantity) {
            @sSessionStart();
            $_SESSION['errorLog'] = 'لا يمكن إتمام البيع، الكمية المطلوبة أكبر من المخزون المتوفر.';
            header('Location: ../../view/sales/addSale.php');
            exit;
        }

        // Update item quantity
        $q = "UPDATE products SET product_quantity = product_quantity - $quantity WHERE id = $pid AND product_author = $author";
        mysqli_query($conn, $q);

        // Add sale record
        $q = "INSERT INTO sales(sale_author, sale_name, sale_price, sale_quantity) VALUES(
        $author,
        '".mysqli_real_escape_string($conn, $pName)."',
        ".$pPrice * $quantity.",
        $quantity)";
        mysqli_query($conn, $q);

        @sSessionStart();
        $_SESSION['errorLog'] = 'تمت اضافة بنجاح!';
        header('Location: ../../view/sales/addSale.php');
        exit;
    }
}