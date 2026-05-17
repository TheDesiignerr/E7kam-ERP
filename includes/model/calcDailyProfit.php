<?php

function calcDailyProfit($uid) {
    include 'dbh.php';

    $date = date('Y-m-d');

    $q = "SELECT SUM(sale_price) AS total_sales FROM sales WHERE sale_author = $uid";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);

    $totalSales = $row['total_sales'];

    $q = "SELECT SUM(purchase_cost) AS total_purchases FROM purchases WHERE purchase_author = $uid";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);

    $totalPurchases = $row['total_purchases'];

    return number_format($totalSales - $totalPurchases);
}