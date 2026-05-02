-- Attendance DB setup for p12
CREATE DATABASE IF NOT EXISTS attendance_db;
USE attendance_db;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  roll VARCHAR(20) NOT NULL,
  email VARCHAR(100),
  password VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  date DATE NOT NULL,
  status ENUM('Present','Absent') NOT NULL,
  UNIQUE KEY uniq_att (student_id, date),
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO students (name, roll, email, password) VALUES
('Test Student', 'ATT001', 'test@example.com', 'dummy');

INSERT INTO attendance (student_id, date, status) VALUES
(1, CURDATE(), 'Present');
