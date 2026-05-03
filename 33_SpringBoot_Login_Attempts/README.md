# Spring Boot Login Attempts

A minimal Spring Boot + MySQL application that registers users with encrypted passwords and tracks failed login attempts with temporary account lockout.

## Tech Stack
- Spring Boot 3.2.0
- Spring Security
- Spring Data JPA / Hibernate
- MySQL
- Maven

## Project Structure
- `src/main/java/com/vit/security/AuthController.java` - REST APIs for register and login
- `src/main/java/com/vit/security/User.java` - JPA entity for login tracking
- `src/main/resources/application.properties` - Database configuration

## Features
- User registration with BCrypt password encryption
- Login with password verification
- Failed login attempt counting
- Account lock after 3 failed attempts
- Automatic unlock after 5 minutes

## Database Setup
The application uses the `security_db` database.

Run the provided SQL file before running the app:

```bash
mysql -u root < "d:\wt_projects\33_SpringBoot_Login_Attempts\setup.sql"
```

Current table columns:
- `id`
- `username`
- `password`
- `failed_attempts`
- `locked`
- `lock_time`

## Application Configuration
Current database settings from `src/main/resources/application.properties`:

```properties
spring.datasource.url=jdbc:mysql://localhost:3306/security_db
spring.datasource.username=root
spring.datasource.password=
spring.jpa.hibernate.ddl-auto=update
```

## Run the Application
```bash
cd d:\wt_projects\33_SpringBoot_Login_Attempts
mvn clean install
mvn spring-boot:run
```

The app runs on `http://localhost:8080` by default.

## API Endpoints

### Register User
- Method: `POST`
- Endpoint: `/api/auth/register`
- Description: Saves a new user with an encrypted password.

Request body:
```json
{
  "username": "admin",
  "password": "admin123"
}
```

Response example:
```json
{
  "message": "Registered successfully"
}
```

### Login User
- Method: `POST`
- Endpoint: `/api/auth/login`
- Description: Validates the password, counts failed attempts, and locks the account after 3 failures.

Request body:
```json
{
  "username": "admin",
  "password": "wrong-password"
}
```

Possible responses:
- `Login successful`
- `Invalid password. Attempt 1/3`
- `Account locked. Try after 5 min.`
- `User not found`

## Login Attempt Behavior
From `AuthController.java`:
- `MAX_ATTEMPTS = 3`
- `LOCK_MINUTES = 5`
- When a user enters the wrong password, `failedAttempts` increases.
- At 3 failed attempts, the account is marked locked and `lockTime` is saved.
- While locked, login returns a message showing how many minutes remain.
- After 5 minutes, the next login attempt clears the lock and resets the failed count.

## User Model
The `User` entity uses these fields:
- `id`
- `username`
- `password`
- `failedAttempts`
- `locked`
- `lockTime`

The SQL table maps them as:
- `failed_attempts`
- `locked`
- `lock_time`

## Notes
- Passwords are stored using BCrypt encryption.
- `spring.jpa.hibernate.ddl-auto=update` will create or update the table automatically.
- If your full project has additional config or repository files, keep this README aligned with their final package names and endpoint paths.
