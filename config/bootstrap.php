<?php

function load_env(string $path): void
{
    if (!is_readable($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
        return;
    }
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        $eq = strpos($line, '=');
        if ($eq === false) {
            continue;
        }
        $key = trim(substr($line, 0, $eq));
        $value = trim(substr($line, $eq + 1));
        if ($value !== '' && ($value[0] === '"' || $value[0] === "'")) {
            $value = trim($value, "\"'");
        }
        if ($key !== '' && getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}

load_env(dirname(__DIR__) . '/.env');

function env_value(string $key, string $default = ''): string
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }
    return $value;
}

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: same-origin');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

function csrf_ok(): bool
{
    $sent = $_POST['csrf'] ?? '';
    $saved = $_SESSION['csrf'] ?? '';
    return is_string($sent) && is_string($saved) && $saved !== '' && hash_equals($saved, $sent);
}

function require_csrf(): void
{
    if (!csrf_ok()) {
        http_response_code(403);
        exit('The form expired. Go back and submit it again.');
    }
}

function require_role(string $role): void
{
    if (empty($_SESSION['userid']) || (string) ($_SESSION['role'] ?? '') !== $role) {
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $login = (preg_match('#/(Admin|trader)(/|$)#', $script) ? '../' : '') . 'login.php';
        if (!headers_sent()) {
            header('Location: ' . $login);
            exit;
        }
        http_response_code(403);
        exit('Sign in with the correct account to view this page.');
    }
}

function password_matches(string $stored, string $given): bool
{
    if ($stored === '' || $given === '') {
        return false;
    }
    $info = password_get_info($stored);
    if (($info['algo'] ?? 0) !== 0) {
        return password_verify($given, $stored);
    }
    return hash_equals($stored, $given);
}

function needs_rehash(string $stored): bool
{
    $info = password_get_info($stored);
    if (($info['algo'] ?? 0) === 0) {
        return true;
    }
    return password_needs_rehash($stored, PASSWORD_DEFAULT);
}

function bound_in_clause(array $values, string $prefix, int $max = 20): array
{
    $placeholders = [];
    $binds = [];
    $i = 0;
    foreach ($values as $value) {
        if ($i >= $max || !is_scalar($value)) {
            continue;
        }
        $text = trim((string) $value);
        if ($text === '' || strlen($text) > 80) {
            continue;
        }
        $key = $prefix . $i;
        $placeholders[] = ':' . $key;
        $binds[$key] = $text;
        $i++;
    }
    return [$placeholders, $binds];
}

function product_card(array $row): string
{
    $id = (string) ($row['PRODUCT_ID'] ?? '');
    $name = (string) ($row['PRODUCT_NAME'] ?? '');
    $category = (string) ($row['CATEGORY'] ?? '');
    $price = (string) ($row['PRICE'] ?? '');
    $image = (string) ($row['IMAGE'] ?? '');
    $info = (string) ($row['INFORMATION'] ?? '');
    $allergy = (string) ($row['ALLERGY_INFO'] ?? '');
    $img = $image !== ''
        ? '<img src="' . h($image) . '" alt="' . h($name) . '" width="100" height="100">'
        : 'No image found.';

    return '<div class="col-md-4"><div class="product-card">'
        . '<form method="post" action="add_cart.php">'
        . csrf_field()
        . $img
        . '<h2 class="h5">' . h($name) . '</h2>'
        . '<p>' . h($category) . '</p>'
        . '<p>£' . h($price) . '</p>'
        . '<label for="qty-' . h($id) . '">Quantity</label>'
        . '<input type="number" name="hidden_quantity" id="qty-' . h($id) . '" min="1" max="99" value="1" class="form-control" required>'
        . '<input type="hidden" name="hidden_id" value="' . h($id) . '">'
        . '<button type="submit" name="submit" value="1" class="btn btn-primary btn-block">Add to cart</button>'
        . '<div class="overlay"><p class="text">' . h($info) . '</p><p class="text-info1">Allergy: ' . h($allergy) . '</p></div>'
        . '</form>'
        . '<form method="post" action="review.php">'
        . '<input type="hidden" name="id" value="' . h($id) . '">'
        . '<button type="submit" name="submit" class="btn btn-outline-secondary">Reviews</button>'
        . '</form></div></div>';
}
