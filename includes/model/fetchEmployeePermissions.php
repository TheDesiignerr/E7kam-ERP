<?php

function fetchEmployeePermissions($eid) {
    include 'dbh.php';

    $q = "SELECT * FROM employee_permissions WHERE employee_id = $eid";
    $table = mysqli_query($conn, $q);

    return $table;
}