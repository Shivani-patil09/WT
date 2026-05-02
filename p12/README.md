# Attendance System (p12)

Minimal PHP + MySQL attendance system for lab/assignment use.

## What this does
- Simple student registration
- Teacher can take attendance for a selected date
- Saves attendance to `attendance_db` (MySQL)

## Files
- `index.php` - Main app (register + take attendance)
- `setup.sql` - SQL to create database and tables

## Quick setup (XAMPP)
1. Start XAMPP and ensure **Apache** and **MySQL** are running.
2. Import the SQL:
   - Open phpMyAdmin at `http://localhost/phpmyadmin`
   - Import `d:\wt_projects\p12\setup.sql`
   OR run in command line:

```bash
mysql -u root < "d:\wt_projects\p12\setup.sql"
```

3. Copy the `p12` folder to Apache htdocs (optional):
   - `C:\xampp\htdocs\p12` should contain `index.php` and `setup.sql`.

4. Open the app:
   - `http://localhost/p12/index.php` (if served from htdocs)
   - Or run using PHP built-in server for quick test:

```bash
cd d:\wt_projects\p12
php -S localhost:8000
# then open http://localhost:8000
```

## Notes
- The attendance table has a UNIQUE constraint on `(student_id, date)` so saving the same date updates existing records.
- Default DB credentials assume XAMPP: `root` with no password. Change `index.php` if yours differ.
- Passwords are hashed using `password_hash`.

## Troubleshooting
- "Connection failed": ensure MySQL is running and `attendance_db` exists.
- If attendance rows duplicate, run the `setup.sql` to recreate schema with the UNIQUE constraint.

That's it — minimal and exam-friendly.