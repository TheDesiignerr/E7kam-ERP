<?php

function calcDailyPurchases($uid) {
    include 'dbh.php';

    $currentDate = date('Y-m-d');

    $q = "SELECT SUM(purchase_cost) AS daily_purchases FROM purchases WHERE purchase_author = $uid AND created_at LIKE '%$currentDate%'";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);

    $totalPurchases = $row['daily_purchases'];

    return number_format($totalPurchases);
}