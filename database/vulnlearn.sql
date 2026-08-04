-- =========================================================
-- VulnLearn - Intentionally Vulnerable Lab Application
-- Database Schema + Sample Data
-- FOR LOCAL EDUCATIONAL USE ONLY
-- =========================================================

CREATE DATABASE IF NOT EXISTS vulnlearn;
USE vulnlearn;

-- ---------------------------------------------------------
-- Table: users
-- NOTE: Passwords are stored in PLAINTEXT on purpose.
-- This is a deliberate vulnerability (Insecure Storage) that
-- also makes the SQL Injection lab easier to demonstrate.
-- ---------------------------------------------------------
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- plaintext (INSECURE - by design)
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password, role) VALUES
('admin', 'admin123', 'admin'),
('alice', 'password', 'user'),
('bob',   'password', 'user');

-- ---------------------------------------------------------
-- Table: comments
-- Used for the Stored XSS lab. Content is stored and later
-- rendered WITHOUT sanitization/escaping (see pages/comments.php)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS comments;
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO comments (username, comment) VALUES
('alice', 'Welcome to VulnLearn! Excited to practice here.'),
('bob', 'This lab is great for learning about web security.');
