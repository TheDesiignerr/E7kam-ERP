<?php

function dropCustomer($id) {
    include 'dbh.php';

    $q = "DELETE FROM customers WHERE id = $id";
    mysqli_query($conn, $q);

    @sSessionStart();
    $_SESSION['errorLog'] = 'تم إزالة العميل بنجاح!';
    header('Location: ../../view/customers/');
    exit;
}