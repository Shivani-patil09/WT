# 🎓 VIT Student Result Management System

A React-based responsive web application for managing VIT student semester results with grade calculation.

## Features

✅ **Component Architecture** - App (Parent), Student (Form), Result (Display)  
✅ **Props Passing** - Data flows from parent to child components  
✅ **Responsive Design** - Works on desktop, tablet, mobile  
✅ **Grade Calculation** - Auto-calculates percentage, grade, and status  
✅ **Database Integration** - PHP & MySQL (optional)  
✅ **Minimal Code** - Clean, easy-to-understand implementation  

## Project Structure

```
p07/
├── src/
│   ├── App.jsx          (Parent component - manages state)
│   ├── Student.jsx      (Child - form for student data)
│   ├── Result.jsx       (Child - displays calculated result)
│   ├── App.css          (Responsive styling)
│   ├── main.jsx         (Entry point)
├── api.php              (Backend API for database)
├── setup.sql            (Database schema)
├── package.json
├── vite.config.js
└── index.html
```

## Setup Instructions

### 1. Start Development Server
```bash
cd p07
npm install          # If dependencies not installed
npm run dev
```

Open: http://localhost:5173

### 2. Database Setup (Optional - for saving results)

**Using phpMyAdmin:**
1. Open http://localhost/phpmyadmin
2. Click Import → Choose `setup.sql`
3. Click Go

**Or in MySQL terminal:**
```sql
CREATE DATABASE IF NOT EXISTS vit_result_db;
USE vit_result_db;
CREATE TABLE IF NOT EXISTS results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  roll VARCHAR(20) NOT NULL UNIQUE,
  course VARCHAR(50),
  marks JSON,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3. Place API in XAMPP
Copy `api.php` to `C:\xampp\htdocs\p07\api.php`

## How It Works

### Props Flow (Parent → Child)
```
App (State Manager)
├── name, roll, course, marks
├── setName, setRoll, setCourse, updateMark
│
├→ Student (Form Input)
│   Receives: name, roll, course, marks, subjects, handlers
│   Emits: updateMark(), onSubmit()
│
└→ Result (Display)
    Receives: name, roll, course, marks, subjects
    Calculates: grades, percentages, status
```

### Grading System
- **A+**: 90-100%
- **A**: 80-89%
- **B**: 70-79%
- **C**: 60-69%
- **D**: 50-59%
- **F**: Below 50%

Pass/Fail: Subject total ≥ 40 marks

## Subjects & Marks

| Subject | MSE (30%) | ESE (70%) | Total |
|---------|-----------|-----------|-------|
| Maths | 0-30 | 0-70 | 0-100 |
| Physics | 0-30 | 0-70 | 0-100 |
| Chemistry | 0-30 | 0-70 | 0-100 |
| English | 0-30 | 0-70 | 0-100 |

## Beginner Setup (Step-by-step)

Follow these steps exactly if you are new to web development and XAMPP.

1) Install XAMPP (Windows)
  - Download from https://www.apachefriends.org/
  - Install and run the XAMPP Control Panel.

2) Start Apache & MySQL via XAMPP Control Panel

3) Create the database/tables
  - Open phpMyAdmin: http://localhost/phpmyadmin
  - Click **Import** and choose `setup.sql` from this folder
  - Or run in a terminal:
```bash
mysql -u root < "d:\wt_projects\p07\setup.sql"
```

4) Make the backend available to the browser
  - Copy the API and .htaccess into Apache htdocs so Apache serves them:
```powershell
xcopy /Y d:\wt_projects\p07\api.php C:\xampp\htdocs\p07\
xcopy /Y d:\wt_projects\p07\.htaccess C:\xampp\htdocs\p07\
```
  - (Or copy manually via Explorer)

5) Start React dev server (optional)
  - From the project folder run:
```bash
cd d:\wt_projects\p07
npm install
npm run dev
```
  - Open http://localhost:5173 to use the app.

6) Alternative: Serve the built React app from Apache
  - Build the app and copy `dist` or `build` output into `C:\xampp\htdocs\p07\`
  - Then open http://localhost/p07/ in your browser.

## Quick Verification

- Visit `http://localhost/p07/api.php?action=list_results` in the browser. You should get a JSON list of students (after saving at least one result).
- Use curl to test API:
```bash
curl -X POST "http://localhost/p07/api.php?action=save" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test Student","course":"B.Tech","marks":{"Maths":[25,60],"Physics":[20,55],"Chemistry":[22,50],"English":[18,45]}}'
```

## Troubleshooting

- CORS errors: ensure `api.php` and `.htaccess` are in `C:\xampp\htdocs\p07\`, Apache is restarted, and you load React from `http://localhost:5173` or serve the built app from Apache.
- Blank page / build errors: run `npm run dev` and check terminal logs; open browser Console (F12) for runtime errors.
- Database not updated: confirm MySQL is running and `vit_results` exists in phpMyAdmin.
- If `api.php` returns an error about DB connection, open `api.php` and adjust MySQL credentials (defaults assume XAMPP: user `root`, no password).

## Minimal Notes for Lab Exam
- Keep code minimal: components use inline styles and simple tables.
- The parent `App.jsx` passes `name`, `course`, and `marks` as props to `Student` and `Result` components.
- Marks: MSE (max 30) + ESE (max 70).

If you want, I can also create a single ZIP with the `p07` folder prepared for copying into `C:\xampp\htdocs\p07`.

## Responsive Breakpoints

- **Desktop**: Full layout (900px max-width)
- **Tablet**: Adjusted spacing (768px)
- **Mobile**: Single column, optimized inputs (480px)

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Development server not starting | Run `npm install` first |
| API not working | Ensure `api.php` is in XAMPP htdocs |
| Database errors | Run `setup.sql` in phpMyAdmin |
| Styling issues | Clear browser cache (Ctrl+Shift+Delete) |

## Technologies

- **Frontend**: React 18, Vite
- **Styling**: CSS3 (Responsive, Minimal)
- **Backend**: PHP (Optional)
- **Database**: MySQL (Optional)
