<?php

function calcWeeklyPurchases($uid) {
    include 'dbh.php';

    $startDate = date('Y-m-d', strtotime('-7 days'));
    $endDate = date('Y-m-d');

    $q = "SELECT SUM(purchase_cost) AS total 
          FROM purchases 
          WHERE purchase_author = $uid 
          AND created_at BETWEEN '$startDate' AND '$endDate'";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);

    return number_format($row['total'] ?? 0);
}