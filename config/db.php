<?php
// ============================================================
//  config/db.php — Database Connection
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'mysql');
define('DB_NAME', 'rangpuria_parcel');

define('SITE_NAME', 'Rangpuria Parcel');
define('SITE_URL', 'http://localhost/rangpuria-parcel');
define('SITE_EMAIL', 'info@rangpuriaparcel.com');
define('SITE_PHONE', '+880 1700-000000');
define('CURRENCY', '৳');
define('SHIPPING_COST', 60);
define('FREE_SHIPPING_MIN', 1000);

// SMTP settings (PHPMailer)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your@gmail.com');
define('SMTP_PASS', 'your_app_password');

// bKash settings
define('BKASH_MERCHANT', '01XXXXXXXXX');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}
