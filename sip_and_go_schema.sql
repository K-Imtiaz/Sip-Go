-- 1. Setup the Database
CREATE DATABASE IF NOT EXISTS sip_and_go;
USE sip_and_go;

-- 2. Setup the Users Table (for Authentication)
-- Supports registration and login found in login.php
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Setup the Orders Table (for CRUD Features)
-- Supports CRUD shown in dashboard.php and confirmation.php
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_name TEXT NOT NULL,
    payment_method VARCHAR(50) NOT NULL, -- Fixed: Included essential column for checkout
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
