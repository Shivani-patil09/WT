CREATE DATABASE IF NOT EXISTS bookstore_db;
USE bookstore_db;

CREATE TABLE IF NOT EXISTS books (
  id BIGINT NOT NULL AUTO_INCREMENT,
  title VARCHAR(255),
  author VARCHAR(255),
  category VARCHAR(255),
  price DOUBLE,
  PRIMARY KEY (id)
);

INSERT INTO books (title, author, category, price)
SELECT 'Clean Code', 'Robert C. Martin', 'Programming', 499.0
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Clean Code');

INSERT INTO books (title, author, category, price)
SELECT 'The Pragmatic Programmer', 'Andrew Hunt', 'Software Engineering', 549.0
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'The Pragmatic Programmer');

INSERT INTO books (title, author, category, price)
SELECT 'Atomic Habits', 'James Clear', 'Self-Help', 399.0
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Atomic Habits');