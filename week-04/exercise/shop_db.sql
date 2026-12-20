-- Exercise 2: Create Product Database
-- Author: Nguyen Dao Bao Ngoc (23070617)
-- Course: INS3064 - Session 04

CREATE DATABASE IF NOT EXISTS shop_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE shop_db;

-- Table: categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

-- Table: products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Sample data: categories
INSERT INTO categories (name, description) VALUES
('Laptops', 'Notebooks, ultrabooks, and gaming laptops'),
('Accessories', 'Mice, keyboards, headsets, and bags'),
('Tablets', 'Tablets and stylus accessories');

-- Sample data: products
INSERT INTO products (name, price, stock, category_id) VALUES
('ASUS Zenbook 14', 950.00, 12, 1),
('Logitech MX Master 3S', 99.00, 35, 2),
('Keychron K2 Mechanical Keyboard', 85.00, 20, 2),
('iPad Air M2', 599.00, 8, 3);
