-- Order Management System setup
CREATE DATABASE IF NOT EXISTS `orders_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `orders_db`;

CREATE TABLE IF NOT EXISTS `orders` (
  `id` BIGINT NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(150) NOT NULL,
  `product_name` VARCHAR(150) NOT NULL,
  `quantity` INT NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'PENDING',
  `total_price` DOUBLE NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `orders` (`customer_name`, `product_name`, `quantity`, `status`) VALUES
('Amit', 'Laptop', 2, 'PENDING'),
('Neha', 'Keyboard', 5, 'CONFIRMED');
