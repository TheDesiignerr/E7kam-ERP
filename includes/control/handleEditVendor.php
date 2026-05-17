<?php

include_once '../modules/secureSessions.php';
include_once '../model/fetchPermission.php';
include_once '../model/insertAudit.php';
include_once '../model/editVendor.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    @sSessionStart();

    $vendorAuthor = filter_var($_POST['vendor_author'], FILTER_SANITIZE_NUMBER_INT);
    $vendorId = filter_var($_POST['vendor_id'], FILTER_SANITIZE_NUMBER_INT);
    $vendorName = filter_var($_POST['vendor_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $vendorPhone = filter_var($_POST['vendor_phone'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $vendorProduct = filter_var($_POST['vendor_product'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $vendorCompany = filter_var($_POST['vendor_company'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if(empty($vendorAuthor) || empty($vendorName) || empty($vendorPhone)) {
        $_SESSION['errorLog'] = 'يرجى ملء جميع البيانات، لا يمكن تركها فارغة';
        header('Location: ../../view/vendors/editVendor.php');
        exit;
    }

    if(@$_SESSION['eid']) {
        if(fetchPermission($_SESSION['eid'], 'edit_vendor') === 0) {
            $_SESSION['errorLog'] = 'لا تمتلك صلاحية هذه العمليه';
            header('Location: ../../view/vendors/');
            exit;
        }
    }

    insertAudit($vendorAuthor, "handleEditVendor: VENDOR_ID: $vendorId NAME: $vendorName PHONE: $vendorPhone PRODUCT: $vendorProduct COMPANY: $vendorCompany");
    editVendor($vendorAuthor, $vendorId, $vendorName, $vendorPhone, $vendorProduct, $vendorCompany);
} else {
    @sSessionStart();
    $_SESSION['errorLog'] = 'طلب غير صالح: يرجى المحاولة مرة أخرى';
    header('Location: ../../');
    exit;
}