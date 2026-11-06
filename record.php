<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/mailer.php';

$output = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['CREATE'])) {
    require_csrf();
    $uname = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $pass = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');
    $mobile = trim((string) ($_POST['mobile'] ?? ''));
    $address = trim((string) ($_POST['address'] ?? ''));
    $role = (string) ($_POST['rolelist'] ?? '');
    $gender = (string) ($_POST['gender'] ?? '');

    if (!preg_match('/^[A-Za-z0-9]{3,40}$/', $uname)) {
        $output = 'Username must be 3 to 40 letters or numbers.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $output = 'Enter a valid email address.';
    } elseif ($pass !== $confirm) {
        $output = 'The passwords do not match.';
    } elseif (strlen($pass) < 12 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/\d/', $pass)) {
        $output = 'Use at least 12 characters, with a letter and a number.';
    } elseif (!preg_match('/^[0-9+\-\s]{7,20}$/', $mobile)) {
        $output = 'Enter a mobile number.';
    } elseif ($address === '' || strlen($address) > 200) {
        $output = 'Enter an address.';
    } elseif (!in_array($gender, ['Male', 'Female'], true)) {
        $output = 'Choose a gender.';
    } elseif (!in_array($role, ['Customer', 'Trader'], true)) {
        $output = 'Choose customer or trader. Admin accounts are not created here.';
    } else {
        $check = oci_parse($con, 'SELECT USER_ID FROM User1 WHERE Name = :name OR Email = :email');
        oci_bind_by_name($check, ':name', $uname);
        oci_bind_by_name($check, ':email', $email);
        oci_execute($check);
        $existing = oci_fetch_assoc($check);
        if ($existing) {
            $output = 'That username or email is already registered.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $vkey = bin2hex(random_bytes(16));
            $sql = 'INSERT INTO User1 (Name, Email, Contact_no, Address, Gender, Role, Password, vkey)
                    VALUES (:name, :email, :mobile, :address, :gender, :role, :pass, :vkey)';
            $stid = oci_parse($con, $sql);
            oci_bind_by_name($stid, ':name', $uname);
            oci_bind_by_name($stid, ':email', $email);
            oci_bind_by_name($stid, ':mobile', $mobile);
            oci_bind_by_name($stid, ':address', $address);
            oci_bind_by_name($stid, ':gender', $gender);
            oci_bind_by_name($stid, ':role', $role);
            oci_bind_by_name($stid, ':pass', $hash);
            oci_bind_by_name($stid, ':vkey', $vkey);
            if (!oci_execute($stid)) {
                $output = 'The account was not created. The PASSWORD column must be VARCHAR2(255).';
            } else {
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
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create account | Cleck E-market</title>
</head>
<body>
    <div class="container">
        <p><?php echo h($output); ?></p>
        <p><a href="signup.php">Try again</a></p>
    </div>
</body>
</html>
