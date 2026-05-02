# Authentication System (p13)

Minimal PHP + MySQL login/registration system for lab/assignment use.

## What this does
- User registration with hashed passwords
- Login with session management
- Remembers last username with browser cookie
- Logout functionality

## Files
- `index.php` - Main app (register + login)
- `setup.sql` - SQL to create database and tables

## Quick Setup (XAMPP)

1. Start XAMPP — ensure **Apache** and **MySQL** are running.

2. Create the database:
   - Open phpMyAdmin at `http://localhost/phpmyadmin`
   - Import `d:\wt_projects\p13\setup.sql`
   
   OR run in command line:
```bash
mysql -u root < "d:\wt_projects\p13\setup.sql"
```

3. Copy folder to Apache (optional):
   - `C:\xampp\htdocs\p13` should contain `index.php` and `setup.sql`.

4. Open the app:
   - `http://localhost/p13/index.php` (if served from htdocs)
   - Or quick test with PHP built-in:
```bash
cd d:\wt_projects\p13
php -S localhost:8000
# then open http://localhost:8000
```

## How to Use

- **Register**: Click Register, fill in username/email/password, click Register.
- **Login**: Click Login, enter credentials, click Login.
- **Logout**: Click Logout link at the top after logging in.
- **Cookie**: Your last username is saved in the `last_user` cookie (24 hours).

## Test Credentials (if imported sample data)
- Username: `testuser`
- Password: `test123`

## Notes
- Usernames must be unique (UNIQUE constraint in DB).
- Passwords are hashed with `password_hash()` (PHP's built-in).
- Session is destroyed on logout.
- Default DB credentials assume XAMPP: `root` with no password.

## Troubleshooting
- "Connection failed": ensure MySQL is running and `auth_db` exists.
- "Duplicate entry": username already taken — try another.
- Cookies not working: check browser cookie settings.

That's it — clean and minimal for exams.
