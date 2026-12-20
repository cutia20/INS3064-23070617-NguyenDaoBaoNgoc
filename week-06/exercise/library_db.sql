-- Exercise 2: Library Database Design
-- Author: Nguyen Dao Bao Ngoc (23070617)
-- Course: INS3064 - Session 06

CREATE DATABASE IF NOT EXISTS ins3064_library_design
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ins3064_library_design;

-- 1. Table: books
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    published_year YEAR,
    total_copies INT NOT NULL DEFAULT 1 CHECK (total_copies >= 0),
    available_copies INT NOT NULL DEFAULT 1 CHECK (available_copies >= 0)
);

-- 2. Table: authors
CREATE TABLE IF NOT EXISTS authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    nationality VARCHAR(80),
    bio TEXT
);

-- 3. Junction table: book_authors (resolves N:N between books and authors)
CREATE TABLE IF NOT EXISTS book_authors (
    book_id INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY (book_id, author_id),
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES authors(id) ON DELETE CASCADE
);

-- 4. Table: members
CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    joined_date DATE NOT NULL DEFAULT (CURRENT_DATE)
);

-- 5. Table: borrowings (borrowing records)
CREATE TABLE IF NOT EXISTS borrowings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO books (isbn, title, published_year, total_copies, available_copies) VALUES
('978-0-201-63361-0', 'Design Patterns', 1994, 4, 3),
('978-0-13-110362-7', 'The C Programming Language', 1988, 5, 5);

INSERT INTO authors (full_name, nationality) VALUES
('Erich Gamma', 'Switzerland'),
('Richard Helm', 'Australia'),
('Brian Kernighan', 'Canada'),
('Dennis Ritchie', 'USA');

INSERT INTO book_authors (book_id, author_id) VALUES
(1, 1), (1, 2), -- Design Patterns has multiple authors
(2, 3), (2, 4); -- The C Programming Language has two authors

INSERT INTO members (member_code, full_name, email, phone) VALUES
('MB001', 'Nguyen Dao Bao Ngoc', 'ngoc.ndb@vnu.edu.vn', '0912345678'),
('MB002', 'Le Thi Thu Ha',       'ha.ltt@vnu.edu.vn',   '0901122334');

INSERT INTO borrowings (member_id, book_id, borrow_date, due_date, return_date, status) VALUES
(1, 1, '2026-12-10', '2026-12-24', NULL, 'borrowed'),
(2, 2, '2026-12-01', '2026-12-15', '2026-12-13', 'returned');
