<?php
require_once __DIR__ . '/config/mailer.php';

$email = (string) ($_SESSION['email'] ?? '');
$uname = (string) ($_SESSION['username'] ?? '');
$vkey = (string) ($_SESSION['vkey'] ?? '');
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
$link = $scheme . '://' . $host . $base . '/verify.php?email=' . rawurlencode($email) . '&vkey=' . rawurlencode($vkey);

send_mail(
    $email,
    'Confirm your Cleck E-market account',
    '<p>Hello ' . h($uname) . ',</p><p>Open this link to confirm the account: <a href="' . h($link) . '">' . h($link) . '</a></p>'
);
header('Location: thankyou.php');
exit;
