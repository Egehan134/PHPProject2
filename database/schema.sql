-- ===============================================
-- B2B Smart Warehouse and Inventory Management System
-- Database Schema
-- ===============================================

-- Create users table for login and authentication
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create suppliers table to store supplier/company information
CREATE TABLE IF NOT EXISTS suppliers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    company_name VARCHAR(150) NOT NULL,
    contact_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create products table to store warehouse inventory information
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(150) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    critical_level INT NOT NULL DEFAULT 10,
    supplier_id INT NOT NULL,
    price DECIMAL(10, 2),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE
);

-- Insert sample data for testing
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@warehouse.com', '$2y$10$92IXUNpkm7DlH7zxyQk.Ou4vWZAnEOtm4/KwWXgaYvMai6MynMm3e', 'admin'),
('Staff User', 'staff@warehouse.com', '$2y$10$92IXUNpkm7DlH7zxyQk.Ou4vWZAnEOtm4/KwWXgaYvMai6MynMm3e', 'staff');

INSERT INTO suppliers (company_name, contact_name, phone, email, address) VALUES
('Global Supplies Inc', 'John Smith', '555-0101', 'john@globalsupplies.com', '123 Business Ave'),
('Tech Parts Ltd', 'Sarah Johnson', '555-0102', 'sarah@techparts.com', '456 Industrial Blvd'),
('Quality Goods Co', 'Mike Brown', '555-0103', 'mike@qualitygoods.com', '789 Commerce St');

INSERT INTO products (product_name, stock_quantity, critical_level, supplier_id, price, description) VALUES
('Laptop Computer', 5, 10, 1, 799.99, 'High-performance laptop for business use'),
('Office Chair', 15, 20, 1, 249.99, 'Ergonomic office chair'),
('USB Cable', 2, 50, 2, 9.99, 'Standard USB-C cable'),
('Wireless Mouse', 8, 15, 2, 29.99, 'Bluetooth wireless mouse'),
('LED Monitor', 3, 5, 3, 199.99, 'Full HD LED display');
