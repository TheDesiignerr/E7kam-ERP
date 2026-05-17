<?php

function dropSale($id) {
    include 'dbh.php';

    $q = "DELETE FROM sales WHERE id = $id";
    mysqli_query($conn, $q);

    @sSessionStart();
    $_SESSION['errorLog'] = 'تم إزالة العملية بنجاح!';
    header('Location: ../../view/sales/');
    exit;
}