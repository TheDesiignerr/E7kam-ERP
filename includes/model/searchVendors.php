<?php

function searchVendors($q, $uid) {
    include 'dbh.php';

    $q = "SELECT * FROM vendors 
        WHERE vendor_author = $uid AND (
        vendor_name LIKE '%".mysqli_real_escape_string($conn, $q)."%' 
        OR vendor_phone LIKE '%".mysqli_real_escape_string($conn, $q)."%' 
        OR vendor_product LIKE '%".mysqli_real_escape_string($conn, $q)."%' 
        OR vendor_company LIKE '%".mysqli_real_escape_string($conn, $q)."%'
        )";
    $table = mysqli_query($conn, $q);

    return $table;
}