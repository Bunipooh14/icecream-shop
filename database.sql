CREATE DATABASE IF NOT EXISTS icecream_db;
USE icecream_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Insert initial products
INSERT INTO products (name, price, image) VALUES
('Chocolate Delight', 50.00, 'chocolate_delight.jpg'),
('Strawberry Bliss', 45.00, 'strawberry_bliss.jpg'),
('Vanilla Dream', 40.00, 'vanilla_dream.jpg'),
('Mango Magic', 55.00, 'mango_magic.jpg'),
('Cookies & Cream', 60.00, 'cookies_cream.jpg'),
('Ube Special', 50.00, 'ube_special.jpg'),
('Matcha Green Tea', 65.00, 'matcha_green_tea.jpg'),
('Rocky Road', 70.00, 'rocky_road.jpg');

-- Insert default admin (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@icecream.com', 'admin123', 'admin');
