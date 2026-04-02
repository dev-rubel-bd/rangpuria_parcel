<?php
// pages/ajax/cart.php
require_once '../../includes/functions.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch($action) {
    case 'add':
        $product_id = (int)($_POST['product_id'] ?? 0);
        $quantity   = max(1, (int)($_POST['quantity'] ?? 1));
        $product    = getProductById($product_id);
        if (!$product || !$product['is_active']) {
            echo json_encode(['success'=>false,'message'=>'Product not found']);
            exit;
        }
        if ($product['stock'] < $quantity) {
            echo json_encode(['success'=>false,'message'=>'Insufficient stock']);
            exit;
        }
        addToCart($product_id, $quantity);
        echo json_encode(['success'=>true,'cart_count'=>getCartCount()]);
        break;

    case 'update':
        $cart_id  = (int)($_POST['cart_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        updateCartItem($cart_id, $quantity);
        echo json_encode(['success'=>true]);
        break;

    case 'remove':
        $cart_id = (int)($_POST['cart_id'] ?? 0);
        removeCartItem($cart_id);
        echo json_encode(['success'=>true]);
        break;

    default:
        echo json_encode(['success'=>false,'message'=>'Invalid action']);
}
