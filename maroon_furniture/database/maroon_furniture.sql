-- ======================================================
-- DATABASE: maroon_furniture_db
-- UNTUK: UTP Teknologi Website - Maroon Furniture
-- NPM: 065124134
-- TEMA: Toko Furniture & Alat Kantor
-- ======================================================

CREATE DATABASE IF NOT EXISTS maroon_furniture_db;
USE maroon_furniture_db;

-- Tabel products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM('furniture', 'office_tool') DEFAULT 'furniture',
    price DECIMAL(12,2) NOT NULL,
    stock INT DEFAULT 0,
    description TEXT,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel cart
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, product_id)
);

-- Tabel orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    total_amount DECIMAL(12,2) NOT NULL,
    status ENUM('pending', 'paid', 'shipped', 'completed', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    payment_method VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel order_items
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Sample products
INSERT INTO products (name, category, price, stock, description, image_url) VALUES
('Meja Kerja Eksekutif', 'furniture', 1850000, 10, 'Meja kantor premium dengan finishing kayu jati', 'https://via.placeholder.com/400x250?text=Meja+Eksekutif'),
('Kursi Ergonomis', 'furniture', 1250000, 25, 'Kursi kantor dengan lumbar support', 'https://via.placeholder.com/400x250?text=Kursi+Ergonomis'),
('Lemari Arsip 4 Laci', 'office_tool', 2750000, 5, 'Lemari besi tahan api', 'https://via.placeholder.com/400x250?text=Lemari+Arsip'),
('Rak Buku Minimalis', 'furniture', 850000, 15, 'Rak buku kayu jati 3 susun', 'https://via.placeholder.com/400x250?text=Rak+Buku'),
('Meja Rapat 6 Kursi', 'furniture', 4250000, 3, 'Meja rapat besar kapasitas 6-8 orang', 'https://via.placeholder.com/400x250?text=Meja+Rapat');

-- Admin (password: admin123) - MD5: 21232f297a57a5a743894a0e4a801fc3
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@maroon.com', '21232f297a57a5a743894a0e4a801fc3', 'Administrator', 'admin');

-- Sample User (password: user123) - MD5: 25d55ad283aa400af464c76d713c07ad
INSERT INTO users (username, email, password, full_name, role) VALUES
('user', 'user@maroon.com', '25d55ad283aa400af464c76d713c07ad', 'Pelanggan Sample', 'user');