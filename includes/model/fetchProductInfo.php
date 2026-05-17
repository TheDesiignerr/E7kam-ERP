<?php

function fetchProductInfo($pid, $uid) {
    include 'dbh.php';

    $q = "SELECT * FROM products WHERE id = $pid AND product_author = $uid LIMIT 1";
    $table = mysqli_query($conn, $q);

    return $table;
}