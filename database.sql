-- ============================================================
-- E-Commerce Database Schema
-- Run this file in phpMyAdmin or MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_db;

-- ============================================================
-- Table: categories
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Table: products
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT 'default.jpg',
    featured TINYINT(1) DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Table: users
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    status ENUM('active','banned') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Table: admin_users
-- ============================================================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('superadmin','admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Table: cart (DB-backed cart, session-linked)
-- ============================================================
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cart_item (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Table: orders
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    address TEXT NOT NULL,
    city VARCHAR(100),
    zip_code VARCHAR(20),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Table: order_items
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- Seed: Categories
-- ============================================================
INSERT INTO categories (name, slug, description) VALUES
('Electronics', 'electronics', 'Gadgets, phones, laptops and more'),
('Clothing', 'clothing', 'Fashion for men and women'),
('Books', 'books', 'Bestsellers, textbooks, fiction'),
('Home & Garden', 'home-garden', 'Furniture, decor, and tools'),
('Sports', 'sports', 'Fitness gear and outdoor equipment');

-- ============================================================
-- Seed: Products
-- ============================================================
INSERT INTO products (category_id, name, slug, description, price, stock, featured) VALUES
(1, 'Wireless Bluetooth Headphones', 'wireless-bluetooth-headphones', 'Premium sound quality with 30hr battery life and noise cancellation.', 79.99, 50, 1),
(1, 'Mechanical Keyboard', 'mechanical-keyboard', 'RGB backlit mechanical keyboard with tactile blue switches.', 49.99, 30, 1),
(1, 'USB-C Hub 7-in-1', 'usb-c-hub-7in1', 'Expand your ports with HDMI, USB-A, SD card, and more.', 34.99, 75, 0),
(1, 'Smartphone Stand', 'smartphone-stand', 'Adjustable aluminum desk stand for phones and tablets.', 18.99, 120, 0),
(2, 'Classic Cotton T-Shirt', 'classic-cotton-tshirt', 'Soft 100% cotton t-shirt available in multiple colors.', 14.99, 200, 1),
(2, 'Slim Fit Jeans', 'slim-fit-jeans', 'Stylish slim fit denim jeans for everyday wear.', 39.99, 80, 0),
(2, 'Running Sneakers', 'running-sneakers', 'Lightweight breathable sneakers for running and casual use.', 59.99, 60, 1),
(3, 'Clean Code by Robert Martin', 'clean-code-book', 'A handbook of agile software craftsmanship.', 29.99, 40, 0),
(3, 'The Pragmatic Programmer', 'pragmatic-programmer', 'Your journey to mastery in software development.', 34.99, 35, 0),
(4, 'Ceramic Coffee Mug Set', 'ceramic-coffee-mug-set', 'Set of 4 handcrafted ceramic mugs with wooden tray.', 24.99, 90, 0),
(4, 'LED Desk Lamp', 'led-desk-lamp', 'Adjustable brightness LED lamp with USB charging port.', 32.99, 55, 1),
(5, 'Yoga Mat Premium', 'yoga-mat-premium', 'Non-slip 6mm thick eco-friendly yoga mat with carry strap.', 27.99, 70, 0);

-- ============================================================
-- Seed: Admin User (password: admin123)
-- ============================================================
INSERT INTO admin_users (name, email, password, role) VALUES
('Super Admin', 'admin@store.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin');

-- Note: Default admin password is "password" (bcrypt hash above)
-- Change immediately after setup!
-- To generate a new hash in PHP: echo password_hash('yourpassword', PASSWORD_BCRYPT);
