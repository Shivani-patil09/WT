# Spring Boot Product Inventory System

A Spring Boot application for managing product inventory with MongoDB integration and Security.

## Tech Stack
- **Framework**: Spring Boot 3.2.0
- **Database**: MongoDB
- **Security**: Spring Security
- **Build Tool**: Maven

## Project Structure
```
09_SpringBoot_Product_Inventory/
├── src/
│   └── main/
│       ├── java/com/vit/...
│       └── resources/
├── pom.xml
└── README.md
```

## Prerequisites
- Java 17+
- MongoDB running locally or configured remote instance
- Maven 3.6+

## Setup & Run

### 1. Configure MongoDB
Edit `src/main/resources/application.properties`:
```properties
spring.data.mongodb.uri=mongodb://localhost:27017/inventory_db
spring.application.name=inventory
```

### 2. Build & Run
```bash
cd d:\wt_projects\09_SpringBoot_Product_Inventory
mvn clean install
mvn spring-boot:run
```

### 3. Access Application
- Application runs on `http://localhost:8080` (default)
- Check `application.properties` for configured port

## API Endpoints
Typical endpoints for a product inventory system:
- `GET /api/products` — List all products
- `POST /api/products` — Create product
- `GET /api/products/{id}` — Get product by ID
- `PUT /api/products/{id}` — Update product
- `DELETE /api/products/{id}` — Delete product

## Dependencies
- spring-boot-starter-web
- spring-boot-starter-data-mongodb
- spring-boot-starter-security

## Build Output
- Compiled classes: `target/classes/`
- JAR executable: `target/inventory-1.0.0.jar`

## Notes
- This is a minimal lab/exam-ready application
- Customize MongoDB URI and port in `application.properties` as needed
- Add controllers, repositories, and services as per requirements
