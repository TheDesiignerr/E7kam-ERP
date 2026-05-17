<?php

function fetchVendors($uid) {
    include 'dbh.php';

    $q = "SELECT * FROM vendors WHERE vendor_author = $uid ORDER BY created_at DESC";
    $table = mysqli_query($conn, $q);

    return $table;
}