CREATE DATABASE IF NOT EXISTS coffee_inventory_db;
USE coffee_inventory_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('superadmin','admin','regular') NOT NULL DEFAULT 'regular',
    status ENUM('active','archived') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_hash VARCHAR(64) NOT NULL UNIQUE,
    item_name VARCHAR(100) NOT NULL,
    description TEXT,
    category VARCHAR(80),
    quantity INT NOT NULL DEFAULT 0,
    unit VARCHAR(30) DEFAULT 'pcs',
    added_by INT,
    approval_status ENUM('pending','approved','declined') NOT NULL DEFAULT 'pending',
    item_status ENUM('active','archived') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Default accounts
-- Password for all accounts: password123
INSERT INTO users (full_name, username, email, password, role, status) VALUES
('System Super Admin', 'superadmin', 'superadmin@coffee.local', '$2y$10$tYpWnMd/7kNhNqhTVVF8P.Abb.zRhcSL52F5ZZNh3m35LbG7AMnTy', 'superadmin', 'active'),
('Coffee Admin', 'admin', 'admin@coffee.local', '$2y$10$tYpWnMd/7kNhNqhTVVF8P.Abb.zRhcSL52F5ZZNh3m35LbG7AMnTy', 'admin', 'active'),
('Regular User', 'user', 'user@coffee.local', '$2y$10$tYpWnMd/7kNhNqhTVVF8P.Abb.zRhcSL52F5ZZNh3m35LbG7AMnTy', 'regular', 'active');
