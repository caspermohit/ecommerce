<?php

require_once __DIR__ . '/bootstrap.php';

if (function_exists('oci_connect')) {
    $username = env_value('DB_USERNAME', 'example');
    $password = env_value('DB_PASSWORD', 'example');
    $db_name = env_value('DB_NAME', '//localhost/xe');
    $con = @oci_connect($username, $password, $db_name);
    if (!$con) {
        http_response_code(500);
        exit('The shop database is not available.');
    }
} else {
    require_once __DIR__ . '/sqlite_oci.php';
    $con = shop_connect();
}

function user_from_session($con): ?array
{
    if (!empty($_SESSION['userid'])) {
        $sql = 'SELECT USER_ID, NAME, ROLE, EMAIL FROM User1 WHERE USER_ID = :id';
        $stid = oci_parse($con, $sql);
        $id = $_SESSION['userid'];
        oci_bind_by_name($stid, ':id', $id);
    } elseif (!empty($_SESSION['username'])) {
        $sql = 'SELECT USER_ID, NAME, ROLE, EMAIL FROM User1 WHERE Name = :name';
        $stid = oci_parse($con, $sql);
        $name = $_SESSION['username'];
        oci_bind_by_name($stid, ':name', $name);
    } else {
        return null;
    }
    if (!oci_execute($stid)) {
        return null;
    }
    $row = oci_fetch_assoc($stid);
    return $row ?: null;
}
