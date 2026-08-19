-- =========================================================
-- ALYAN & ROHAIL E-COMMERCE DATABASE
-- =========================================================

CREATE DATABASE IF NOT EXISTS alyan_rohail_shop
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE alyan_rohail_shop;


-- =========================================================
-- ADMINS
-- =========================================================

CREATE TABLE IF NOT EXISTS admins (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(100) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB;


-- =========================================================
-- PRODUCTS
-- =========================================================

CREATE TABLE IF NOT EXISTS products (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(255) NOT NULL,

    description TEXT,

    price DECIMAL(10,2) NOT NULL DEFAULT 0,

    image VARCHAR(1000) DEFAULT '',

    stock INT NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB;


-- =========================================================
-- ORDERS
-- =========================================================

CREATE TABLE IF NOT EXISTS orders (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    customer_name VARCHAR(255) NOT NULL,

    email VARCHAR(255) NOT NULL,

    phone VARCHAR(50) NOT NULL,

    address TEXT NOT NULL,

    city VARCHAR(100) NOT NULL,

    total DECIMAL(10,2) NOT NULL DEFAULT 0,

    status VARCHAR(50) NOT NULL DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB;


-- =========================================================
-- ORDER ITEMS
-- =========================================================

CREATE TABLE IF NOT EXISTS order_items (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_id INT UNSIGNED NOT NULL,

    product_id INT UNSIGNED NOT NULL,

    product_name VARCHAR(255) NOT NULL,

    price DECIMAL(10,2) NOT NULL,

    quantity INT NOT NULL DEFAULT 1,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_order_items_order

        FOREIGN KEY (order_id)

        REFERENCES orders(id)

        ON DELETE CASCADE

) ENGINE=InnoDB;


-- =========================================================
-- DEFAULT ADMIN
-- =========================================================
-- Username: admin
-- Password: password
--
-- Password is stored using PHP password_hash().
-- The hash below corresponds to: password
-- =========================================================

INSERT INTO admins
(
    username,
    password
)
VALUES
(
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCw3qQZ8VqYw4M7l5OeK'
)
ON DUPLICATE KEY UPDATE
username = username;


-- =========================================================
-- SAMPLE PRODUCTS
-- =========================================================

INSERT INTO products
(
    name,
    description,
    price,
    image,
    stock
)
VALUES

(
    'Premium Black T-Shirt',
    'Comfortable premium black t-shirt.',
    1999,
    'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800',
    25
),

(
    'Classic White Sneakers',
    'Modern and comfortable everyday sneakers.',
    4999,
    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800',
    15
),

(
    'Premium Watch',
    'Elegant watch for everyday style.',
    6999,
    'https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=800',
    10
)

ON DUPLICATE KEY UPDATE
name = VALUES(name);
