<?php

function fetchPurchases($uid) {
    include 'dbh.php';

    $q = "SELECT * FROM purchases WHERE purchase_author = $uid ORDER BY created_at DESC";
    $table = mysqli_query($conn, $q);

    return $table;
}