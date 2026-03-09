-- =====================================
-- DATABASE: SMART FARMING SYSTEM
-- =====================================

CREATE DATABASE IF NOT EXISTS smart_farming;
USE smart_farming;

-- =====================================
-- USERS TABLE
-- =====================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','farmer') DEFAULT 'farmer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- CROP RULES TABLE
-- =====================================

CREATE TABLE crop_rules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    crop_name VARCHAR(100) NOT NULL,
    min_ph FLOAT,
    max_ph FLOAT,
    min_temp FLOAT,
    max_temp FLOAT,
    min_rainfall FLOAT,
    max_rainfall FLOAT,
    min_n FLOAT,
    max_n FLOAT,
    min_p FLOAT,
    max_p FLOAT,
    min_k FLOAT,
    max_k FLOAT
);

-- =====================================
-- PREDICTIONS TABLE
-- =====================================

CREATE TABLE predictions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    ph FLOAT,
    temp FLOAT,
    rainfall FLOAT,
    nitrogen FLOAT,
    phosphorus FLOAT,
    potassium FLOAT,
    result VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================================
-- FERTILIZERS TABLE
-- =====================================

CREATE TABLE fertilizers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    crop_name VARCHAR(100),
    fertilizer_name VARCHAR(100),
    usage_details TEXT
);

-- =====================================
-- DEFAULT ADMIN USER
-- Email: admin@gmail.com
-- Password: admin123
-- =====================================

INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@gmail.com',
'$2y$10$Q9wYkV5eYp1XhT2r0XWnUe8JvA9k1QZQmLkK7x3Zl1Yc8tF2n3XqG',
'admin');

-- =====================================
-- SAMPLE CROP RULES
-- =====================================

INSERT INTO crop_rules 
(crop_name, min_ph, max_ph, min_temp, max_temp, min_rainfall, max_rainfall, min_n, max_n, min_p, max_p, min_k, max_k)
VALUES
('Rice', 5.5, 7.0, 20, 35, 200, 400, 40, 80, 30, 60, 20, 50),
('Wheat', 6.0, 7.5, 10, 25, 50, 120, 30, 70, 20, 50, 20, 40),
('Maize', 5.5, 7.5, 18, 30, 60, 150, 40, 90, 25, 60, 25, 60),
('Cotton', 5.8, 8.0, 21, 35, 50, 200, 50, 100, 30, 70, 30, 70),
('Sugarcane', 6.0, 8.0, 20, 40, 150, 300, 60, 120, 40, 80, 40, 90);

-- =====================================
-- SAMPLE FERTILIZER DATA
-- =====================================

INSERT INTO fertilizers (crop_name, fertilizer_name, usage_details) VALUES
('Rice', 'Urea', 'Apply during early vegetative stage'),
('Wheat', 'DAP', 'Apply before sowing'),
('Maize', 'NPK 20-20-20', 'Apply twice during growth stage'),
('Cotton', 'Potash', 'Improves fiber strength'),
('Sugarcane', 'Ammonium Sulphate', 'Apply monthly for better yield');