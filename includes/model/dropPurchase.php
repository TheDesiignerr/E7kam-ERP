<?php

function dropPurchase($id) {
    include 'dbh.php';

    $q = "DELETE FROM purchases WHERE id = $id";
    mysqli_query($conn, $q);

    @sSessionStart();
    $_SESSION['errorLog'] = 'تم إزالة العملية بنجاح!';
    header('Location: ../../view/purchases/');
    exit;
}