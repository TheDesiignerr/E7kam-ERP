<?php

function lowStockTable($id) {
    include 'dbh.php';

    $q = "SELECT * FROM products WHERE product_quantity < 15 AND product_author = $id";
    $table = mysqli_query($conn, $q);

    return $table;
}