-- استورد هذا الملف من phpMyAdmin (تبويب Import) أو انسخه في تبويب SQL
CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','enduser') NOT NULL DEFAULT 'enduser'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    coupon DECIMAL(10,2) NOT NULL DEFAULT 0,
    remaining DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- المنتجات الموجودة في التكليف
INSERT INTO products (name, price, coupon, remaining) VALUES
('عصير', 200, 100, 100),
('عنب',  500, 100, 400),
('تفاح', 200, 100, 100),
('جزر',  100, 100, 0);

-- ملاحظة: حساب المدير (admin / admin123) يُنشأ تلقائياً من config.php عند أول تشغيل
