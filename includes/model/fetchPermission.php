<?php

function fetchPermission($eid, $perm) {
    include 'dbh.php';

    $q = "SELECT $perm FROM employee_permissions WHERE employee_id = $eid";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);

    return (int)$row[$perm];
}