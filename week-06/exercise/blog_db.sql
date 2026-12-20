-- Exercise 1: Blog Database Design
-- Author: Nguyen Dao Bao Ngoc (23070617)
-- Course: INS3064 - Session 06

CREATE DATABASE IF NOT EXISTS ins3064_blog_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ins3064_blog_db;

-- 1. Table: users (authors)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('author', 'admin') NOT NULL DEFAULT 'author',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table: categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT
);

-- 3. Table: posts (1:N with users, 1:N with categories)
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- 4. Table: comments (1:N with posts)
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NULL,
    author_name VARCHAR(100) NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 5. Table: tags
CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

-- 6. Junction table: post_tags (resolves N:N between posts and tags)
CREATE TABLE IF NOT EXISTS post_tags (
    post_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO users (username, email, password_hash, role) VALUES
('ngoc_ndb', 'ngoc.ndb@vnu.edu.vn', 'hashed_pw_1', 'admin'),
('quan_tm',  'quan.tm@vnu.edu.vn',  'hashed_pw_2', 'author');

INSERT INTO categories (name, slug, description) VALUES
('Web Development', 'web-development', 'Articles about PHP, HTML, CSS, and MySQL'),
('Database Design', 'database-design', 'Normalization, ERD, and SQL tips');

INSERT INTO posts (user_id, category_id, title, slug, content, status, published_at) VALUES
(1, 1, 'Getting Started with PHP 8', 'getting-started-php-8', 'PHP 8 introduces match expressions and named arguments...', 'published', NOW()),
(2, 2, 'Understanding N:N Relationships', 'understanding-nn-relationships', 'Use a junction table with a composite primary key...', 'published', NOW());

INSERT INTO tags (name) VALUES ('PHP'), ('MySQL'), ('ERD'), ('Beginner');

INSERT INTO post_tags (post_id, tag_id) VALUES
(1, 1), (1, 4),
(2, 2), (2, 3);

INSERT INTO comments (post_id, user_id, author_name, body) VALUES
(1, 2, 'Tran Minh Quan', 'Very clear explanation!'),
(2, 1, 'Nguyen Dao Bao Ngoc', 'Junction tables make normalization so much easier.');
