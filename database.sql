CREATE DATABASE IF NOT EXISTS goodone_db
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE goodone_db;

CREATE TABLE IF NOT EXISTS contact_messages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(160) NOT NULL,
 phone VARCHAR(20),
 subject VARCHAR(120),
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 description VARCHAR(255),
 price DECIMAL(10,2) NOT NULL,
 image VARCHAR(255),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 fullname VARCHAR(120) NOT NULL,
 email VARCHAR(160) NOT NULL UNIQUE,
 phone VARCHAR(20) NOT NULL,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_number VARCHAR(40) NOT NULL UNIQUE,
 user_id INT NULL,
 customer_name VARCHAR(120) NOT NULL,
 email VARCHAR(160) NOT NULL,
 phone VARCHAR(20) NOT NULL,
 city VARCHAR(100) NOT NULL,
 address TEXT NOT NULL,
 pin VARCHAR(6) NOT NULL,
 payment_method VARCHAR(20) NOT NULL,
 subtotal DECIMAL(10,2) NOT NULL,
 delivery DECIMAL(10,2) NOT NULL DEFAULT 0,
 total DECIMAL(10,2) NOT NULL,
 status VARCHAR(30) NOT NULL DEFAULT 'Placed',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS order_items (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 product_id INT NULL,
 product_name VARCHAR(120) NOT NULL,
 unit_price DECIMAL(10,2) NOT NULL,
 quantity INT NOT NULL,
 line_total DECIMAL(10,2) NOT NULL,
 FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS contact_messages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(160) NOT NULL,
 phone VARCHAR(20),
 subject VARCHAR(120),
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO products (id,name,description,price,image) VALUES
(1,'GoodOne Pro','Premium Wireless Headphones',7999,'images/1st-top-image.png'),
(2,'GoodOne Air','Rose Gold Wireless Headphones',6499,'images/2nd-roseGold-image.png'),
(3,'GoodOne Studio','Studio Series Headphones',8999,'images/3rd-ali-image.png')
ON DUPLICATE KEY UPDATE name=VALUES(name), description=VALUES(description), price=VALUES(price), image=VALUES(image);
