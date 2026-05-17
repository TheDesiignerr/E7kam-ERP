<?php

function calcMonthlyPurchases($uid) {
    include 'dbh.php';

    $currentMonth = date('Y-m');

    $q = "SELECT SUM(purchase_cost) AS total_purchases FROM purchases WHERE purchase_author = $uid AND created_at LIKE '%$currentMonth%'";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);

    $totalPurchases = $row['total_purchases'];

    return number_format($totalPurchases);
}