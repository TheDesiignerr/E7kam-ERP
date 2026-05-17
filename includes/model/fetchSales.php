<?php

function fetchSales($uid) {
    include 'dbh.php';

    $q = "SELECT * FROM sales WHERE sale_author = $uid ORDER BY created_at DESC";
    $table = mysqli_query($conn, $q);

    return $table;
}