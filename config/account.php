<?php

require_once __DIR__ . '/mailer.php';

function save_password($con): ?string
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !isset($_POST['edit'])) {
        return null;
    }
    if (empty($_SESSION['userid'])) {
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $login = (preg_match('#/(Admin|trader)(/|$)#', $script) ? '../' : '') . 'login.php';
        header('Location: ' . $login);
        exit;
    }
    require_csrf();

    $id = (string) ($_POST['id'] ?? '');
    $pass = (string) ($_POST['pass'] ?? '');
    $email = (string) ($_POST['email'] ?? '');
    $sessionId = (string) $_SESSION['userid'];
    $role = (string) ($_SESSION['role'] ?? '');

    if ($id === '' || !ctype_digit($id)) {
        return 'That account could not be updated.';
    }
    if ($role !== 'Admin' && $sessionId !== $id) {
        http_response_code(403);
        exit('You can change only your own password.');
    }
    if (strlen($pass) < 12 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/\d/', $pass)) {
        return 'Use at least 12 characters, with a letter and a number.';
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stid = oci_parse($con, 'UPDATE User1 SET Password = :pass WHERE User_ID = :id');
    oci_bind_by_name($stid, ':pass', $hash);
    oci_bind_by_name($stid, ':id', $id);
    if (!oci_execute($stid)) {
        return 'The password was not saved. The PASSWORD column must be VARCHAR2(255).';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        send_mail(
            $email,
            'Password changed',
            '<p>Your Cleck E-market password was changed. If you did not do this, contact the shop.</p>'
        );
    }
    return '';
}
