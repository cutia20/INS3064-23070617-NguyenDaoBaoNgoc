-- Exercise 2: Advanced Queries
-- Author: Nguyen Dao Bao Ngoc (23070617)
-- Course: INS3064 - Session 05

USE ins3064_week05;

-- 1. Get the 5 most expensive products
SELECT id, name, price, category
FROM products
ORDER BY price DESC
LIMIT 5;

-- 2. Search products by name (case-insensitive substring match)
SELECT id, name, price, stock
FROM products
WHERE name LIKE '%Mac%' OR name LIKE '%ASUS%';

-- 3. Count products by category
SELECT category, COUNT(*) AS product_count
FROM products
GROUP BY category
ORDER BY product_count DESC;

-- 4. Pagination with 10 products per page
-- Page 1: LIMIT 10 OFFSET 0
SELECT * FROM products
ORDER BY id ASC
LIMIT 10 OFFSET 0;

-- Page 2: LIMIT 10 OFFSET 10 (example formula: OFFSET = (page - 1) * page_size)
SELECT * FROM products
ORDER BY id ASC
LIMIT 10 OFFSET 10;
