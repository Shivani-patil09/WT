-- p27: library_db
CREATE DATABASE IF NOT EXISTS `library_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `library_db`;

CREATE TABLE IF NOT EXISTS `books` (
  `book_id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200),
  `author` VARCHAR(100),
  `year` INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `books` (`title`,`author`,`year`) VALUES
('The Odyssey','Homer',-800),
('Pride and Prejudice','Jane Austen',1813);
