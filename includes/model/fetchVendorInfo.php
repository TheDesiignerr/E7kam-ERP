<?php

function fetchVendorInfo($vid, $uid) {
    include 'dbh.php';

    $q = "SELECT * FROM vendors WHERE id = $vid AND vendor_author = $uid";
    $table = mysqli_query($conn, $q);

    return $table;
}