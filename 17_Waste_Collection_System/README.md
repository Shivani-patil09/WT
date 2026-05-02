# Waste Collection System (p17)

Minimal PHP + MySQL waste reporting system (exam/lab-friendly).

## What it does
- Users can report waste (location, type, description).
- Admin/authority can assign reports (mark as Assigned).
- View all reports with status.

## Files
- `index.php` - Main app (report + view + assign)
- `setup.sql` - SQL to create `waste_db` and `waste_reports`

## Quick Setup (XAMPP)
1. Start XAMPP — ensure **Apache** and **MySQL** are running.

2. Import the SQL:
   - Open phpMyAdmin at `http://localhost/phpmyadmin` and import `d:\wt_projects\p17\setup.sql`
   OR run in command line:
```bash
mysql -u root < "d:\wt_projects\p17\setup.sql"
```

3. Copy `p17` folder to Apache htdocs (optional):
   - `C:\xampp\htdocs\p17` should contain `index.php` and `setup.sql`.

4. Open the app:
   - `http://localhost/p17/index.php` (if served from htdocs)
   - Or quick test with PHP built-in:
```bash
cd d:\wt_projects\p17
php -S localhost:8000
# open http://localhost:8000
```

## Verify
- Submit a report and check it appears in the list.
- Use `?assign=<id>` to mark a pending report as Assigned.
- You can also view raw data: `http://localhost/p17/index.php?raw=1` (if added)

## Notes
- Keep the code minimal for exams; this app uses simple server-side validation.
- Default DB credentials assume XAMPP: `root` with no password. Edit `index.php` if different.
