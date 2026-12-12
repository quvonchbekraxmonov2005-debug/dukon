-- TexnoDunyo ma'lumotlar bazasi
-- phpMyAdmin > Import orqali shu faylni yuklang.
CREATE DATABASE IF NOT EXISTS texnodunyo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE texnodunyo;

DROP TABLE IF EXISTS order_items, orders, products, categories, remember_tokens, users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(80) NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE remember_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    selector CHAR(24) NOT NULL UNIQUE,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE,
    icon VARCHAR(40) NOT NULL,
    placeholder VARCHAR(40) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    specs VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price INT UNSIGNED NOT NULL,
    old_price INT UNSIGNED NULL,
    warranty_months TINYINT UNSIGNED NOT NULL DEFAULT 12,
    stock INT UNSIGNED NOT NULL DEFAULT 10,
    popularity INT UNSIGNED NOT NULL DEFAULT 0,
    image VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(80) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    note VARCHAR(300) NOT NULL DEFAULT '',
    delivery TINYINT(1) NOT NULL DEFAULT 0,
    total BIGINT UNSIGNED NOT NULL,
    status ENUM('yangi','jarayonda','yetkazildi','bekor') NOT NULL DEFAULT 'yangi',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NULL,
    product_name VARCHAR(120) NOT NULL,
    price INT UNSIGNED NOT NULL,
    qty INT UNSIGNED NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Boshlang'ich ma'lumotlar
INSERT INTO categories (id, name, slug, icon, placeholder) VALUES
(1, 'Smartfon', 'smartfon', 'bi-phone', 'img/phone.svg'),
(2, 'Aqlli soat', 'soat', 'bi-smartwatch', 'img/watch.svg'),
(3, 'Aksessuar', 'aksessuar', 'bi-headphones', 'img/headphones.svg');

INSERT INTO products (category_id, name, specs, description, price, old_price, warranty_months, stock, popularity, image) VALUES
(1, 'iPhone 15 Pro Max 256GB', '256 GB, Titan korpus', 'Titan korpus, A17 Pro chipi va professional kamera tizimi.', 14200000, 15000000, 12, 8, 100, 'iphone 15 pro max.avif'),
(1, 'Samsung Galaxy S24 Ultra', '256 GB, S-Pen, Galaxy AI', 'S-Pen qalami va Galaxy AI imkoniyatlariga ega flagman smartfon.', 13800000, NULL, 12, 6, 90, 'S 24 ultr.avif'),
(2, 'Apple Watch Series 9 GPS', '45mm GPS, Suvga chidamli', 'Salomatlik va sport ko''rsatkichlarini kuzatuvchi aqlli soat.', 4000000, NULL, 6, 12, 70, 'apple watch series 9 gps.avif'),
(3, 'AirPods Pro (2-avlod)', 'USB-C, Shovqinni kamaytirish', 'Faol shovqin kamaytirish funksiyasiga ega simsiz quloqchin.', 2000000, NULL, 6, 20, 80, 'air pods pro.avif');
