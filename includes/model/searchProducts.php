<?php

function searchProducts($q, $uid) {
    include 'dbh.php';

    $q = "SELECT * FROM products WHERE product_author = $uid AND (
    product_name LIKE '%".mysqli_real_escape_string($conn, $q)."%'
    )";
    $table = mysqli_query($conn, $q);

    return $table;
}