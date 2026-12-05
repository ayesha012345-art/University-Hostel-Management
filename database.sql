CREATE DATABASE IF NOT EXISTS unihostel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE unihostel;

CREATE TABLE IF NOT EXISTS applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  roll_no VARCHAR(30) NOT NULL,
  email VARCHAR(120) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  age TINYINT UNSIGNED NOT NULL,
  dept VARCHAR(60) NOT NULL,
  semester TINYINT UNSIGNED NOT NULL,
  room_type ENUM('Single','Double','Triple') NOT NULL,
  checkin DATE NOT NULL,
  guardian VARCHAR(100) NOT NULL,
  guardian_phone VARCHAR(20) NOT NULL,
  address TEXT NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  age TINYINT UNSIGNED NOT NULL,
  phone VARCHAR(20) NOT NULL,
  education VARCHAR(80) NOT NULL,
  profession VARCHAR(80) NOT NULL,
  heard_from VARCHAR(60) NOT NULL,
  visit_again ENUM('yes','maybe','no') NOT NULL DEFAULT 'yes',
  comment TEXT NOT NULL,
  newsletter TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);