<?php

include_once '../modules/secureSessions.php';
include_once '../model/insertAudit.php';

sSessionStart();
if($_SESSION['eid'] || $_SESSION['oid']) {
    $path = '../../employee-login.php';
} else {
    $path = '../../';
}

$username = $_SESSION['username'];
$phone = $_SESSION['phone'];
$uid = $_SESSION['uid'];
$eid = $_SESSION['eid'];
$oid = $_SESSION['oid'];

insertAudit('UNKNOWN', "handleLogout: SUCCESSFUL LOGOUT: USERNAME: $username PHONE: $phone UID: $uid EID: $eid OID: $oid");

unset($_SESSION['errorLog']);
unset($_SESSION['username']);
unset($_SESSION['phone']);
unset($_SESSION['q']);
unset($_SESSION['uid']);
unset($_SESSION['eid']);
unset($_SESSION['oid']);
unset($_SESSION['isSearch']);

sDestroySession();

header("Location: $path");