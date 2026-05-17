<?php

include_once 'env.php';

try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
} catch (mysqli_sql_exception) {
    @sSessionStart();
    $_SESSION['errorLog'] = 'فشل في إنشاء اتصال قاعدة البيانات';
    header('Location: ../../');
    exit;
}