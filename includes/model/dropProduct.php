<?php

function dropProduct($id) {
    include 'dbh.php';

    $q = "DELETE FROM products WHERE id = $id";
    mysqli_query($conn, $q);

    @sSessionStart();
    $_SESSION['errorLog'] = 'تم إزالة المنتج بنجاح!';
    header('Location: ../../view/inventory/');
    exit;
}