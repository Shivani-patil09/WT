-- WT Projects SQL Setup
-- Run this in MySQL to create all required databases and tables

-- P05, P21: student_db
CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL
);
INSERT INTO students (name, email) VALUES ('Alice', 'alice@example.com'), ('Bob', 'bob@example.com');

-- P10: students table with course column (same DB)
ALTER TABLE students ADD COLUMN IF NOT EXISTS course VARCHAR(100);

-- P12: attendance_db
CREATE DATABASE IF NOT EXISTS attendance_db;
USE attendance_db;
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  roll VARCHAR(20),
  email VARCHAR(100),
  password VARCHAR(255)
);
CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  date DATE,
  status ENUM('Present','Absent'),
  UNIQUE KEY uniq_att (student_id, date)
);

-- P13: auth_db
CREATE DATABASE IF NOT EXISTS auth_db;
USE auth_db;
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE,
  email VARCHAR(100),
  password VARCHAR(255)
);

-- P14: bookstore_db (Spring Boot auto-creates tables via JPA)
CREATE DATABASE IF NOT EXISTS bookstore_db;

-- P15: complaints_db
CREATE DATABASE IF NOT EXISTS complaints_db;
USE complaints_db;
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  role ENUM('student','admin') DEFAULT 'student'
);
-- Insert default admin
INSERT IGNORE INTO users (username, password, role) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- password is 'password' hashed
CREATE TABLE IF NOT EXISTS complaints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  subject VARCHAR(200),
  description TEXT,
  status ENUM('Pending','Resolved') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- P17: waste_db
CREATE DATABASE IF NOT EXISTS waste_db;
USE waste_db;
CREATE TABLE IF NOT EXISTS waste_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  location VARCHAR(200),
  waste_type ENUM('Plastic','Paper','Metal','Other'),
  description TEXT,
  status ENUM('Pending','Assigned','Collected') DEFAULT 'Pending',
  reported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- P18: complaint_mgmt
CREATE DATABASE IF NOT EXISTS complaint_mgmt;
USE complaint_mgmt;
CREATE TABLE IF NOT EXISTS complaints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  organization ENUM('PMC','PMT','VIT','Other'),
  subject VARCHAR(200),
  description TEXT,
  status ENUM('Pending','In Progress','Resolved') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- P26: orders_db (Spring Boot auto-creates via JPA)
CREATE DATABASE IF NOT EXISTS orders_db;

-- P27: library_db
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;
CREATE TABLE IF NOT EXISTS books (
  book_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200),
  author VARCHAR(100),
  year INT
);
INSERT INTO books (title, author, year) VALUES
  ('Introduction to Algorithms', 'Cormen', 2009),
  ('Clean Code', 'Robert Martin', 2008);

-- P32: security_db (Spring Boot auto-creates via JPA)
CREATE DATABASE IF NOT EXISTS security_db;

-- P33: same as security_db
-- Spring Boot creates the table with additional columns (failedAttempts, locked, lockTime)
