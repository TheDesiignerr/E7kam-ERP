<?php

include_once '../modules/secureSessions.php';

@sSessionStart();

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = filter_var($_GET['q'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $uid = filter_var($_SESSION['uid'], FILTER_SANITIZE_NUMBER_INT);

    if(empty($query)) {
        $_SESSION['errorLog'] = 'يرجى كتابة اسم منتج او تاريخ للبحث';
        header('Location: ../../view/purchases/');
        exit;
    }

    $_SESSION['isSearch'] = true;

    header('Location: ../../view/purchases/index.php?q='.$query);
    exit;
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}