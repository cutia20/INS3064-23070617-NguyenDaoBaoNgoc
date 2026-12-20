-- Exercise 1: Basic CRUD
-- Author: Nguyen Dao Bao Ngoc (23070617)
-- Course: INS3064 - Session 05

CREATE DATABASE IF NOT EXISTS ins3064_week05
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ins3064_week05;

-- 1. Create table products (id, name, price, stock, category)
DROP TABLE IF EXISTS products;
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    category VARCHAR(100) NOT NULL
);

-- 2. Insert 10 products
INSERT INTO products (name, price, stock, category) VALUES
('ASUS Zenbook 14',            950.00, 12, 'Laptop'),
('MacBook Air M3',            1199.00,  7, 'Laptop'),
('Logitech MX Master 3S',       99.00, 25, 'Accessory'),
('Keychron K2 Keyboard',        85.00, 18, 'Accessory'),
('Dell 27" 4K Monitor',        349.00,  5, 'Monitor'),
('iPad Air M2',                599.00,  9, 'Tablet'),
('Apple Pencil Pro',           129.00, 15, 'Accessory'),
('Sony WH-1000XM5',            329.00,  0, 'Audio'),
('Samsung T7 SSD 1TB',         109.00, 20, 'Storage'),
('USB-C Hub 7-in-1',            45.00,  0, 'Accessory');

-- 3. Select products with price > 100
SELECT * FROM products
WHERE price > 100
ORDER BY price DESC;

-- 4. Update product price (e.g., discount Dell Monitor)
UPDATE products
SET price = 319.00
WHERE name = 'Dell 27" 4K Monitor';

-- Verify update
SELECT id, name, price FROM products
WHERE name = 'Dell 27" 4K Monitor';

-- 5. Delete out-of-stock products (stock = 0)
DELETE FROM products
WHERE stock = 0;

-- Verify remaining products (should be 8 rows)
SELECT * FROM products;
