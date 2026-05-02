# Complaints Management System (p15)

Minimal PHP + MySQL complaint system for students and admin.

## What this does
- **Student**: Register, login, file complaints, view own complaints
- **Admin**: View all complaints, mark as resolved
- Role-based access control

## Files
- `index.php` - Main app (register, login, complaints)
- `setup.sql` - SQL to create database, tables, and sample users

## Quick Setup (XAMPP)

1. Start XAMPP — ensure **Apache** and **MySQL** are running.

2. Create database:
   - Open phpMyAdmin at `http://localhost/phpmyadmin`
   - Import `d:\wt_projects\p15\setup.sql`
   
   OR via command line:
```bash
mysql -u root < "d:\wt_projects\p15\setup.sql"
```

3. Copy to Apache (optional):
   - `C:\xampp\htdocs\p15` should contain `index.php` and `setup.sql`.

4. Open the app:
   - `http://localhost/p15/index.php` (from htdocs)
   - Or quick test:
```bash
cd d:\wt_projects\p15
php -S localhost:8000
# open http://localhost:8000
```

## Test Credentials

### Admin Account
- Username: `admin`
- Password: `admin123`
- Access: View all complaints, resolve them

### Student Account
- Username: `student1`
- Password: `student123`
- Access: File new complaints, view own complaints

Or register a new student account.

## How to Use

1. **Student Login**: 
   - Login with student credentials
   - Click "File Complaint" and submit
   - View status of your complaints

2. **Admin Login**: 
   - Login with admin credentials
   - See all student complaints
   - Click "Resolve" to mark as resolved

## Database Schema
- `users`: id, username (UNIQUE), password (hashed), role (student/admin), created_at
- `complaints`: id, user_id, subject, description, status (Pending/Resolved), created_at

## Notes
- Usernames are unique; duplicate registration shows error.
- Passwords are hashed with `password_hash()`.
- Admin can see all complaints; students see only theirs.
- Default DB credentials assume XAMPP: `root` with no password.

## Troubleshooting
- "Connection failed": ensure MySQL is running and `complaints_db` exists.
- "Duplicate entry": username taken — register with different username.
- Admin panel not showing: ensure you logged in as admin role.

Minimal and exam-ready.
