# Employee Records Portal

Employee Records Portal is a Laravel-based employee management application. It provides authentication, role-based dashboard behavior, employee record management, department data, and profile management.

Admins can view the full employee table, search and sort records, register new employees, edit employee details, and delete employee records. Employee users can log in and view their own employee record.

## Demo Video

Watch the project demo video [here](https://youtu.be/fX4rUO2UMOY).

## Features

- User authentication powered by Laravel Breeze
- Admin and employee roles
- Employee dashboard with searchable and sortable employee records
- Employee create, edit, and delete flows for admin users
- Employee self-view for non-admin users
- Department assignment for employees
- Profile management
- Employee fields for personal, employment, salary, status, and phone details
- Seed data for departments, admin login, employee logins, and sample employees

## Tech Stack

- PHP 8.2+
- Laravel 11
- Laravel Breeze
- Blade templates
- Tailwind CSS
- Alpine.js
- Vite
- Composer
- npm

## Requirements

Install these before running the project:

- PHP 8.2 or newer
- Composer
- Node.js and npm
- A database supported by Laravel, such as MySQL or MariaDB

This project is located in a Laragon-style web directory, so MySQL or MariaDB through Laragon is a good local option.

## Setup

Install PHP dependencies:

```bash
composer install
```

Install JavaScript dependencies:

```bash
npm install
```

Configure the environment:

1. Use the existing `.env` file, or create one if it is missing.
2. Set the database values in `.env`, including `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.
3. Make sure the configured database exists.

Minimum local database configuration example:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_records_portal
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Generate an application key if the project does not already have one:

```bash
php artisan key:generate
```

Run the migrations and seeders:

```bash
php artisan migrate --seed
```

To reset the database and reload all seed data:

```bash
php artisan migrate:fresh --seed
```

## Run the Project

Start the full local development stack with:

```bash
composer run dev
```

This runs the Laravel server, queue listener, log tailing, and Vite dev server together.

You can also run the backend and frontend separately:

```bash
php artisan serve
```

```bash
npm run dev
```

Open the app at:

```text
http://127.0.0.1:8000
```

## Seeded Logins

After running `php artisan migrate --seed`, these accounts are available:

| Role     | Email             | Password |
| -------- | ----------------- | -------- |
| Admin    | admin@example.com | password |
| Employee | tom@example.com   | password |
| Employee | sam@example.com   | password |

New employees created by an admin are also given a linked user account with the default password `password`.

## Main Routes

- `/` - login page
- `/dashboard` - employee dashboard
- `/add` - employee registration form for admins
- `/edit/{employee}` - employee edit form for admins
- `/profile` - authenticated user profile page

## Useful Commands

Run the test suite:

```bash
php artisan test
```

Build frontend assets:

```bash
npm run build
```

Clear cached framework data:

```bash
php artisan optimize:clear
```
