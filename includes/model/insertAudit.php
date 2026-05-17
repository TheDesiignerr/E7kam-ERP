<?php

function insertAudit($author, $content) {
    include 'dbh.php';

    $q = "INSERT INTO audit_logs(audit_author, audit_content) VALUES('".mysqli_real_escape_string($conn, $author)."','".mysqli_real_escape_string($conn, $content)."')";
    mysqli_query($conn, $q);
    
}