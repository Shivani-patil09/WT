# Library App (p27)

Minimal Node + Express + MySQL library app.

## Quick start
1. Ensure MySQL is running (XAMPP or local). Default expects `root` with no password.
2. Create the database (optional — app will auto-create if missing):

```bash
mysql -u root < "d:\wt_projects\p27\setup.sql"
```

3. Install dependencies and run:

```bash
cd d:\wt_projects\p27
npm install
node app.js
# open http://localhost:3001
```

Notes
- If you prefer, edit DB credentials in `app.js` (the `dbConfig` object).
- The app will attempt to create `library_db` automatically if it is missing.
