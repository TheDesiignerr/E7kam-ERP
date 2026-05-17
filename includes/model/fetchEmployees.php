<?php

function fetchEmployees($uid) {
    include 'dbh.php';

    $q = "SELECT * FROM employees WHERE employee_author = $uid ORDER BY created_at DESC";
    $table = mysqli_query($conn, $q);

    return $table;
}