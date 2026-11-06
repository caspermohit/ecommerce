<?php
require_once __DIR__ . '/config/database.php';

if (empty($_SESSION['userid']) && empty($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !isset($_POST['submit'])) {
    header('Location: product.php');
    exit;
}
require_csrf();

$user = user_from_session($con);
$productId = (string) ($_POST['hidden_id'] ?? '');
$quantity = (int) ($_POST['hidden_quantity'] ?? 0);

if (!$user || !ctype_digit($productId) || $quantity < 1 || $quantity > 99) {
    header('Location: product.php');
    exit;
}

$userId = $user['USER_ID'];
$stid = oci_parse($con, 'SELECT PRODUCT_ID, STOCK FROM PRODUCT WHERE PRODUCT_ID = :id');
oci_bind_by_name($stid, ':id', $productId);
oci_execute($stid);
$product = oci_fetch_assoc($stid);
if (!$product || (int) $product['STOCK'] < $quantity) {
    header('Location: product.php');
    exit;
}

$insert = oci_parse($con, 'INSERT INTO CART VALUES (seq_cart.nextval, :user_id, :product_id, :qty)');
oci_bind_by_name($insert, ':user_id', $userId);
oci_bind_by_name($insert, ':product_id', $productId);
oci_bind_by_name($insert, ':qty', $quantity);
oci_execute($insert);

$stock = (int) $product['STOCK'] - $quantity;
$update = oci_parse($con, 'UPDATE PRODUCT SET STOCK = :stock WHERE PRODUCT_ID = :id');
oci_bind_by_name($update, ':stock', $stock);
oci_bind_by_name($update, ':id', $productId);
oci_execute($update);

header('Location: product.php');
exit;
