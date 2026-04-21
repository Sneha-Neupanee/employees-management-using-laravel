# HR Desk

Role-based Employee Management System built with Laravel for internal HR operations.

## Overview

HR Desk is a production-oriented HR application that supports role-aware workflows for:

- Employee management
- Department management
- Attendance tracking
- Leave requests and approvals
- Web and API access patterns

The interface is designed as a focused internal product with clear navigation, onboarding guidance, and role-based actions.

## Core Capabilities

- **Authentication and authorization**
  - Breeze-based login/register flow
  - Role-based access: `admin`, `manager`, `employee`
  - Custom role middleware for protected modules
- **Dashboard**
  - Role greeting and role description
  - Onboarding panel with primary actions by role
  - Key HR stats and recent activity stream
- **Employees**
  - Search and filter employee records
  - Create, update, view, delete (role-restricted)
- **Departments**
  - Create, edit, list, and delete departments
- **Attendance**
  - Daily check-in/check-out
  - Monthly attendance view
- **Leaves**
  - Employee leave requests
  - Manager/Admin review and status updates
- **REST API (Sanctum)**
  - Token-based auth
  - Versioned endpoints under `/api/v1`

## Technology Stack

- **Backend:** Laravel 13, PHP 8.3+, MySQL 8, Sanctum
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **Build/Tooling:** Composer, NPM, Vite, Artisan

## Project Structure

```text
laravel/
|-- app/
|   |-- Http/
|   |   |-- Controllers/
|   |   |   |-- Api/
|   |   |   |-- Auth/
|   |   |   |-- AttendanceController.php
|   |   |   |-- DashboardController.php
|   |   |   |-- DepartmentController.php
|   |   |   |-- EmployeeController.php
|   |   |   |-- LeaveController.php
|   |   |-- Middleware/
|   |   |   |-- RoleMiddleware.php
|   |   |-- Requests/
|   |-- Models/
|-- bootstrap/
|   |-- app.php
|   |-- cache/
|-- config/
|-- database/
|   |-- factories/
|   |-- migrations/
|   |-- seeders/
|   |   |-- DemoSeeder.php
|-- public/
|   |-- build/
|   |-- .htaccess
|   |-- index.php
|-- resources/
|   |-- css/
|   |   |-- app.css
|   |-- js/
|   |-- views/
|   |   |-- attendance/
|   |   |-- auth/
|   |   |-- components/
|   |   |-- departments/
|   |   |-- employees/
|   |   |-- layouts/
|   |   |-- leaves/
|   |   |-- profile/
|   |   |-- dashboard.blade.php
|-- routes/
|   |-- api.php
|   |-- web.php
|-- storage/
|-- tests/
|-- .env.example
|-- composer.json
|-- package.json
|-- tailwind.config.js
|-- vite.config.js
```

## Database Design (High-Level)

- `users`: identity + role
- `departments`: department master records
- `employees`: HR profile linked to users and departments
- `attendances`: per-day check-in/out and attendance status
- `leaves`: leave requests with approval status

## Local Development Setup

### 1) Install dependencies

```bash
composer install
npm install
```

### 2) Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Update database values in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ems
DB_USERNAME=root
DB_PASSWORD=
```

### 3) Run migrations and seeders

```bash
php artisan migrate
php artisan db:seed
```

### 4) Start development servers

```bash
php artisan serve
npm run dev
```

## API Quick Start

### Login and retrieve token

```bash
curl -X POST http://localhost:8000/api/v1/auth/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@hrdesk.test\",\"password\":\"password\",\"device_name\":\"local\"}"
```

### Access protected endpoint

```bash
curl http://localhost:8000/api/v1/departments ^
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Get authenticated user

```bash
curl http://localhost:8000/api/v1/auth/user ^
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Demo Credentials

- **Password (all demo users):** `password`
- **Admin:** `admin@hrdesk.test`
- **Manager:** `manager@hrdesk.test`
- **Employee:** `employee@hrdesk.test`

## Production Deployment (Shared Hosting / cPanel / Hostinger)

### Build and optimize before upload

```bash
npm install
npm run build
composer dump-autoload -o --no-interaction
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Server requirements checklist

- PHP 8.3+ and required extensions
- Composer available on server (or vendor uploaded)
- `storage/` writable
- `bootstrap/cache/` writable
- Web root points to `public/`
- Valid `.env` with production values

### Required production `.env` baseline

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

### Post-deploy commands

```bash
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Quality and Operations Notes

- Route names are prepared for route caching in production.
- Frontend assets are generated through Vite into `public/build`.
- The application is role-aware across navigation, dashboard, and core modules.
- Business logic and feature scope are kept modular by domain controllers and request classes.

## Roadmap (Optional Improvements)

- Automated test coverage (feature + API)
- Policy-based authorization granularity
- Audit logs for approval and record changes
- Reporting/export workflows (CSV/PDF)
- Notification pipeline for leave lifecycle events
