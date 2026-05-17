<?php

function fetchEmployee($uid, $eid) {
    include 'dbh.php';

    $q = "SELECT * FROM employees WHERE employee_author = $uid AND id = $eid";
    $table = mysqli_query($conn, $q);

    return $table;
}