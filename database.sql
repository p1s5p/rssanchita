-- Extended Database Schema for R. S. Sanchita CMS
CREATE DATABASE IF NOT EXISTS rs_sanchita_db;
USE rs_sanchita_db;

-- Table for Admin Users
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Insights (Articles/Research)
CREATE TABLE IF NOT EXISTS insights (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subtitle TEXT,
    slug VARCHAR(255) NOT NULL UNIQUE,
    category ENUM('Analysis', 'Research Note', 'Essay') DEFAULT 'Analysis',
    summary TEXT,
    content LONGTEXT,
    featured_image VARCHAR(255),
    topics VARCHAR(255),
    reading_time INT DEFAULT 5,
    is_featured BOOLEAN DEFAULT FALSE,
    seo_title VARCHAR(255),
    seo_description TEXT,
    published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('draft', 'published') DEFAULT 'draft'
);

-- Table for Work (Case Studies)
CREATE TABLE IF NOT EXISTS work (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255),
    slug VARCHAR(255) NOT NULL UNIQUE,
    category VARCHAR(100),
    client_name VARCHAR(100),
    description TEXT,
    short_description TEXT,
    full_content LONGTEXT,
    problem TEXT,
    strategy TEXT,
    outcome TEXT,
    featured_image VARCHAR(255),
    external_link VARCHAR(255),
    cta_text VARCHAR(50) DEFAULT 'View Case Study',
    cta_url VARCHAR(255),
    metrics JSON, 
    is_featured BOOLEAN DEFAULT FALSE,
    display_order INT DEFAULT 0,
    seo_title VARCHAR(255),
    seo_description TEXT,
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Contact Submissions
CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Website Settings
CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value TEXT
);

-- Default Admin (Password: admin123 - user should change it)
INSERT IGNORE INTO admin_users (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@rasanchita.com');
