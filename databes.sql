-- Database sederhana untuk Sistem Manajemen Laundry
-- Jalankan file ini lewat phpMyAdmin atau MySQL.

CREATE DATABASE IF NOT EXISTS laundry_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE laundry_db;

CREATE TABLE IF NOT EXISTS transactions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    service VARCHAR(50) NOT NULL,
    weight DECIMAL(5, 2) NOT NULL,
    note VARCHAR(255) DEFAULT NULL,
    price_per_kg INT UNSIGNED NOT NULL,
    discount INT UNSIGNED NOT NULL DEFAULT 0,
    total INT UNSIGNED NOT NULL,
    status VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB;
