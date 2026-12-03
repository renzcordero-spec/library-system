# LibraFlow — Library Management System

A Laravel-based library management application developed
for WEBDEV3 — Web Framework Laravel Development.

## Project Description

LibraFlow helps administrators and librarians manage
books, categories, library members, borrowing transactions,
returns, overdue fines, and library reports.

## Features

- Administrator and librarian authentication
- Librarian account registration and management
- Password reset and profile management
- Book management
- Category management
- Library member management
- Borrowing and returning books
- Automatic inventory tracking
- Overdue fines
- Search and pagination
- Open Library ISBN lookup
- Library reports and analytics
- Role-based access control

## Technologies

- Laravel 12
- PHP 8.2 or higher
- Blade Templates
- HTML, CSS and JavaScript
- SQLite or MySQL
- Composer
- Git and GitHub
- Open Library API

## Installation

1. Clone or download the repository.
2. Open the project folder in Visual Studio Code.
3. Install PHP dependencies:

   composer install

4. Create the environment configuration on Windows:

   copy .env.example .env

5. Generate the application key:

   php artisan key:generate

6. Configure the database in .env.

   For SQLite, create database/database.sqlite
   and use DB_CONNECTION=sqlite.

7. Configure LIBRARY_ADMIN_NAME, LIBRARY_ADMIN_EMAIL
   and LIBRARY_ADMIN_PASSWORD in .env.
   Use a private password of at least 12 characters.

8. Run database migrations:

   php artisan migrate

9. Create the administrator and default categories:

   php artisan db:seed

10. Start the development server:

    php artisan serve

11. Open http://127.0.0.1:8000 in your browser.

## User Roles

Administrator:
- Manage librarians and user accounts
- Manage categories
- Access library reports
- Manage books, members and borrowings

Librarian:
- Manage books and library members
- Process borrowing and returning transactions
- Manage personal profile

## Custom Artisan Command

Generate a library summary:

    php artisan library:report

## Optional Demonstration Data

Set LIBRARY_DEMO_ENABLED=true in the local .env file.

    php artisan config:clear
    php artisan db:seed --class=DemoSeeder

Disable demonstration seeding afterward.

## External API

Open Library provides book information through ISBN lookup.
The public API does not require an API key.

## Testing

    php artisan test

## Security

- Password hashing
- CSRF protection
- Form Request validation
- Authentication middleware
- Administrator middleware
- Laravel authorization policies
- Eloquent ORM
- Environment-based configuration

Never commit real credentials or private database files.

## Academic Information

School: Trimex Colleges
College: College of Computer Studies
Course: WEBDEV3
Instructor: Alfred Paldez

Developers: [Insert group member names]
