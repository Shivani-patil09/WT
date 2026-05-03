# Order Management System

A minimal Spring Boot + MySQL application for managing customer orders.

## Tech Stack
- **Framework**: Spring Boot 3.2.0
- **Database**: MySQL
- **Persistence**: Spring Data JPA / Hibernate
- **Build Tool**: Maven

## Project Setup

### Prerequisites
- Java 17+
- MySQL 8+
- Maven 3.6+

### Database Configuration
The application is configured to use `orders_db`:

```properties
spring.datasource.url=jdbc:mysql://localhost:3306/orders_db
spring.datasource.username=root
spring.datasource.password=
spring.jpa.hibernate.ddl-auto=update
```

Run the provided SQL file directly:

```bash
mysql -u root < "d:\wt_projects\26_Order_Management_SpringBoot\setup.sql"
```

Current table columns:
- `id`
- `customer_name`
- `product_name`
- `quantity`
- `status`
- `total_price`
- `created_at`

### Run the Application
```bash
cd d:\wt_projects\26_Order_Management_SpringBoot
mvn clean install
mvn spring-boot:run
```

The application usually starts on `http://localhost:8080` unless a custom port is set.

## API Documentation

> Note: The exact controller paths may vary if you rename packages or endpoints. The endpoints below are the standard REST API design for an order management app.

### Base URL
`http://localhost:8080/api/orders`

### 1. Get All Orders
- **Method**: `GET`
- **Endpoint**: `/api/orders`
- **Description**: Returns a list of all orders.

**Response Example**
```json
[
  {
    "id": 1,
    "customerName": "Amit",
    "productName": "Laptop",
    "quantity": 2,
    "status": "PENDING",
    "totalPrice": 99999.0
  }
]
```

### 2. Get Order by ID
- **Method**: `GET`
- **Endpoint**: `/api/orders/{id}`
- **Description**: Returns a single order by its ID.

**Example**
```bash
GET /api/orders/1
```

### 3. Create Order
- **Method**: `POST`
- **Endpoint**: `/api/orders`
- **Description**: Creates a new order.
- **Content-Type**: `application/json`

**Request Example**
```json
{
  "customerName": "Amit",
  "productName": "Laptop",
  "quantity": 2,
  "status": "PENDING",
  "totalPrice": 99999.0
}
```

**Response Example**
```json
{
  "id": 1,
  "customerName": "Amit",
  "productName": "Laptop",
  "quantity": 2,
  "status": "PENDING",
  "totalPrice": 99999.0
}
```

### 4. Update Order
- **Method**: `PUT`
- **Endpoint**: `/api/orders/{id}`
- **Description**: Updates an existing order.

**Request Example**
```json
{
  "customerName": "Amit Sharma",
  "productName": "Laptop",
  "quantity": 3,
  "status": "SHIPPED",
  "totalPrice": 149999.0
}
```

### 5. Delete Order
- **Method**: `DELETE`
- **Endpoint**: `/api/orders/{id}`
- **Description**: Deletes an order by ID.

## Suggested Status Values
- `PENDING`
- `CONFIRMED`
- `SHIPPED`
- `DELIVERED`
- `CANCELLED`

## Notes
- `spring.jpa.hibernate.ddl-auto=update` will create or update tables automatically.
- If your app uses different endpoint names, update the API docs section to match your controller class.
- Add controllers, services, and repositories under `src/main/java` if they are not already present.
