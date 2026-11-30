# Laravel Task Manager API

A multi-user Task Manager REST API built with Laravel 13 and Laravel Sanctum. This project allows users to register, authenticate, and manage their personal tasks through a secure RESTful API.

## Features

- User registration and authentication.
- Token-based authentication using Laravel Sanctum.
- Multi-user task management.
- Create, read, update, and delete tasks (CRUD).
- Task ownership and access control.
- Request validation.
- Task status management.
- Optional task descriptions and due dates.
- PostgreSQL database support.

## Tech Stack

- **PHP:** 8.3+
- **Laravel:** 13
- **Laravel Sanctum:** 4
- **Database:** PostgreSQL
- **Authentication:** Bearer Token

## Requirements

Make sure you have the following installed:

- PHP 8.3 or higher.
- Composer.
- PostgreSQL.
- PHP PostgreSQL extensions (`pdo_pgsql`).

## Installation & Setup

### 1. Clone the repository

```bash
git clone https://github.com/27waab/laravel-task-manager-api.git
```

### 2. Navigate to the project directory

```bash
cd laravel-task-manager-api
```

### 3. Install dependencies

```bash
composer install
```

### 4. Configure environment variables

Create your local environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Configure the database

Open the `.env` file and configure your PostgreSQL database connection:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Make sure the PostgreSQL database exists before running migrations.

### 6. Run database migrations

```bash
php artisan migrate
```

### 7. Start the development server

```bash
php artisan serve
```

The API will be available at:

```text
http://127.0.0.1:8000
```

---

## Authentication

This API uses Laravel Sanctum for token-based authentication.

Users must register or log in to receive an access token.

The token must be included in the Authorization header when accessing protected endpoints.

```http
Authorization: Bearer YOUR_ACCESS_TOKEN
Accept: application/json
```

## API Endpoints

Base URL:

```text
http://127.0.0.1:8000/api
```

### Authentication Endpoints

| Method | Endpoint | Description | Authentication |
|---|---|---|---|
| POST | `/register` | Register a new user | Not required |
| POST | `/login` | Log in an existing user | Not required |

### Register

**POST** `/api/register`

Request Body:

```json
{
    "name": "Omar",
    "email": "omar@example.com",
    "password": "password123"
}
```

Validation:

- `name`: Required string.
- `email`: Required valid email and must be unique.
- `password`: Required string, minimum 6 characters.

Successful Response: `201 Created`

```json
{
    "user": {
        "id": 1,
        "name": "Omar",
        "email": "omar@example.com"
    },
    "token": "YOUR_ACCESS_TOKEN"
}
```

### Login

**POST** `/api/login`

Request Body:

```json
{
    "email": "omar@example.com",
    "password": "password123"
}
```

Successful Response: `201 Created`

```json
{
    "user": {
        "id": 1,
        "name": "Omar",
        "email": "omar@example.com"
    },
    "token": "YOUR_ACCESS_TOKEN"
}
```

Invalid Credentials Response: `401 Unauthorized`

```json
{
    "message": "Invalid credentials"
}
```

---

## Task Endpoints

All task endpoints require authentication using a valid Sanctum Bearer Token.

| Method | Endpoint | Description |
|---|---|---|
| GET | `/tasks` | Get all authenticated user's tasks |
| POST | `/tasks` | Create a new task |
| GET | `/task/{id}` | Get a specific task |
| PUT | `/task/{id}` | Update a task |
| DELETE | `/task/{id}` | Delete a task |

### 1. Get All Tasks

**GET** `/api/tasks`

Returns all tasks belonging to the authenticated user.

Successful Response: `200 OK`

```json
{
    "tasks": [
        {
            "id": 1,
            "title": "Learn Laravel",
            "description": "Practice building APIs",
            "status": "in_progress",
            "due_date": "2026-12-15",
            "user_id": 1
        }
    ]
}
```

### 2. Create a Task

**POST** `/api/tasks`

Request Body:

```json
{
    "title": "Learn Laravel",
    "description": "Build a Task Manager API",
    "status": "pending",
    "due_date": "2026-12-15"
}
```

Validation:

| Field | Rules |
|---|---|
| `title` | Required string |
| `description` | Nullable string |
| `status` | Required: `pending`, `in_progress`, or `completed` |
| `due_date` | Nullable valid date |

Successful Response: `201 Created`

```json
{
    "task": {
        "id": 1,
        "title": "Learn Laravel",
        "description": "Build a Task Manager API",
        "status": "pending",
        "due_date": "2026-12-15",
        "user_id": 1
    }
}
```

### 3. Get a Specific Task

**GET** `/api/task/{id}`

Example:

```text
GET /api/task/1
```

Successful Response: `200 OK`

```json
{
    "data": {
        "id": 1,
        "title": "Learn Laravel",
        "description": "Build a Task Manager API",
        "status": "pending",
        "due_date": "2026-12-15",
        "user_id": 1
    }
}
```

### 4. Update a Task

**PUT** `/api/task/{id}`

Example:

```text
PUT /api/task/1
```

Request Body:

```json
{
    "title": "Complete Laravel Project",
    "status": "completed"
}
```

You can update one or more fields. All fields are optional when updating, but provided values must satisfy their validation rules.

Successful Response: `200 OK`

```json
{
    "data": {
        "id": 1,
        "title": "Complete Laravel Project",
        "description": "Build a Task Manager API",
        "status": "completed",
        "due_date": "2026-12-15",
        "user_id": 1
    }
}
```

### 5. Delete a Task

**DELETE** `/api/task/{id}`

Example:

```text
DELETE /api/task/1
```

Successful Response: `200 OK`

```json
{
    "message": "task delete"
}
```

---

## HTTP Status Codes

| Status Code | Description |
|---|---|
| `200` | Request successful |
| `201` | Resource created or registration/login successful |
| `401` | Unauthorized or invalid credentials |
| `404` | Resource not found |
| `422` | Validation error |

## Task Status Values

Tasks support three status values:

- `pending`
- `in_progress`
- `completed`

## Database Structure

### Users Table

Stores user account information, including:

- `id`
- `name`
- `email`
- `password`
- `email_verified_at`
- `remember_token`
- `timestamps`

### Tasks Table

Stores tasks associated with users:

- `id`
- `user_id`
- `title`
- `description`
- `status`
- `due_date`
- `timestamps`

Each task belongs to one user through a foreign key relationship.

Deleting a user automatically deletes their associated tasks through cascade delete.

## Security

- Protected endpoints require Sanctum authentication.
- Each user can only access their own tasks.
- Passwords are securely hashed.
- Request data is validated before database operations.
- Environment credentials are stored locally and should never be committed to the repository.

## Testing

You can test the API using tools such as:

- [Bruno](https://www.usebruno.com/)
- [Postman](https://www.postman.com/)

Make sure to include the Bearer Token when testing protected endpoints.

## Project Status

The backend REST API is implemented with authentication and task CRUD functionality.

## Author

**Awab Abdelbagi**

GitHub: [@27waab](https://github.com/27waab)

---

If you find this project useful, feel free to explore the repository and share your feedback.