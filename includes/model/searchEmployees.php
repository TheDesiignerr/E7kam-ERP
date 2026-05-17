<?php

function searchEmployees($q, $uid) {
    include 'dbh.php';

    $q = "SELECT * FROM employees WHERE employee_author = $uid AND (
    employee_name LIKE '%".mysqli_real_escape_string($conn, $q)."%'
    employee_phone LIKE '%".mysqli_real_escape_string($conn, $q)."%'
    )";
    $table = mysqli_query($conn, $q);

    return $table;
}