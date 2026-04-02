<?php
// pages/ajax/coupon.php
require_once '../../includes/functions.php';
header('Content-Type: application/json');

$code    = sanitize($_POST['code'] ?? '');
$subtotal = getCartTotal();

$result = validateCoupon($code, $subtotal);
echo json_encode($result);
