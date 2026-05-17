<?php

include_once '../modules/secureSessions.php';
include_once '../model/searchProduct.php';

@sSessionStart();

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = filter_var($_GET['q'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $uid = filter_var($_SESSION['uid'], FILTER_SANITIZE_NUMBER_INT);

    if(empty($query)) {
        $_SESSION['errorLog'] = 'يرجى كتابة اسم منتج للبحث';
        header('Location: ../../inventory/');
        exit;
    }

    $_SESSION['isSearch'] = true;

    header('Location: ../../view/inventory/index.php?q='.$query);
    exit;
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}