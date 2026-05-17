<?php

function dropVendor($id) {
    include 'dbh.php';

    $q = "DELETE FROM vendors WHERE id = $id";
    mysqli_query($conn, $q);

    @sSessionStart();
    $_SESSION['errorLog'] = 'تم إزالة العميل بنجاح!';
    header('Location: ../../view/vendors/');
    exit;
}