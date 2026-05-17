<?php

function searchSales($q, $uid) {
    include 'dbh.php';

    $q = "SELECT * FROM sales WHERE sale_name LIKE '%".mysqli_real_escape_string($conn, $q)."%' OR created_at LIKE '%".mysqli_real_escape_string($conn, $q)."%' AND sale_author = $uid";
    $table = mysqli_query($conn, $q);

    return $table;
}