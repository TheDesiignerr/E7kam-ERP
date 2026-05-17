<?php

function insertEmployee($uid, $name, $phone, $pass) {
    include 'dbh.php';
    include_once '../modules/secureSessions.php';

    @sSessionStart();

    $q = "SELECT * FROM employees WHERE employee_author = $uid AND employee_phone = '".mysqli_real_escape_string($conn, $phone)."'";
    $table = mysqli_query($conn, $q);

    if(mysqli_num_rows($table) === 0) {
        $q = "INSERT INTO employees(employee_author, employee_name, employee_phone, employee_passphrase) VALUES(
        $uid,
        '".mysqli_real_escape_string($conn, $name)."',
        '".mysqli_real_escape_string($conn, $phone)."',
        '".mysqli_real_escape_string($conn, password_hash($pass, PASSWORD_BCRYPT, ['cost'=>12]))."'
        )";
        mysqli_query($conn, $q);

        $q = "SELECT id FROM employees WHERE employee_phone = '".mysqli_real_escape_string($conn, $phone)."'";
        $table = mysqli_query($conn, $q);
        $row = mysqli_fetch_assoc($table);

        $eid = $row['id'];

        $q = "INSERT INTO employee_permissions(
        employee_id,
        view_dashboard,
        view_inventory,
        view_sales,
        view_purchases,
        view_reports,
        view_customers,
        view_vendors,
        add_product,
        edit_product,
        drop_product,
        add_vendor,
        edit_vendor,
        drop_vendor,
        add_customer,
        edit_customer,
        drop_customer,
        add_sale,
        drop_sale,
        add_purchase,
        drop_purchase
        ) VALUES($eid,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0)";
        mysqli_query($conn, $q);

        $_SESSION['errorLog'] = 'تمت إضافة العامل بنجاح!';
        header('Location: ../../view/employees/');
        exit;
    } else {
        $_SESSION['errorLog'] = 'رقم العامل موجود بالفعل!';
        header('Location: ../../view/employees/');
        exit;
    }
}