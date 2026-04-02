-- ============================================================
--  Rangpuria Parcel — Full Database Schema
--  Created: 2025
-- ============================================================

CREATE DATABASE IF NOT EXISTS rangpuria_parcel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rangpuria_parcel;

-- -------------------------------------------------------
-- USERS
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    profile_image VARCHAR(255) DEFAULT 'default.png',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- -------------------------------------------------------
-- ADMINS
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('superadmin','admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -------------------------------------------------------
-- CATEGORIES
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    icon VARCHAR(100) DEFAULT 'fa-tag',
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -------------------------------------------------------
-- PRODUCTS
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    discount_percent DECIMAL(5,2) DEFAULT 0.00,
    discounted_price DECIMAL(10,2) GENERATED ALWAYS AS (price - (price * discount_percent / 100)) STORED,
    stock INT DEFAULT 0,
    sku VARCHAR(100),
    image VARCHAR(255),
    gallery JSON,
    brand VARCHAR(100),
    weight DECIMAL(8,2),
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- CART
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(100),
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- COUPONS
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    type ENUM('percent','fixed') DEFAULT 'percent',
    value DECIMAL(10,2) NOT NULL,
    min_order DECIMAL(10,2) DEFAULT 0.00,
    max_uses INT DEFAULT 100,
    used_count INT DEFAULT 0,
    expires_at DATE,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -------------------------------------------------------
-- ORDERS
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150),
    address TEXT NOT NULL,
    city VARCHAR(100),
    district VARCHAR(100),
    zip VARCHAR(20),
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0.00,
    shipping DECIMAL(10,2) DEFAULT 0.00,
    total DECIMAL(10,2) NOT NULL,
    coupon_code VARCHAR(50),
    payment_method ENUM('cod','bkash') DEFAULT 'cod',
    payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
    order_status ENUM('pending','confirmed','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- -------------------------------------------------------
-- ORDER ITEMS
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(200) NOT NULL,
    product_image VARCHAR(255),
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- -------------------------------------------------------
-- PAYMENTS
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    method ENUM('cod','bkash') NOT NULL,
    transaction_id VARCHAR(100),
    bkash_number VARCHAR(20),
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    paid_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- REVIEWS
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    title VARCHAR(200),
    comment TEXT,
    is_approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- WISHLIST
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- CONTACT MESSAGES
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -------------------------------------------------------
-- BANNERS
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    subtitle VARCHAR(300),
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -------------------------------------------------------
-- SEED DATA
-- -------------------------------------------------------

-- Default admin (password: admin123)
INSERT INTO admins (name, email, password, role) VALUES
('Super Admin', 'admin@rangpuriaparcel.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin');

-- Categories
INSERT INTO categories (name, slug, icon, sort_order) VALUES
('Men''s Fashion', 'mens-fashion', 'fa-male', 1),
('Women''s Fashion', 'womens-fashion', 'fa-female', 2),
('Kids', 'kids', 'fa-child', 3),
('Electronics', 'electronics', 'fa-microchip', 4),
('Home & Living', 'home-living', 'fa-home', 5),
('Beauty & Health', 'beauty-health', 'fa-heartbeat', 6),
('Sports', 'sports', 'fa-football-ball', 7),
('Books', 'books', 'fa-book', 8);

-- Sample Coupons
INSERT INTO coupons (code, type, value, min_order, expires_at) VALUES
('WELCOME10', 'percent', 10, 500, '2026-12-31'),
('SAVE50', 'fixed', 50, 300, '2026-12-31'),
('RANGPUR20', 'percent', 20, 1000, '2026-12-31');

-- Sample Products
INSERT INTO products (category_id, name, slug, description, short_description, price, discount_percent, stock, sku, image, is_featured) VALUES
(1, 'Premium Cotton T-Shirt', 'premium-cotton-tshirt', 'High quality premium cotton t-shirt for men. Comfortable fit with modern design perfect for everyday wear.', 'Premium cotton comfort wear for men', 850.00, 10, 50, 'SKU-001', 'product1.jpg', 1),
(2, 'Elegant Saree', 'elegant-saree', 'Beautiful handcrafted saree with intricate design. Perfect for special occasions and festivals.', 'Handcrafted elegant saree for women', 2500.00, 15, 30, 'SKU-002', 'product2.jpg', 1),
(4, 'Wireless Headphones', 'wireless-headphones', 'Crystal clear audio with deep bass. 30-hour battery life with fast charging support.', 'Premium wireless headphones with 30hr battery', 3200.00, 20, 25, 'SKU-003', 'product3.jpg', 1),
(4, 'Smart Watch', 'smart-watch', 'Feature-rich smartwatch with health monitoring, GPS, and 7-day battery life. Water resistant.', 'Smart watch with health monitoring', 5500.00, 5, 15, 'SKU-004', 'product4.jpg', 1),
(1, 'Formal Shirt', 'formal-shirt', 'Premium formal shirt for professional settings. Wrinkle-free fabric with slim fit design.', 'Slim fit professional formal shirt', 1200.00, 0, 40, 'SKU-005', 'product5.jpg', 0),
(3, 'Kids Cartoon Backpack', 'kids-cartoon-backpack', 'Colorful and durable backpack for kids. Multiple compartments with comfortable straps.', 'Colorful durable kids school backpack', 650.00, 10, 60, 'SKU-006', 'product6.jpg', 1),
(5, 'Modern Table Lamp', 'modern-table-lamp', 'Minimalist LED table lamp with adjustable brightness. Perfect for study and work desk.', 'LED table lamp with adjustable brightness', 1800.00, 0, 20, 'SKU-007', 'product7.jpg', 0),
(6, 'Skin Care Set', 'skin-care-set', 'Complete skin care routine set with cleanser, toner, moisturizer and SPF sunscreen.', 'Complete daily skin care routine set', 2200.00, 25, 35, 'SKU-008', 'product8.jpg', 1);
