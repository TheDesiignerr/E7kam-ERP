<?php

function fetchCustomers($uid) {
    include 'dbh.php';

    $q = "SELECT * FROM customers WHERE customer_author = $uid ORDER BY created_at DESC";
    $table = mysqli_query($conn, $q);

    return $table;
}