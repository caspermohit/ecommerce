<?php
require_once __DIR__ . '/config/database.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !isset($_POST['done'])) {
    header('Location: checkout.php');
    exit;
}
require_csrf();

$user = user_from_session($con);
if (!$user) {
    header('Location: login.php');
    exit;
}

$day = (string) ($_POST['taskoption'] ?? '');
$slot = (string) ($_POST['timeoption'] ?? '');
$slots = ['10-13', '13-16', '16-19'];
if (!in_array($slot, $slots, true) || !preg_match('/^[A-Za-z]+-\d{2}-\d{2}-\d{4}$/', $day)) {
    header('Location: paydone.php');
    exit;
}

$userId = $user['USER_ID'];
$cart = oci_parse($con, 'SELECT PRODUCT_ID, QTY FROM CART WHERE USER_ID = :id');
oci_bind_by_name($cart, ':id', $userId);
oci_execute($cart);

$qty = 0;
$productId = 0;
$insert = oci_parse(
    $con,
    "INSERT INTO ORDER1 (ORDER_ID, TOTAL_ORDERS, PRODUCT_ID, PAYMENT_STATUS, ORDER_TIME, COLLECTION_SLOT, COLLECTION_DAY, DELIVER_STATUS)
     VALUES (SEQ_ORDER1.nextval, :qty, :product_id, 'Y', SYSDATE, :slot, :day, 'Y')"
);
oci_bind_by_name($insert, ':qty', $qty);
oci_bind_by_name($insert, ':product_id', $productId);
oci_bind_by_name($insert, ':slot', $slot);
oci_bind_by_name($insert, ':day', $day);
$placed = false;
while ($row = oci_fetch_assoc($cart)) {
    $qty = $row['QTY'];
    $productId = $row['PRODUCT_ID'];
    if (oci_execute($insert, OCI_NO_AUTO_COMMIT)) {
        $placed = true;
    }
}
if ($placed) {
    oci_commit($con);
    header('Location: invoice.php');
    exit;
}
oci_rollback($con);
header('Location: checkout.php');
exit;
