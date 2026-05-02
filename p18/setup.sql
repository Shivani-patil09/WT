-- p18: complaint_mgmt
CREATE DATABASE IF NOT EXISTS `complaint_mgmt` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `complaint_mgmt`;

CREATE TABLE IF NOT EXISTS `complaints` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100),
  `email` VARCHAR(100),
  `organization` ENUM('PMC','PMT','VIT','Other'),
  `subject` VARCHAR(200),
  `description` TEXT,
  `status` ENUM('Pending','In Progress','Resolved') DEFAULT 'Pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- sample data
INSERT INTO `complaints` (`name`,`email`,`organization`,`subject`,`description`,`status`) VALUES
('Alice','alice@example.com','PMC','Streetlight broken','The streetlight near block A is not working','Pending'),
('Bob','bob@example.com','VIT','Water leakage','Water leakage in canteen area','In Progress');
