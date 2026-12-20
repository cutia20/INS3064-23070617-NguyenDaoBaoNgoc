-- Exercise 2: Reporting & Statistics
-- Author: Nguyen Dao Bao Ngoc (23070617)
-- Course: INS3064 - Session 07

USE ins3064_week07;

-- 1. Revenue by category
SELECT
    c.name AS category_name,
    SUM(oi.quantity * oi.unit_price) AS total_revenue,
    SUM(oi.quantity) AS total_units_sold
FROM categories c
INNER JOIN products p ON c.id = p.category_id
INNER JOIN order_items oi ON p.id = oi.product_id
INNER JOIN orders o ON oi.order_id = o.id
WHERE o.status = 'completed'
GROUP BY c.id, c.name
ORDER BY total_revenue DESC;

-- 2. Top 5 customers by total spending
SELECT
    c.id AS customer_id,
    c.full_name,
    c.email,
    COUNT(DISTINCT o.id) AS total_orders,
    SUM(oi.quantity * oi.unit_price) AS total_spending
FROM customers c
INNER JOIN orders o ON c.id = o.customer_id
INNER JOIN order_items oi ON o.id = oi.order_id
WHERE o.status = 'completed'
GROUP BY c.id, c.full_name, c.email
ORDER BY total_spending DESC
LIMIT 5;

-- 3. Products that have never been sold
SELECT
    p.id AS product_id,
    p.name AS product_name,
    p.price,
    c.name AS category_name
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
LEFT JOIN categories c ON p.category_id = c.id
WHERE oi.product_id IS NULL;
