# Student Database Management System

A PHP & MySQL application for managing student records with CRUD operations.

## Setup Instructions (XAMPP)

### Step 1: Start XAMPP Services
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**

### Step 2: Create Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click **Import** tab
3. Choose `setup.sql` file from this folder
4. Click **Go** to import

Or run the SQL commands manually:
```sql
CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO students (name, email) VALUES 
  ('Alice Johnson', 'alice@example.com'),
  ('Bob Smith', 'bob@example.com'),
  ('Charlie Brown', 'charlie@example.com');
```

### Step 3: Run the Application
1. Place this folder in `C:\xampp\htdocs\p05`
2. Open in browser: `http://localhost/p05/`

## Features

✅ **Display Records** - View all students in a table
✅ **Insert Records** - Add new student entries
✅ **Update Records** - Edit existing student information
✅ **Delete Records** - Remove student records
✅ **Form Validation** - Required fields with HTML5 validation

## Files

- `index.php` - Main application with CRUD forms and display
- `config.php` - Database connection configuration
- `setup.sql` - SQL script to create database and tables

## Database Configuration

Configured for XAMPP defaults:
- **Host**: localhost
- **User**: root
- **Password**: (empty)
- **Database**: student_db

To change credentials, edit `config.php`

## Troubleshooting

| Issue | Solution |
|-------|----------|
| "Connection failed" | Ensure MySQL is running and database exists |
| "Table doesn't exist" | Run setup.sql in phpMyAdmin |
| "Access denied" | Check username/password in config.php |
| White screen | Check Apache error logs in XAMPP |
