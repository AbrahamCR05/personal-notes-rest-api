-- ============================================================
-- Activity 14: Personal Notes REST API
-- Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS notes_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE notes_api;

-- Classifications table (lookup)
CREATE TABLE IF NOT EXISTS classifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Authors table
CREATE TABLE IF NOT EXISTS authors (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Notes table
CREATE TABLE IF NOT EXISTS notes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    author_id INT UNSIGNED NOT NULL,
    classification_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_notes_author FOREIGN KEY (author_id)
        REFERENCES authors(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_notes_classification FOREIGN KEY (classification_id)
        REFERENCES classifications(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- Seed default classifications
INSERT INTO classifications (name) VALUES
    ('personal'),
    ('work'),
    ('school'),
    ('health'),
    ('travel'),
    ('finance'),
    ('ideas');

-- Sample authors
INSERT INTO authors (name, email) VALUES
    ('Alice Ramírez', 'alice@example.com'),
    ('Bob Sánchez', 'bob@example.com');

-- Sample notes
INSERT INTO notes (title, body, author_id, classification_id) VALUES
    ('First Day Back', 'Today was the first day back at school after the break.', 1, 3),
    ('Project Deadline', 'Remember to submit the API project before Friday.', 2, 2),
    ('Grocery List', 'Milk, eggs, bread, and avocados.', 1, 1);
