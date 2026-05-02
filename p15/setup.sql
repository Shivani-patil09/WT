-- Complaints DB setup for p15
CREATE DATABASE IF NOT EXISTS complaints_db;
USE complaints_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','admin') DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS complaints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  subject VARCHAR(200) NOT NULL,
  description TEXT,
  status ENUM('Pending','Resolved') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample data
-- Admin: username=admin, password=admin123
INSERT INTO users (username, password, role) VALUES
('admin', 'admin123', 'admin');

-- Sample student: username=student1, password=student123
INSERT INTO users (username, password, role) VALUES
('student1', 'student123', 'student');

-- Sample complaint
INSERT INTO complaints (user_id, subject, description, status) VALUES
(2, 'Hostel WiFi Issue', 'WiFi not working in Room 304', 'Pending');
