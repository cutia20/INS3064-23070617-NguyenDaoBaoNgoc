-- Exercise 1: JOIN Queries
-- Author: Nguyen Dao Bao Ngoc (23070617)
-- Course: INS3064 - Session 07

CREATE DATABASE IF NOT EXISTS ins3064_week07
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ins3064_week07;

-- Setup tables
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS customers;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'completed',
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Seed sample data
INSERT INTO categories (name) VALUES
('Laptops'),
('Accessories'),
('Tablets'),
('Smart Watches'); -- No products in this category

INSERT INTO products (name, price, category_id) VALUES
('ASUS Zenbook 14', 950.00, 1),
('MacBook Air M3', 1199.00, 1),
('Logitech MX Master 3S', 99.00, 2),
('Keychron K2 Keyboard', 85.00, 2),
('iPad Air M2', 599.00, 3),
('USB-C Hub 7-in-1', 45.00, 2); -- Never sold

INSERT INTO customers (full_name, email, phone) VALUES
('Nguyen Dao Bao Ngoc', 'ngoc.ndb@vnu.edu.vn', '0912345678'),
('Tran Minh Quan', 'quan.tm@vnu.edu.vn', '0987654321'),
('Le Thi Thu Ha', 'ha.ltt@vnu.edu.vn', '0901122334'),
('Pham Gia Huy', 'huy.pg@vnu.edu.vn', '0933445566'),
('Do Khanh Linh', 'linh.dk@vnu.edu.vn', '0977889900'),
('Vu Duc Anh', 'anh.vd@vnu.edu.vn', '0966554433');

INSERT INTO orders (customer_id, order_date, status) VALUES
(1, '2026-12-01', 'completed'),
(2, '2026-12-03', 'completed'),
(3, '2026-12-05', 'completed'),
(4, '2026-12-07', 'completed'),
(5, '2026-12-09', 'completed'),
(6, '2026-12-10', 'pending');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1, 2, 1, 1199.00),
(1, 3, 2, 99.00),
(2, 1, 1, 950.00),
(3, 5, 1, 599.00),
(4, 3, 3, 99.00),
(5, 4, 2, 85.00),
(6, 5, 1, 599.00);

-- 1. Get the list of orders with customer information (INNER JOIN)
SELECT
    o.id AS order_id,
    o.order_date,
    o.status,
    c.full_name AS customer_name,
    c.email,
    c.phone
FROM orders o
INNER JOIN customers c ON o.customer_id = c.id
ORDER BY o.order_date DESC;

-- 2. Get products with category name (LEFT JOIN)
SELECT
    p.id AS product_id,
    p.name AS product_name,
    p.price,
    c.name AS category_name
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
ORDER BY c.name, p.name;

-- 3. Get categories that have no products (LEFT JOIN + IS NULL)
SELECT
    c.id AS category_id,
    c.name AS empty_category
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
WHERE p.id IS NULL;
