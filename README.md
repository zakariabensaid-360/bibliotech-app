# Bibliotech App

Bibliotech App is an early-stage library management prototype built with PHP and MySQL. It currently contains a basic login form, a dashboard page, a session helper structure, and a relational database schema for managing members, books, categories, and loans.

## Features

- Login form with email and password fields
- Session-based redirect from the login page to the dashboard
- Dashboard placeholder that displays the current session name
- MySQL connection configuration through PDO
- Database schema for:
  - Library members
  - Books
  - Categories
  - Member-to-book loans
  - Book-category relationships

## Technology

- PHP
- PDO with MySQL
- MySQL/MariaDB
- HTML

## Project Status

This repository is a prototype. Authentication is not implemented: submitting the login form currently redirects directly to the dashboard and creates a test session value. Passwords are not stored or validated, and the session utility files are not yet implemented.

The database schema is also an initial design and may need adjustments before production use.

## Requirements

- PHP 8 or newer
- A PHP PDO MySQL extension
- MySQL or MariaDB
- A local web server or PHP's built-in server

## Local Setup

1. Start MySQL and create the database used by the application:

   ```sql
   CREATE DATABASE database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Import the database schema:

   ```bash
   mysql -u root -p database < database/schema.sql
   ```

3. Update `config/db.php` if your MySQL credentials or database name differ:

   ```php
   $dsn = "mysql:host=localhost;dbname=database;charset=utf8mb4";
   $username = "root";
   $password = "";
   ```

4. Start the PHP development server:

   ```bash
   php -S localhost:8000 -t public
   ```

5. Open <http://localhost:8000/login.php>.

Submitting the login form redirects to `dashboard.php`. The current prototype does not validate credentials.

## Database Schema

| Table | Purpose |
| --- | --- |
| `members` | Stores member contact details and registration status |
| `books` | Stores book metadata and the number of available copies |
| `categories` | Defines library categories |
| `ready` | Records a member's relationship to a borrowed book and loan dates |
| `catgbook` | Associates books with categories |

The `ready` table connects `members` and `books` with cascading foreign keys. The `catgbook` table uses the category and book IDs as a composite primary key.

## Project Structure

```text
.
├── config/
│   └── db.php                 # PDO database connection
├── database/
│   └── schema.sql             # Initial MySQL database schema
├── public/
│   ├── dashboard.php          # Prototype dashboard
│   └── login.php              # Prototype login form
├── utilities/
│   ├── redirect.php           # HTTP redirect helper
│   └── session/
│       ├── createSession.php  # Reserved session helper
│       ├── updateSession.php  # Reserved session helper
│       ├── deleteSession.php  # Reserved session helper
│       └── getSession.php     # Reserved session helper
└── README.md
```

## Known Implementation Notes

- `login.php` starts a session and sets `$_SESSION["name"]` to `"test"` for demonstration.
- `dashboard.php` reads and prints `$_SESSION["name"]`.
- The login form does not query `config/db.php`.
- The session helper files are currently empty.
- The schema contains the field names `status_`, `realase_date`, and `categorie_id` as written in `database/schema.sql`.

## Development

PHP syntax can be checked with:

```bash
find . -name "*.php" -print0 | xargs -0 -n1 php -l
```
