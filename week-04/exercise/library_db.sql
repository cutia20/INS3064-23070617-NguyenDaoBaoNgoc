-- Exercise 3: Design Database - Library Management (Challenge)
-- Author: Nguyen Dao Bao Ngoc (23070617)
-- Course: INS3064 - Session 04

CREATE DATABASE IF NOT EXISTS library_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE library_db;

-- Table 1: books
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    category VARCHAR(100),
    published_year YEAR,
    total_copies INT NOT NULL DEFAULT 1 CHECK (total_copies >= 0),
    available_copies INT NOT NULL DEFAULT 1 CHECK (available_copies >= 0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 2: readers
CREATE TABLE IF NOT EXISTS readers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reader_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    address VARCHAR(255),
    joined_date DATE NOT NULL DEFAULT (CURRENT_DATE)
);

-- Table 3: borrowing_records (Resolves M:N relationship between books and readers)
CREATE TABLE IF NOT EXISTS borrowing_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reader_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    fine_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (reader_id) REFERENCES readers(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Sample data: books
INSERT INTO books (isbn, title, author, category, published_year, total_copies, available_copies) VALUES
('978-0-13-110362-7', 'The C Programming Language', 'Brian Kernighan', 'Computer Science', 1988, 5, 4),
('978-0-201-63361-0', 'Design Patterns', 'Erich Gamma et al.', 'Software Engineering', 1994, 3, 2),
('978-1-491-94600-8', 'Fluent Python', 'Luciano Ramalho', 'Programming', 2015, 4, 4);

-- Sample data: readers
INSERT INTO readers (reader_code, full_name, email, phone, address) VALUES
('RD001', 'Nguyen Dao Bao Ngoc', 'ngoc.ndb@vnu.edu.vn', '0912345678', 'Ha Noi'),
('RD002', 'Tran Minh Quan',      'quan.tm@vnu.edu.vn',  '0987654321', 'Ha Noi');

-- Sample data: borrowing_records
INSERT INTO borrowing_records (reader_id, book_id, borrow_date, due_date, return_date, status) VALUES
(1, 1, '2026-12-01', '2026-12-15', '2026-12-14', 'returned'),
(2, 2, '2026-12-10', '2026-12-24', NULL,         'borrowed');
