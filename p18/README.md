# Complaint Management (p18)

Minimal PHP + MySQL complaint management system for lab/exam use.

## Features
- Submit complaints (name, email, organization, subject, description)
- View all complaints
- Mark status: Pending → In Progress → Resolved

## Files
- `index.php` - Main application
- `setup.sql` - Creates `complaint_mgmt` DB, `complaints` table and sample data

## Quick Setup (XAMPP)
1. Start XAMPP: ensure **Apache** and **MySQL** are running.
2. Import the SQL using phpMyAdmin or CLI:

```bash
mysql -u root < "d:\wt_projects\p18\setup.sql"
```

3. Serve the app:
- Copy `d:\wt_projects\p18` to `C:\xampp\htdocs\p18` and open `http://localhost/p18/index.php`
- Or quick test with PHP built-in server:

```bash
cd d:\wt_projects\p18
php -S localhost:8000
# open http://localhost:8000
```

## Notes
- Default DB user is `root` with no password (XAMPP). Modify `index.php` if your DB differs.
- This is intentionally minimal for exam use; do not use in production without security hardening.
