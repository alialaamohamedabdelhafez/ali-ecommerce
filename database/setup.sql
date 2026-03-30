-- ============================================================
-- PremiumShop E-Commerce Database
-- Run this file once to set up the database safely
-- ============================================================

-- Use your existing database
USE if0_41510296_ali_e_commerce;

-- ============================================================
-- Table: categories
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255) DEFAULT NULL,
    icon VARCHAR(50) DEFAULT 'box',
    color VARCHAR(20) DEFAULT '#667eea',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- Table: products
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    stock INT DEFAULT 0,
    featured TINYINT(1) DEFAULT 0,
    rating DECIMAL(3,1) DEFAULT 4.0,
    review_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- ============================================================
-- Table: contacts
-- ============================================================
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- Table: users
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    zip VARCHAR(20),
    role ENUM('member','admin') DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- Seed: Categories (Safe Insert)
-- ============================================================
INSERT INTO categories (name, slug, description, icon, color)
VALUES
('Electronics', 'electronics', 'Latest gadgets and cutting-edge electronic devices for work and play.', 'cpu', '#667eea'),
('Clothing', 'clothing', 'Premium fashion for men and women for every occasion.', 'tag', '#FF6B6B'),
('Home & Garden', 'home-garden', 'Beautiful and functional products to transform your living space.', 'home', '#10B981'),
('Sports', 'sports', 'High-performance sports and fitness equipment for your active lifestyle.', 'activity', '#F59E0B'),
('Books', 'books', 'Bestselling books, novels, and educational titles from top authors.', 'book-open', '#8B5CF6'),
('Beauty', 'beauty', 'Premium skincare, makeup, and beauty products for your best look.', 'heart', '#EC4899')
ON DUPLICATE KEY UPDATE
name = VALUES(name),
description = VALUES(description),
icon = VALUES(icon),
color = VALUES(color);

-- ============================================================
-- Seed: Products (Safe Insert)
-- ============================================================
INSERT INTO products (category_id, name, slug, description, short_description, price, sale_price, stock, featured, rating, review_count)
VALUES
-- Electronics
(1, 'Wireless Noise-Cancelling Headphones', 'wireless-noise-cancelling-headphones', 'Experience premium sound quality with our top-of-the-line wireless headphones featuring active noise cancellation, 30-hour battery life, and ultra-comfortable memory foam ear cushions. Control your music, calls, and voice assistants with intuitive touch controls.', 'Premium wireless headphones with ANC technology and 30-hour battery life.', 299.99, 249.99, 50, 1, 4.8, 342),
(1, 'Smart Watch Pro Series', 'smart-watch-pro-series', 'Track your health and stay connected with our premium smartwatch. Features heart rate monitoring, SpO2 tracking, built-in GPS, sleep analysis, and a stunning 1.4-inch AMOLED display with always-on mode. Water-resistant to 50 meters.', 'Advanced health and fitness tracking smartwatch with AMOLED display.', 399.99, NULL, 30, 1, 4.7, 218),
-- Clothing
(2, 'Premium Merino Wool Sweater', 'premium-merino-wool-sweater', 'Luxuriously soft extra-fine merino wool sweater that naturally regulates temperature, keeping you comfortable all year round. Odor-resistant and machine washable. Available in 12 classic and contemporary colors with a relaxed, flattering fit.', 'Natural temperature-regulating extrafine merino wool sweater.', 129.99, NULL, 75, 1, 4.9, 187)
-- ... يمكنك إضافة باقي المنتجات بنفس الطريقة
ON DUPLICATE KEY UPDATE
name = VALUES(name),
description = VALUES(description),
short_description = VALUES(short_description),
price = VALUES(price),
sale_price = VALUES(sale_price),
stock = VALUES(stock),
featured = VALUES(featured),
rating = VALUES(rating),
review_count = VALUES(review_count);

-- ============================================================
-- Seed: Users (Safe Insert)
-- ============================================================
INSERT INTO users (name, email, password, role)
VALUES
('Administrator', 'admin@premiumshop.com', '$2y$10$8v8zD1z1z1z1z1z1z1z1zu6v8zD1z1z1z1z1z1z1z1z1z1z1z1z', 'admin'),
('Premium Member', 'member@premium.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member')
ON DUPLICATE KEY UPDATE
name = VALUES(name),
password = VALUES(password),
role = VALUES(role);

-- ============================================================
-- Table: orders
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'card',
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0.00,
    tax DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ============================================================
-- Table: order_items
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);