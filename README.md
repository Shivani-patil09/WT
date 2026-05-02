# WT Projects – Setup Guide

## Prerequisites
- PHP 8.x + Apache (XAMPP / WAMP / Laragon recommended)
- MySQL 8.x
- Node.js 18+
- Java 17+ & Maven 3.8+
- MongoDB (for P09)

---

## 1. Database Setup (PHP & Node.js projects)

Open MySQL and run:
```
mysql -u root -p < setup.sql
```
This creates all required databases and tables for P05, P10, P12, P13, P15, P17, P18, P21, P27.

Spring Boot projects (P14, P26, P32, P33) auto-create their tables via JPA on first run — just create the databases:
```sql
CREATE DATABASE bookstore_db;
CREATE DATABASE orders_db;
CREATE DATABASE security_db;
```

---

## 2. PHP Projects (P04–P06, P11–P13, P15, P17–P21)

Copy the project folder into your web server's root:
- **XAMPP:** `C:/xampp/htdocs/`
- **WAMP:** `C:/wamp/www/`
- **Linux:** `/var/www/html/`

Then open in browser: `http://localhost/p04/`

**MySQL credentials** (default in all PHP files):
- Host: `localhost`
- User: `root`
- Password: *(empty)*

To change, edit the `mysqli("localhost","root","","db_name")` line in each PHP file.

---

## 3. Static HTML/JS Projects (P01–P03, P22–P25)

Open directly in a browser — no server needed.
```
p01/index.html   → Double-click to open
```
P01 uses a video background — requires internet for CDN Bootstrap.

---

## 4. React Projects (P07, P08, P16, P28, P29, P30, P31)

Each React project uses Vite. Run:
```bash
cd p07
npm install
npm run dev
```
Then open `http://localhost:5173`

P30 and P31 use Redux Toolkit (`@reduxjs/toolkit`, `react-redux`) — installed via `npm install`.

---

## 5. Node.js Projects (P10, P27, P34, P35)

```bash
cd p10
npm install
node app.js
```

| Project | Port | Description |
|---------|------|-------------|
| p10 | 3000 | Student Registration |
| p27 | 3001 | Library Books |
| p34 | 3002 | Blog REST API |
| p35 | 3003 | Task Manager API |

Test REST APIs (P34, P35) using Postman or curl:
```bash
# Add a blog post
curl -X POST http://localhost:3002/posts \
  -H "Content-Type: application/json" \
  -d '{"title":"My Post","content":"Hello world","author":"John"}'

# Get all tasks
curl http://localhost:3003/tasks
```

---

## 6. Spring Boot Projects (P09, P14, P26, P32, P33)

```bash
cd p09
mvn spring-boot:run
```

**P09** – MongoDB required. Start MongoDB first:
```bash
mongod --dbpath /data/db
```
Access: `http://localhost:8080/api/products` (Basic Auth: admin / admin123)

**P14** – Bookstore with Thymeleaf UI: `http://localhost:8080/`
Login: admin / admin123

**P26** – Order REST API: `http://localhost:8080/api/orders`

**P32 / P33** – Auth APIs: `http://localhost:8080/api/auth/register` and `/login`

---

## Project Quick Reference

| # | Type | Description |
|---|------|-------------|
| P01 | HTML + Bootstrap | CV with video background |
| P02 | HTML + Bootstrap + jQuery | Tabs: SDP, EDI, DT, Course |
| P03 | HTML + JS | Array: reverse, sort, search |
| P04 | PHP | Form, GET/POST, cookies, sessions |
| P05 | PHP + MySQL | Student CRUD |
| P06 | PHP | Electricity bill calculator |
| P07 | React | VIT Semester result system |
| P08 | React | Student feedback form |
| P09 | Spring Boot + MongoDB | Product inventory |
| P10 | Node.js + MySQL | Student registration |
| P11 | PHP | Session limit (max 3) + 5 min expiry |
| P12 | PHP + MySQL | Attendance system |
| P13 | PHP + MySQL | Login with cookies |
| P14 | Spring Boot + MySQL | Online bookstore |
| P15 | PHP + MySQL | Complaint system |
| P16 | React | Currency converter (USD→INR) |
| P17 | PHP + MySQL | Waste collection system |
| P18 | PHP + MySQL | Complaint management (PMC/PMT) |
| P19 | PHP + Session | Airplane seat booking |
| P20 | PHP + Session | Tic Tac Toe |
| P21 | PHP + MySQL | Edit/Delete student records |
| P22 | HTML + Canvas + JS | Draw lines/rectangles |
| P23 | HTML + jQuery | 3-button style switcher |
| P24 | HTML + JS | Age calculator |
| P25 | HTML + CSS + JS | Traffic signal lights |
| P26 | Spring Boot + MySQL | Order management REST API |
| P27 | Node.js + MySQL | Library book manager |
| P28 | React | Dark/Light mode toggle |
| P29 | React | Digital clock with start/stop |
| P30 | React + Redux | Product filter |
| P31 | React + Redux | Notification system |
| P32 | Spring Boot + MySQL | BCrypt password encryption |
| P33 | Spring Boot + MySQL | Failed login attempt tracking |
| P34 | Express.js | Blog REST API |
| P35 | Express.js | Task Manager REST API |
