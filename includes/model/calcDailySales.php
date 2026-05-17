<?php

function calcDailySales($uid) {
    include 'dbh.php';

    $currentDate = date('Y-m-d');

    $q = "SELECT SUM(sale_price) AS daily_sales FROM sales WHERE sale_author = $uid AND created_at LIKE '%$currentDate%'";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);

    $totalSales = $row['daily_sales'];

    return number_format($totalSales);
}