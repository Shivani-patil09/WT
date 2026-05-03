# Online Bookstore - Spring Boot

A Spring Boot web application for managing an online bookstore with user authentication and book catalog management.

## Tech Stack
- **Framework**: Spring Boot 3.2.0
- **Frontend**: Thymeleaf templating + plain HTML/CSS
- **Database**: MySQL with JPA/Hibernate, with H2 fallback for local startup
- **Security**: Spring Security
- **Build Tool**: Maven

## Project Structure
```
14_Online_Bookstore_SpringBoot/
├── src/
│   ├── main/
│   │   ├── java/com/vit/bookstore/
│   │   │   ├── BookController.java
│   │   │   ├── Book.java (Entity)
│   │   │   └── ...
│   │   └── resources/
│   │       ├── application.properties
│   │       └── templates/
│   │           ├── home.html
│   │           ├── catalog.html
│   │           ├── login.html
│   │           └── register.html
├── pom.xml
└── README.md
```

## Prerequisites
- Java 17+
- MySQL 8+
- Maven 3.6+

## Database Setup

### 1. Create Database
Run the SQL script in [database_setup.sql](database_setup.sql) in MySQL Workbench or from the MySQL client.

### 2. Configure Database Connection
The default profile uses an in-memory H2 database so the app starts cleanly in development.

To use MySQL, create the database and run with the `mysql` profile:
```bash
mysql -u root -p
source database_setup.sql
```

Then start the app with:
```bash
mvn spring-boot:run -Dspring-boot.run.profiles=mysql
```

MySQL settings live in `src/main/resources/application-mysql.properties`.

## Build & Run

### Option 1: Maven
```bash
cd d:\wt_projects\14_Online_Bookstore_SpringBoot
mvn clean install
mvn spring-boot:run
```

### Option 2: IDE
- Open project in VS Code or IntelliJ
- Right-click and run as Spring Boot Application
- Or press `F5` for debug

### Access Application
- Open `http://localhost:8080` in your browser
- Default demo login: `admin` / `admin123`

## Features
- **Home Page**: Simple landing page with featured books
- **Login Page**: One demo Spring Security login
- **Catalog Page**: Catalog view of stored books
- **Registration Page**: Add a new book to the database

## API/Pages
- `GET /` — Home page
- `GET /catalog` — Book catalog view
- `GET /login` — Login page
- `POST /login` — Login submission
- `GET /register` — Registration page
- `POST /register` — Save a new book

## Dependencies
- spring-boot-starter-web
- spring-boot-starter-thymeleaf
- spring-boot-starter-data-jpa
- spring-boot-starter-security
- mysql-connector-j

## Application Config
Default settings in `application.properties`:
- **Server Port**: 8080 (default)
- **Database**: H2 in-memory for local startup
- **MySQL Profile**: `application-mysql.properties`
- **Default Demo Login**: admin / admin123
- **JPA DDL**: `update` (auto-creates tables)

## Build Output
- Compiled classes: `target/classes/`
- JAR executable: `target/bookstore-1.0.0.jar`

## Notes
- Database tables are auto-created by Hibernate on first run
- Modify `spring.jpa.hibernate.ddl-auto` to `create` for fresh schema
- Update database credentials in `application.properties` if using different MySQL setup
- This is a minimal lab/exam-ready application
