# Complete Student CRUD System

Web Development II — Chapter 8 Mini Project.

## Requirements
- PHP 8.0+ with PDO MySQL enabled
- MySQL or MariaDB (XAMPP is suitable)

## Setup
1. Copy this folder into XAMPP's `htdocs` directory.
2. Start Apache and MySQL.
3. Import `database.sql` through phpMyAdmin.
4. Open `http://localhost/chapter-8-student-system/`.
5. The local XAMPP defaults are localhost, root, and an empty password. For other environments set DB_HOST, DB_NAME, DB_USER and DB_PASS in the server environment. Do not commit real credentials.

## Features
Create, list, view, edit, delete, search by name/email, responsive table, validation, prepared statements, output escaping, POST redirects, CSRF protection and separate repository.

## Manual checks
- Submit valid data and confirm success.
- Submit a blank required field or invalid email and confirm rejection.
- Submit the same email twice and confirm a friendly error.
- Search, view, edit and delete a record. Test an invalid ID and a missing record.

Educational local project; authentication and deployment hardening are not included.
