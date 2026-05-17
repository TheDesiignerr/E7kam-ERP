<?php

function searchPurchases($q, $uid) {
    include 'dbh.php';

    $q = "SELECT * FROM purchases WHERE purchase_name LIKE '%".mysqli_real_escape_string($conn, $q)."%' OR created_at LIKE '%".mysqli_real_escape_string($conn, $q)."%' AND purchase_author = $uid";
    $table = mysqli_query($conn, $q);

    return $table;
}