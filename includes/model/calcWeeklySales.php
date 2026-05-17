<?php

function calcWeeklySales($uid) {
    include 'dbh.php';

    $startDate = date('Y-m-d', strtotime('-7 days'));
    $endDate = date('Y-m-d');

    $q = "SELECT SUM(sale_price) AS total 
          FROM sales 
          WHERE sale_author = $uid 
          AND created_at BETWEEN '$startDate' AND '$endDate'";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);

    return number_format($row['total'] ?? 0);
}