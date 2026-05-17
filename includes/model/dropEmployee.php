<?php

function dropEmployee($id) {
    include 'dbh.php';

    $q = "DELETE FROM employees WHERE id = $id";
    mysqli_query($conn, $q);

    @sSessionStart();
    $_SESSION['errorLog'] = 'تم إزالة العامل بنجاح!';
    header('Location: ../../view/employees/');
    exit;
}