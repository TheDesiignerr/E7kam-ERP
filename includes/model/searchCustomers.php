<?php

function searchCustomers($q, $uid) {
    include 'dbh.php';

    $q = "SELECT * FROM customers 
        WHERE customer_author = $uid AND (
        customer_name LIKE '%".mysqli_real_escape_string($conn, $q)."%' 
        OR customer_phone LIKE '%".mysqli_real_escape_string($conn, $q)."%' 
        OR customer_email LIKE '%".mysqli_real_escape_string($conn, $q)."%' 
        OR customer_address LIKE '%".mysqli_real_escape_string($conn, $q)."%'
        )";
    $table = mysqli_query($conn, $q);

    return $table;
}