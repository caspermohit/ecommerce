<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/mailer.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !isset($_POST['submit'])) {
    header('Location: contactus.php');
    exit;
}
require_csrf();

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$shop = env_value('MAIL_FROM', env_value('MAIL_USERNAME'));

if ($name !== '' && $message !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && filter_var($shop, FILTER_VALIDATE_EMAIL)) {
    send_mail(
        $shop,
        'Message from Cleck E-market',
        '<p>' . h($name) . ' (' . h($email) . ') wrote:</p><p>' . nl2br(h($message)) . '</p>'
    );
}
header('Location: contactus.php');
exit;
