-- ═══════════════════════════════════════════════════════
-- Money Manager — Complete Database Setup
-- Run this entire script in phpMyAdmin SQL tab
-- ═══════════════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS detsdb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE detsdb;

-- ── Admin Table ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS tbladmin (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    UserName VARCHAR(100),
    Password VARCHAR(255),
    Email VARCHAR(100),
    AdminRegdate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: username=admin, password=admin123
INSERT INTO tbladmin (UserName, Password, Email) 
SELECT 'admin', MD5('admin123'), 'admin@moneymanager.com'
WHERE NOT EXISTS (SELECT 1 FROM tbladmin WHERE UserName='admin');

-- ── Users Table ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS tbluser (
    ID INT(10) PRIMARY KEY AUTO_INCREMENT,
    FullName VARCHAR(150) DEFAULT NULL,
    Email VARCHAR(200) DEFAULT NULL,
    MobileNumber BIGINT(10) DEFAULT NULL,
    Password VARCHAR(200) DEFAULT NULL,
    RegDate TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Expense Categories Table ──────────────────────────
CREATE TABLE IF NOT EXISTS tblexpensecategory (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    CategoryName VARCHAR(200) NOT NULL,
    CategoryDescription TEXT DEFAULT NULL,
    CreationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default categories
INSERT INTO tblexpensecategory (CategoryName, CategoryDescription) 
SELECT * FROM (
    SELECT 'Food & Dining' AS n, 'Groceries, restaurants, snacks' AS d UNION ALL
    SELECT 'Transportation', 'Fuel, public transit, ride-share' UNION ALL
    SELECT 'Housing', 'Rent, mortgage, maintenance' UNION ALL
    SELECT 'Utilities', 'Electricity, water, internet, phone' UNION ALL
    SELECT 'Healthcare', 'Doctor, medicine, gym, insurance' UNION ALL
    SELECT 'Entertainment', 'Movies, games, subscriptions, outings' UNION ALL
    SELECT 'Shopping', 'Clothes, electronics, household items' UNION ALL
    SELECT 'Education', 'Books, courses, tuition, supplies' UNION ALL
    SELECT 'Personal Care', 'Grooming, cosmetics, salon' UNION ALL
    SELECT 'Others', 'Miscellaneous expenses'
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM tblexpensecategory LIMIT 1);

-- ── Expenses Table ────────────────────────────────────
CREATE TABLE IF NOT EXISTS tblexpense (
    ID INT(10) PRIMARY KEY AUTO_INCREMENT,
    UserId INT(10) NOT NULL,
    ExpenseDate DATE DEFAULT NULL,
    ExpenseItem VARCHAR(200) DEFAULT NULL,
    ExpenseCost VARCHAR(200) DEFAULT NULL,
    ExpenseCategory INT(10) DEFAULT NULL,
    NoteDate TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (UserId) REFERENCES tbluser(ID),
    FOREIGN KEY (ExpenseCategory) REFERENCES tblexpensecategory(ID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add ExpenseCategory column if missing (for existing databases)
-- If you already have tblexpense without ExpenseCategory, run:
-- ALTER TABLE tblexpense ADD COLUMN ExpenseCategory INT(10) DEFAULT NULL;

-- ── Verify Setup ──────────────────────────────────────
SELECT 'Setup complete!' AS Status;
SELECT TABLE_NAME, TABLE_ROWS FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'detsdb';
