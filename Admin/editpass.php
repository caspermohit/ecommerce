<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/../config/account.php';

$result = save_password($con);
if ($result === '') {
    header('Location: updated.php');
    exit;
}
if ($result !== null) {
    echo h($result);
}
