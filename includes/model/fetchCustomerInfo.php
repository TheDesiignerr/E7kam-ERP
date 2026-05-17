<?php

function fetchCustomerInfo($cid, $uid) {
    include 'dbh.php';

    $q = "SELECT * FROM customers WHERE id = $cid AND customer_author = $uid";
    $table = mysqli_query($conn, $q);

    return $table;
}