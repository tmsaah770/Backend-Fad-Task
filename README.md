# Backend Fad Task - REST API

A clean, robust, and well-structured RESTful API built with **Laravel (PHP)** and **MySQL** database, providing user authentication (`POST /login`), task retrieval (`GET /tasks`), and task creation (`POST /tasks`) with full input validation and structured JSON responses.

---

## 📌 Features & Requirements

- ✅ **API Endpoints**:
  1. `POST /login` (and `/api/login`): Authenticates users and returns token.
  2. `GET /tasks` (and `/api/tasks`): Fetches list of all stored tasks.
  3. `POST /tasks` (and `/api/tasks`): Creates a new task with validation.
- ✅ **Database**: MySQL persistence (`backend_fad_task` database) integrated via Laravel Eloquent.
- ✅ **Input Validation**: Custom error messages and standard HTTP status codes (`200 OK`, `201 Created`, `422 Unprocessable Entity`, `401 Unauthorized`).
- ✅ **Postman Testing**: Exported ready-to-import Postman Collection (`postman_collection.json`).

---

## 📁 Project Structure

```text
Backend-Fad-Task/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php    # Handles POST /login
│   │       └── TaskController.php    # Handles GET /tasks and POST /tasks
│   └── Models/
│       ├── Task.php                  # Task Eloquent Model
│       └── User.php                  # User Eloquent Model
├── database/
│   ├── migrations/
│   │   └── 2026_07_26_000003_create_tasks_table.php  # Tasks schema
│   └── seeders/
│       └── TaskSeeder.php            # Sample users and tasks seeder
├── routes/
│   └── web.php                       # Route definitions for /login and /tasks
├── postman_collection.json           # Postman test collection
├── .env                              # Environment configuration
└── README.md                         # Documentation
```

---

## 🚀 Setup & Installation Guide

### Prerequisites
- PHP >= 8.2
- Composer
- XAMPP / MySQL Server

### Step 1: Environment Setup
Ensure MySQL service is running in XAMPP (on port 3306).

### Step 2: Database Migration & Seeding
Run the following commands in terminal:

```bash
# Run database migrations
php artisan migrate

# Seed initial test data (Admin user + Sample tasks)
php artisan db:seed
```

### Step 3: Run Development Server

```bash
php artisan serve --port=8000
```

The API will be available at `http://127.0.0.1:8000` (or `http://localhost/Backend-Fad-Task/public`).

---

## 📖 API Documentation & Endpoints

### 1. User Login (`POST /api/login` or `POST /login`)

**Headers**:
- `Content-Type: application/json`
- `Accept: application/json`

**Request Body**:
```json
{
    "email": "admin@example.com",
    "password": "password123"
}
```

**Success Response (`200 OK`)**:
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "Admin User",
            "email": "admin@example.com"
        },
        "token": "Bearer mock-jwt-token-a1b2c3d4e5f6..."
    }
}
```

**Validation Error Response (`422 Unprocessable Entity`)**:
```json
{
    "success": false,
    "message": "Validation Error",
    "errors": {
        "email": [
            "Please provide a valid email address."
        ],
        "password": [
            "The password field is required."
        ]
    }
}
```

---

### 2. Get All Tasks (`GET /api/tasks` or `GET /tasks`)

**Headers**:
- `Accept: application/json`

**Success Response (`200 OK`)**:
```json
{
    "success": true,
    "message": "Tasks retrieved successfully",
    "count": 3,
    "data": [
        {
            "id": 1,
            "title": "Design API Endpoints",
            "description": "Draft and specify GET /tasks, POST /tasks, and POST /login endpoints.",
            "status": "completed",
            "created_at": "2026-07-26T00:45:00.000000Z",
            "updated_at": "2026-07-26T00:45:00.000000Z"
        },
        {
            "id": 2,
            "title": "Build Laravel Backend",
            "description": "Implement AuthController, TaskController, and MySQL database connection.",
            "status": "in_progress",
            "created_at": "2026-07-26T00:45:00.000000Z",
            "updated_at": "2026-07-26T00:45:00.000000Z"
        }
    ]
}
```

---

### 3. Create Task (`POST /api/tasks` or `POST /tasks`)

**Headers**:
- `Content-Type: application/json`
- `Accept: application/json`

**Request Body**:
```json
{
    "title": "Build Flutter UI Screen",
    "description": "Create responsive Flutter tasks screen to consume backend REST API.",
    "status": "pending"
}
```

**Success Response (`201 Created`)**:
```json
{
    "success": true,
    "message": "Task created successfully",
    "data": {
        "id": 4,
        "title": "Build Flutter UI Screen",
        "description": "Create responsive Flutter tasks screen to consume backend REST API.",
        "status": "pending",
        "created_at": "2026-07-26T00:46:00.000000Z",
        "updated_at": "2026-07-26T00:46:00.000000Z"
    }
}
```

---

## 🧪 Postman API Testing Guide

1. Open **Postman**.
2. Click **Import** and select `postman_collection.json`.
3. Set the variable `base_url` to `http://127.0.0.1:8000` (or `http://localhost/Backend-Fad-Task/public`).
4. Execute test requests for `POST /login`, `GET /tasks`, and `POST /tasks`.
5. Capture test screenshots for assignment deliverables.
