# Spring Boot Password Encryption

This project is a minimal Spring Boot + MySQL example that registers users with encrypted passwords and validates logins through a REST controller.

## Tech Stack
- Spring Boot 3.2.0
- Spring Security
- Spring Data JPA / Hibernate
- MySQL
- Maven

## Project Structure
- `src/main/java/com/vit/security/SecurityApplication.java` - Spring Boot entry point
- `src/main/java/com/vit/security/AuthController.java` - Register and login APIs
- `src/main/java/com/vit/security/SecurityConfig.java` - Security configuration
- `src/main/java/com/vit/security/User.java` - JPA entity mapped to `users`
- `src/main/java/com/vit/security/UserRepository.java` - Repository for user lookup
- `src/main/resources/application.properties` - Database configuration

## Prerequisites
- Java 17+
- MySQL 8+
- Maven 3.6+

## Database Setup
The application uses the `security_db` database.

Create it with the provided SQL file:

```bash
mysql -u root < "d:\wt_projects\32_SpringBoot_Password_Encryption\setup.sql"
```

Current table structure:
- `id`
- `username`
- `password`

## Application Configuration
The current database settings are in `src/main/resources/application.properties`:

```properties
spring.datasource.url=jdbc:mysql://localhost:3306/security_db
spring.datasource.username=root
spring.datasource.password=
spring.jpa.hibernate.ddl-auto=update
```

## Run the Application
```bash
cd d:\wt_projects\32_SpringBoot_Password_Encryption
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
  "message": "User registered with encrypted password"
}
```

### Login User
- Method: `POST`
- Endpoint: `/api/auth/login`
- Description: Checks the username and password against the stored encrypted password.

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
  "result": "Login successful"
}
```

## Security Behavior
- Passwords are stored using BCrypt encryption.
- The security filter chain currently permits requests to all endpoints.
- There are no protected demo pages in this project.

## Notes
- `spring.jpa.hibernate.ddl-auto=update` creates or updates the `users` table automatically.
- The `User` entity currently contains only `id`, `username`, and `password`.
- If you change the controller path or entity fields, update this README to match.
