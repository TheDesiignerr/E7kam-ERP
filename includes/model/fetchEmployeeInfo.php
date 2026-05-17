<?php

function fetchEmployeeInfo($eid, $uid) {
    include 'dbh.php';

    $q = "SELECT * FROM employees WHERE id = $eid AND employee_author = $uid";
    $table = mysqli_query($conn, $q);

    return $table;
}