<?php

function calcMonthlySales($uid) {
    include 'dbh.php';

    $currentMonth = date('Y-m');

    $q = "SELECT SUM(sale_price) AS total_sales FROM sales WHERE sale_author = $uid AND created_at LIKE '%$currentMonth%'";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);

    $totalSales = $row['total_sales'];

    return number_format($totalSales);
}