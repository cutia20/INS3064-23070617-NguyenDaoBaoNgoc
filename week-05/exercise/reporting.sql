-- Exercise 3: Reporting (Challenge)
-- Author: Nguyen Dao Bao Ngoc (23070617)
-- Course: INS3064 - Session 05

USE ins3064_week05;

-- 1. Total number of products
SELECT COUNT(*) AS total_products
FROM products;

-- 2. Total inventory value (price * stock)
SELECT
    SUM(price * stock) AS total_inventory_value,
    SUM(stock) AS total_units_in_stock
FROM products;

-- 3. Products that are almost out of stock (stock < 10)
SELECT id, name, category, stock, price
FROM products
WHERE stock < 10
ORDER BY stock ASC;

-- 4. Rank products by price (highest to lowest)
SELECT
    RANK() OVER (ORDER BY price DESC) AS price_rank,
    name,
    category,
    price,
    stock,
    ROUND(price * stock, 2) AS item_inventory_value
FROM products
ORDER BY price DESC;
