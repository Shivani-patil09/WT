-- Waste Collection DB setup for p17
CREATE DATABASE IF NOT EXISTS waste_db;
USE waste_db;

CREATE TABLE IF NOT EXISTS waste_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  location VARCHAR(200) NOT NULL,
  waste_type ENUM('Plastic','Paper','Metal','Other') NOT NULL,
  description TEXT,
  status ENUM('Pending','Assigned','Collected') DEFAULT 'Pending',
  reported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data
INSERT INTO waste_reports (location, waste_type, description) VALUES
('Cafeteria Area','Plastic','Several plastic bottles near bin'),
('Library Entrance','Paper','Scattered papers on steps');
