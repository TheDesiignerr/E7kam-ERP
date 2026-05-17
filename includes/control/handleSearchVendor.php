<?php

include_once '../modules/secureSessions.php';

@sSessionStart();

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = filter_var($_GET['q'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if(empty($query)) {
        $_SESSION['errorLog'] = 'يرجى كتابة اسم او رقم او منتج او شركة';
        header('Location: ../../view/vendors/');
        exit;
    }

    $_SESSION['isSearch'] = true;

    header('Location: ../../view/vendors/index.php?q='.$query);
    exit;
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}