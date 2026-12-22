-- CREATE DATABASE + CREATE TABLE : 

-- create DATABASE money_tracker :
DROP DATABASE IF EXISTS SmartWallet_db;
CREATE DATABASE IF NOT EXISTS SmartWallet_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE SmartWallet_db;


-- create table user :
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- create table categories : 
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255),
    user_id INT NOT NULL,FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- create table transactions :
CREATE TABLE IF NOT EXISTS transactions(
    id INT AUTO_INCREMENT PRIMARY KEY UNIQUE,
    amount DECIMAL(10, 2) NOT NULL CHECK (amount > 0),
    description VARCHAR(255) NOT NULL,
    type ENUM('income', 'expense') NOT NULL DEFAULT 'income',
    transaction_date DATETIME NOT NULL,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);