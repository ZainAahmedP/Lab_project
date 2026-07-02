# ZainLibrary Management System

A PHP/MySQL library management web project built for a lab assignment.

## Features

### Admin
- Login
- Add books
- Edit books
- Delete books
- Issue book to student
- Return book with fine calculation
- View registered students

### Student
- Login
- Search books
- View issued books

### Database Tables
- `users`
- `students`
- `books`
- `issued_books`

## Setup Instructions

### XAMPP
1. Copy the `zainstore` folder into `C:\xampp\htdocs\zainstore`.
2. Start Apache and MySQL from the XAMPP control panel.
3. Open `http://localhost/zainstore/setup.php` (or `http://localhost/php-project/zainstore/setup.php` if your folder is inside `php-project`) to create the database and tables automatically.
4. If you prefer phpMyAdmin, import `zainstore.sql` instead.
5. Open `http://localhost/zainstore/` (or `http://localhost/php-project/zainstore/` if using the `php-project` folder).

### Login credentials
- Admin: `admin@zainlibrary.com` / `admin123`
- Student: `student@zainlibrary.com` / `student123`

## Project Overview

This system covers:
- authentication and role-based access
- CRUD operations for library books
- book issue/return workflow
- search functionality
- MySQL relationships between users, students, books, and issued records

## Notes
- Update `db.php` if your MySQL username/password differ.
- Keep the project in XAMPP `htdocs` for local testing.
