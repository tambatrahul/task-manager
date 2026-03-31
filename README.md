# Task Manager (Laravel 11+)

A simple task management web application built using **Laravel**, **PHP 8.3+**, and **MySQL**.

The application allows users to create tasks, edit and delete them, and reorder tasks using drag and drop. Task priority is automatically maintained so that the top task has priority `1`, the next has `2`, and so on.

**Bonus implemented:** Project-based task management (tasks grouped by project).

---

## Features

* Create tasks (name, priority, timestamps)
* Edit tasks
* Delete tasks
* Drag & drop task reordering
* Automatic priority update (`1 → N`)
* Tasks stored in MySQL
* Project support:

  * Create project
  * Select project from dropdown
  * View tasks per project

---

## Tech Stack

* PHP 8.3+
* Laravel 11+
* MySQL
* Blade (server-rendered UI)
* Tailwind CSS (via Vite)
* Vanilla JavaScript (drag & drop)

---

## Architecture

The application follows a clean layered structure:

Request → Controller → Service → Repository Interface → Repository Implementation → Model

### Responsibilities

* **Form Requests** → validation
* **Controllers** → HTTP flow
* **Services** → business logic (priority handling, reorder)
* **Repositories** → database queries
* **Models** → data representation

---

## Setup Instructions (Local)

### 1. Clone the repository

```bash
git clone https://github.com/tambatrahul/task-manager.git
cd task-manager
```

---

### 2. Install dependencies

```bash
composer install
npm install
```

---

### 3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

Update database config in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

### 4. Run migrations

```bash
php artisan migrate
```

---

### 5. Start application

```bash
php artisan serve
npm run dev
```

---

### 6. Open in browser

```
http://localhost:8000/tasks
```

---

## Task Reordering Logic

* User drags and drops tasks in the UI
* Updated order is sent to backend
* Backend:

  * Validates task IDs
  * Uses transaction + row locking
  * Applies temporary offset to avoid conflicts
  * Reassigns priorities sequentially (`1 → N`)

This guarantees:

* no duplicate priorities
* correct ordering at all times

---

## Deployment (Basic)

This application can be deployed on any server with:

* PHP 8.3+
* MySQL
* Node.js
* Nginx or Apache

### Steps

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan optimize
```

* Update `.env` with production values
* Point web server to:

```
/path-to-project/public
```

---

## Frontend Notes

* Tailwind CSS is compiled using Vite
* During development:

  ```bash
  npm run dev
  ```
* For production:

  ```bash
  npm run build
  ```

---

## Optional (Docker)

The application can also be containerized using Docker with services like:

* PHP (Laravel)
* MySQL
* Nginx

---

## What I Focused On

* Clean and readable code
* Proper separation of concerns
* Correct priority handling logic
* Simple and user-friendly UI
* Following Laravel best practices

---

## Future Improvements

* Authentication (multi-user support)
* Pagination for tasks
* API layer
* Unit and feature tests
* Optimistic UI (no reload on reorder)

---

## Author

Developed as part of a Laravel backend evaluation task.
