# HR Desk (Employee Management System)

Portfolio-grade internal HR tool built with Laravel.

## Stack

- Laravel 13
- MySQL
- Blade + TailwindCSS + Alpine.js
- REST API (`/api/v1/...`)
- Laravel Sanctum (token auth)

## Demo accounts

Password for all demo users: `password`

- Admin: `admin@hrdesk.test`
- Manager: `manager@hrdesk.test`
- Employee: `employee@hrdesk.test`

## Setup

1. Install dependencies:

```bash
composer install
npm install
```

2. Configure `.env` database credentials (MySQL).

3. Run migrations + seed demo data:

```bash
php artisan migrate
php artisan db:seed
```

4. Build assets and run the app:

```bash
npm run build
php artisan serve
```

## Modules

- Auth + roles (admin, manager, employee)
- Dashboard metrics
- Departments (admin only)
- Employees (admin/manager)
- Attendance (check-in/check-out + monthly view)
- Leave requests (employee requests, admin approves/rejects)

## API quick start

Login to get a token:

```bash
curl -X POST http://localhost:8000/api/v1/auth/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@hrdesk.test\",\"password\":\"password\",\"device_name\":\"local\"}"
```

Use the returned token:

```bash
curl http://localhost:8000/api/v1/departments ^
  -H "Authorization: Bearer YOUR_TOKEN"
```
