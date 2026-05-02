# Student Records (p21)

Minimal PHP + MySQL student records manager for lab/exam use.

## Features
- View students
- Edit name/email
- Delete student

## Files
- `index.php` - Main app
- `setup.sql` - Creates `student_db` and `students` table with sample data

## Quick Setup (XAMPP)
1. Start XAMPP (Apache + MySQL).
2. Import the SQL via phpMyAdmin or CLI:

```bash
mysql -u root < "d:\wt_projects\p21\setup.sql"
```

3. Copy to `C:\xampp\htdocs\p21` or run quick test:

```bash
cd d:\wt_projects\p21
php -S localhost:8000
# open http://localhost:8000
```

## Notes
- Default DB user is `root` with no password (XAMPP). Edit `index.php` if different.
- This app is intentionally minimal for exam purposes.
