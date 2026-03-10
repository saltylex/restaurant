-- Restaurant Management System Database
-- Run this script in phpMyAdmin or MySQL to create the database and tables

-- Create database
CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

-- Create customers table
CREATE TABLE IF NOT EXISTS customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(20) NOT NULL
);

-- Create menu_items table
CREATE TABLE IF NOT EXISTS menu_items (
    menu_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL
);

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    menu_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    order_date DATE NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu_items(menu_id) ON DELETE CASCADE
);

-- Insert sample data for customers
INSERT INTO customers (customer_name, contact_number) VALUES 
('John Smith', '123-456-7890'),
('Maria Garcia', '234-567-8901'),
('David Johnson', '345-678-9012'),
('Sarah Williams', '456-789-0123'),
('Michael Brown', '567-890-1234');

-- Insert sample data for menu_items
INSERT INTO menu_items (item_name, price) VALUES 
('Grilled Chicken', 12.99),
('Caesar Salad', 8.99),
('Beef Steak', 24.99),
('Seafood Pasta', 18.99),
('Vegetable Soup', 6.99),
('Chocolate Cake', 7.99),
('Margherita Pizza', 14.99),
('Fish and Chips', 15.99);

-- Insert sample data for orders
INSERT INTO orders (customer_id, menu_id, quantity, order_date) VALUES 
(1, 1, 2, '2024-01-15'),
(2, 3, 1, '2024-01-16'),
(3, 2, 3, '2024-01-17'),
(4, 5, 1, '2024-01-18'),
(5, 7, 2, '2024-01-19');
