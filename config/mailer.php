<?php

require_once __DIR__ . '/bootstrap.php';

function send_mail(string $to, string $subject, string $html, array $attachments = []): bool
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $password = env_value('MAIL_PASSWORD');
    $username = env_value('MAIL_USERNAME');
    if ($password === '' || $username === '') {
        return false;
    }

    require_once dirname(__DIR__) . '/scripts/PHPMailerAutoload.php';
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = env_value('MAIL_HOST', 'smtp.gmail.com');
    $mail->SMTPAuth = true;
    $mail->Username = $username;
    $mail->Password = $password;
    $mail->SMTPSecure = env_value('MAIL_ENCRYPTION', 'tls');
    $mail->Port = (int) env_value('MAIL_PORT', '587');
    $from = env_value('MAIL_FROM', $username);
    $mail->setFrom($from, 'Cleck E-market');
    $mail->addAddress($to);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $html;
    foreach ($attachments as $path) {
        if (is_string($path) && is_readable($path)) {
            $mail->addAttachment($path);
        }
    }
    return (bool) $mail->send();
}
