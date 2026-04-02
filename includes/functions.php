<?php
// ============================================================
//  includes/functions.php — Helper Functions
// ============================================================

require_once __DIR__ . '/../config/db.php';

// ── Session ──────────────────────────────────────────────────
function startSession() {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    startSession();
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/pages/login.php');
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }
}

// ── Security ─────────────────────────────────────────────────
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function generateOrderNumber() {
    return 'RP-' . strtoupper(substr(md5(uniqid()), 0, 8)) . '-' . date('Ymd');
}

function createSlug($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9\-]/', '-', $string);
    return preg_replace('/-+/', '-', $string);
}

// ── Flash Messages ────────────────────────────────────────────
function setFlash($type, $message) {
    startSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    startSession();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlash() {
    $flash = getFlash();
    if ($flash) {
        $cls = $flash['type'] === 'success' ? 'alert-success' : ($flash['type'] === 'error' ? 'alert-danger' : 'alert-info');
        echo '<div class="alert ' . $cls . ' alert-dismissible fade show" role="alert">'
             . sanitize($flash['message'])
             . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// ── Products ──────────────────────────────────────────────────
function getProducts($limit = 12, $offset = 0, $category_id = null, $search = null, $sort = 'newest', $featured = false) {
    $db = getDB();
    $where = ['p.is_active = 1'];
    $params = [];

    if ($category_id) { $where[] = 'p.category_id = :cat'; $params[':cat'] = $category_id; }
    if ($search)      { $where[] = 'p.name LIKE :q';      $params[':q']   = '%' . $search . '%'; }
    if ($featured)    { $where[] = 'p.is_featured = 1'; }

    $orderBy = match($sort) {
        'price_asc'  => 'p.discounted_price ASC',
        'price_desc' => 'p.discounted_price DESC',
        'popular'    => 'p.views DESC',
        default      => 'p.created_at DESC',
    };

    $sql = 'SELECT p.*, c.name AS category_name,
                   COALESCE(AVG(r.rating),0) AS avg_rating,
                   COUNT(r.id) AS review_count
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            LEFT JOIN reviews r ON r.product_id = p.id AND r.is_approved = 1
            WHERE ' . implode(' AND ', $where) . '
            GROUP BY p.id
            ORDER BY ' . $orderBy . '
            LIMIT :lim OFFSET :off';

    $stmt = $db->prepare($sql);
    foreach ($params as $k => $v) $stmt->bindValue($k, $v);
    $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':off', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getProductBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare('SELECT p.*, c.name AS category_name,
                                  COALESCE(AVG(r.rating),0) AS avg_rating,
                                  COUNT(r.id) AS review_count
                           FROM products p
                           LEFT JOIN categories c ON c.id = p.category_id
                           LEFT JOIN reviews r ON r.product_id = p.id AND r.is_approved = 1
                           WHERE p.slug = :slug AND p.is_active = 1
                           GROUP BY p.id');
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch();
}

function getProductById($id) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function countProducts($category_id = null, $search = null) {
    $db = getDB();
    $where = ['is_active = 1'];
    $params = [];
    if ($category_id) { $where[] = 'category_id = :cat'; $params[':cat'] = $category_id; }
    if ($search)      { $where[] = 'name LIKE :q';      $params[':q']   = '%' . $search . '%'; }
    $stmt = $db->prepare('SELECT COUNT(*) FROM products WHERE ' . implode(' AND ', $where));
    $stmt->execute($params);
    return (int)$stmt->fetchColumn();
}

function getCategories() {
    $db = getDB();
    return $db->query('SELECT * FROM categories WHERE is_active=1 ORDER BY sort_order')->fetchAll();
}

function getCategoryBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM categories WHERE slug = :slug AND is_active=1');
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch();
}

// ── Cart ──────────────────────────────────────────────────────
function getCartKey() {
    startSession();
    return isLoggedIn() ? null : (session_id());
}

function addToCart($product_id, $quantity = 1) {
    startSession();
    $db = getDB();
    $user_id = $_SESSION['user_id'] ?? null;
    $session_id = $user_id ? null : session_id();

    // check existing
    $stmt = $db->prepare('SELECT id, quantity FROM cart WHERE product_id=:pid AND '
        . ($user_id ? 'user_id=:uid' : 'session_id=:sid'));
    $params = [':pid' => $product_id];
    if ($user_id) $params[':uid'] = $user_id; else $params[':sid'] = $session_id;
    $stmt->execute($params);
    $existing = $stmt->fetch();

    if ($existing) {
        $db->prepare('UPDATE cart SET quantity=quantity+:q WHERE id=:id')
           ->execute([':q' => $quantity, ':id' => $existing['id']]);
    } else {
        $db->prepare('INSERT INTO cart (user_id, session_id, product_id, quantity) VALUES (:uid,:sid,:pid,:q)')
           ->execute([':uid' => $user_id, ':sid' => $session_id, ':pid' => $product_id, ':q' => $quantity]);
    }
}

function getCartItems() {
    startSession();
    $db = getDB();
    $user_id = $_SESSION['user_id'] ?? null;
    $session_id = $user_id ? null : session_id();
    $cond = $user_id ? 'c.user_id=:id' : 'c.session_id=:id';
    $id   = $user_id ?? $session_id;
    $stmt = $db->prepare("SELECT c.*, p.name, p.image, p.stock,
                                  p.discounted_price AS price
                           FROM cart c
                           JOIN products p ON p.id=c.product_id
                           WHERE $cond");
    $stmt->execute([':id' => $id]);
    return $stmt->fetchAll();
}

function getCartCount() {
    $items = getCartItems();
    return array_sum(array_column($items, 'quantity'));
}

function getCartTotal() {
    $items = getCartItems();
    return array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
}

function updateCartItem($cart_id, $quantity) {
    $db = getDB();
    if ($quantity < 1) {
        $db->prepare('DELETE FROM cart WHERE id=:id')->execute([':id' => $cart_id]);
    } else {
        $db->prepare('UPDATE cart SET quantity=:q WHERE id=:id')->execute([':q' => $quantity, ':id' => $cart_id]);
    }
}

function removeCartItem($cart_id) {
    getDB()->prepare('DELETE FROM cart WHERE id=:id')->execute([':id' => $cart_id]);
}

function clearCart() {
    startSession();
    $db = getDB();
    $user_id = $_SESSION['user_id'] ?? null;
    $session_id = $user_id ? null : session_id();
    if ($user_id) {
        $db->prepare('DELETE FROM cart WHERE user_id=:id')->execute([':id' => $user_id]);
    } else {
        $db->prepare('DELETE FROM cart WHERE session_id=:id')->execute([':id' => $session_id]);
    }
}

// ── Wishlist ──────────────────────────────────────────────────
function toggleWishlist($product_id) {
    requireLogin();
    $db = getDB();
    $uid = $_SESSION['user_id'];
    $stmt = $db->prepare('SELECT id FROM wishlist WHERE user_id=:u AND product_id=:p');
    $stmt->execute([':u' => $uid, ':p' => $product_id]);
    if ($stmt->fetch()) {
        $db->prepare('DELETE FROM wishlist WHERE user_id=:u AND product_id=:p')->execute([':u' => $uid, ':p' => $product_id]);
        return false;
    } else {
        $db->prepare('INSERT INTO wishlist (user_id,product_id) VALUES (:u,:p)')->execute([':u' => $uid, ':p' => $product_id]);
        return true;
    }
}

function isInWishlist($product_id) {
    if (!isLoggedIn()) return false;
    $db = getDB();
    $stmt = $db->prepare('SELECT id FROM wishlist WHERE user_id=:u AND product_id=:p');
    $stmt->execute([':u' => $_SESSION['user_id'], ':p' => $product_id]);
    return (bool)$stmt->fetch();
}

// ── Coupon ────────────────────────────────────────────────────
function validateCoupon($code, $subtotal) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM coupons WHERE code=:c AND is_active=1 AND (expires_at IS NULL OR expires_at>=CURDATE()) AND used_count<max_uses');
    $stmt->execute([':c' => strtoupper(trim($code))]);
    $coupon = $stmt->fetch();
    if (!$coupon) return ['valid' => false, 'message' => 'Invalid or expired coupon'];
    if ($subtotal < $coupon['min_order']) return ['valid' => false, 'message' => 'Minimum order ৳' . $coupon['min_order'] . ' required'];
    $discount = $coupon['type'] === 'percent' ? ($subtotal * $coupon['value'] / 100) : $coupon['value'];
    return ['valid' => true, 'discount' => round($discount, 2), 'coupon' => $coupon];
}

// ── Reviews ───────────────────────────────────────────────────
function getProductReviews($product_id) {
    $db = getDB();
    $stmt = $db->prepare('SELECT r.*, u.name AS user_name, u.profile_image FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.product_id=:p AND r.is_approved=1 ORDER BY r.created_at DESC');
    $stmt->execute([':p' => $product_id]);
    return $stmt->fetchAll();
}

// ── Orders ────────────────────────────────────────────────────
function getUserOrders($user_id) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM orders WHERE user_id=:u ORDER BY created_at DESC');
    $stmt->execute([':u' => $user_id]);
    return $stmt->fetchAll();
}

function getOrderItems($order_id) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM order_items WHERE order_id=:o');
    $stmt->execute([':o' => $order_id]);
    return $stmt->fetchAll();
}

// ── Formatting ────────────────────────────────────────────────
function formatPrice($amount) {
    return CURRENCY . number_format($amount, 2);
}

function productImage($image) {
    $path = SITE_URL . '/uploads/products/' . ($image ?: 'placeholder.jpg');
    return $path;
}

function timeAgo($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return round($diff/60) . ' min ago';
    if ($diff < 86400) return round($diff/3600) . ' hours ago';
    return date('d M Y', strtotime($datetime));
}

function stars($rating) {
    $html = '<span class="stars">';
    for ($i = 1; $i <= 5; $i++) {
        $html .= '<i class="fas fa-star' . ($i <= $rating ? '' : '-o') . '"></i>';
    }
    return $html . '</span>';
}

function paginate($total, $perPage, $currentPage, $baseUrl) {
    $totalPages = ceil($total / $perPage);
    if ($totalPages <= 1) return '';
    $html = '<nav><ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $totalPages; $i++) {
        $active = $i == $currentPage ? 'active' : '';
        $sep = strpos($baseUrl, '?') !== false ? '&' : '?';
        $html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . $baseUrl . $sep . 'page=' . $i . '">' . $i . '</a></li>';
    }
    $html .= '</ul></nav>';
    return $html;
}

// ── Image Upload ──────────────────────────────────────────────
function uploadImage($file, $folder = 'products') {
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($file['type'], $allowed)) return ['success' => false, 'error' => 'Invalid image type'];
    if ($file['size'] > 2 * 1024 * 1024) return ['success' => false, 'error' => 'Image too large (max 2MB)'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid() . '.' . $ext;
    $dir = __DIR__ . '/../uploads/' . $folder . '/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (move_uploaded_file($file['tmp_name'], $dir . $name)) {
        return ['success' => true, 'filename' => $name];
    }
    return ['success' => false, 'error' => 'Upload failed'];
}
