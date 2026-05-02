-- VIT Student Result Database Setup
CREATE DATABASE IF NOT EXISTS vit_results;
USE vit_results;

-- Students Table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    course VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Results Table
CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject VARCHAR(50) NOT NULL,
    mse INT NOT NULL,
    ese INT NOT NULL,
    total INT NOT NULL,
    status VARCHAR(10),
    FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE
);

