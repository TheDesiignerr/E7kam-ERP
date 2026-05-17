<?php

function fetchProducts($uid) {
    include 'dbh.php';

    $q = "SELECT * FROM products WHERE product_author = $uid ORDER BY created_at DESC";
    $table = mysqli_query($conn, $q);

    return $table;
}