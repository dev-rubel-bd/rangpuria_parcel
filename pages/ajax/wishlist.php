<?php
// pages/ajax/wishlist.php
require_once '../../includes/functions.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success'=>false,'redirect'=> SITE_URL . '/pages/login.php']);
    exit;
}

$product_id = (int)($_POST['product_id'] ?? 0);
if (!$product_id) {
    echo json_encode(['success'=>false,'message'=>'Invalid product']);
    exit;
}

$added = toggleWishlist($product_id);
echo json_encode(['success'=>true,'added'=>$added]);
