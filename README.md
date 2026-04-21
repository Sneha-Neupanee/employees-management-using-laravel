# HR Desk - Employee Management System

Production-style internal HR system built with Laravel for portfolio/demo use.

This README is intentionally detailed so you can share it with ChatGPT (or any reviewer) to identify gaps and suggest improvements.

---

## 1) Project Overview

HR Desk is a role-based Employee Management System with:

- clean Laravel architecture
- MySQL relational schema
- Blade + Tailwind + Alpine frontend
- Sanctum-protected REST API
- company-style brown UI theme

The app is designed to feel like a real internal HR tool used by small agencies/startups.

---

## 2) Tech Stack

### Backend
- Laravel 13
- PHP 8.3+
- MySQL 8
- Laravel Sanctum (token auth for API)

### Frontend
- Blade templates
- TailwindCSS
- Alpine.js
- Vite

---

## 3) Implemented Features

## Authentication & Roles
- Login / register / logout (Breeze-based auth flow)
- Role field on users table
- Roles:
  - `admin`
  - `manager`
  - `employee`
- Role middleware alias (`role`) added in `bootstrap/app.php`

## Dashboard
- Live metrics:
  - total employees
  - active employees
  - departments count
  - today attendance summary
  - pending leave requests
- Styled dashboard cards with soft premium look

## Employee Management
- Web CRUD:
  - list with search + filters (department/status)
  - create employee
  - edit employee
  - delete employee
  - employee profile page
- API CRUD:
  - `/api/v1/employees` resource endpoints
- Role rules:
  - admin/manager can manage employees
  - admin can assign elevated roles, manager defaults to employee role

## Department Management
- Web CRUD:
  - create, edit, delete, list
- API CRUD:
  - `/api/v1/departments` resource endpoints
- Role rules:
  - admin-only write access

## Attendance
- Web:
  - daily attendance page
  - check-in
  - check-out
  - monthly view table
- API:
  - `POST /api/v1/attendance/check-in`
  - `POST /api/v1/attendance/check-out`
  - `GET /api/v1/attendance/logs`

## Leave Management
- Web:
  - employee leave request form
  - leave list
  - leave detail page
  - admin approve/reject
- API:
  - `GET /api/v1/leaves`
  - `POST /api/v1/leaves`
  - `GET /api/v1/leaves/{id}`
  - `PATCH /api/v1/leaves/{id}` (admin approval/rejection)

## UI/UX
- Brown-only palette (dark/medium/light brown + warm neutrals)
- custom Tailwind color extension
- softened cards, shadows, borders, hover transitions
- improved auth screen styling
- toast notifications for session status
- modal confirmations for destructive deletes
- Inter font usage in layouts

---

## 4) Database Schema (Implemented)

## `users`
- `id`
- `name`
- `email`
- `password`
- `role`
- timestamps + auth defaults

## `departments`
- `id`
- `name` (unique)
- timestamps

## `employees`
- `id`
- `user_id` (FK -> users)
- `department_id` (FK -> departments, nullable)
- `position`
- `phone`
- `address`
- `join_date`
- `status` (`active` / `inactive`)
- timestamps

## `attendances`
- `id`
- `employee_id` (FK -> employees)
- `date`
- `check_in_time`
- `check_out_time`
- `status` (`present` / `absent` / `late`)
- timestamps

## `leaves`
- `id`
- `employee_id` (FK -> employees)
- `leave_type`
- `from_date`
- `to_date`
- `reason`
- `status` (`pending` / `approved` / `rejected`)
- timestamps

---

## 5) Project Structure (Key Files)

- `routes/web.php`: web routes grouped by auth + role access
- `routes/api.php`: `/api/v1` API routes (Sanctum protected where needed)
- `app/Http/Middleware/RoleMiddleware.php`: custom role guard
- `app/Http/Controllers/*`: module controllers (Dashboard, Employee, Department, Attendance, Leave)
- `app/Http/Controllers/Api/*`: API controllers per module
- `app/Models/*`: relationships and fillable/casts
- `resources/views/*`: Blade UI per module
- `resources/css/app.css`: design system utilities/components
- `tailwind.config.js`: custom color theme + font
- `database/seeders/DemoSeeder.php`: demo users/departments/employees/attendance/leaves

---

## 6) Setup Instructions

1. Install dependencies:

```bash
composer install
npm install
```

2. Configure `.env` database values (MySQL):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ems
DB_USERNAME=root
DB_PASSWORD=
```

3. Run migrations + seed:

```bash
php artisan migrate
php artisan db:seed
```

4. Run app:

```bash
php artisan serve
npm run dev
```

For production-like local build:

```bash
npm run build
```

---

## 7) Demo Credentials

Password for all demo users:

```text
password
```

Users:
- Admin: `admin@hrdesk.test`
- Manager: `manager@hrdesk.test`
- Employee: `employee@hrdesk.test`

---

## 8) API Quick Start

## Login and get token

```bash
curl -X POST http://localhost:8000/api/v1/auth/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@hrdesk.test\",\"password\":\"password\",\"device_name\":\"local\"}"
```

## Use token

```bash
curl http://localhost:8000/api/v1/departments ^
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Get current user

```bash
curl http://localhost:8000/api/v1/auth/user ^
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## 9) Current Status for Reviewer / ChatGPT

Use this section to ask ChatGPT: "Based on this implementation, what is missing for production-level completion?"

### Confirmed done
- Auth + role-based access
- Dashboard metrics
- Employee module (web + API)
- Department module (web + API)
- Attendance module (web + API)
- Leave module (web + API)
- Brown-themed UI system
- Seeded demo data

### Potential enhancement candidates
- Add automated tests (feature/API tests are currently minimal)
- Add policy classes for fine-grained authorization (currently middleware/controller checks)
- Add request rate limiting strategy for sensitive API routes
- Add audit logs (who approved leave, who edited employee)
- Add export/reporting (CSV/PDF)
- Add notifications (email/in-app) for leave status updates
- Improve pagination UI consistency across all pages
- Add more robust frontend validation hints and empty states
- Add deployment guide (Nginx/Apache, queue, cache, env hardening)

---

## 10) Notes

- App is intended as a clean, modular portfolio project.
- The code avoids heavy frontend frameworks and stays Blade-first by design.
- Theme intentionally avoids flashy colors and follows neutral brown premium styling.
