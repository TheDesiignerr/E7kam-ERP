<?php

function calcMonthlyProfit($uid) {
    include 'dbh.php';

    $startDate = date('Y-m-d', strtotime('-30 days'));
    $endDate = date('Y-m-d');

    // Sales
    $q = "SELECT SUM(sale_price) AS total_sales 
          FROM sales 
          WHERE sale_author = $uid 
          AND DATE(created_at) BETWEEN '$startDate' AND '$endDate'";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);
    $totalSales = $row['total_sales'] ?? 0;

    // Purchases
    $q = "SELECT SUM(purchase_cost) AS total_purchases 
          FROM purchases 
          WHERE purchase_author = $uid 
          AND DATE(created_at) BETWEEN '$startDate' AND '$endDate'";
    $table = mysqli_query($conn, $q);
    $row = mysqli_fetch_assoc($table);
    $totalPurchases = $row['total_purchases'] ?? 0;

    return number_format($totalSales - $totalPurchases);
}