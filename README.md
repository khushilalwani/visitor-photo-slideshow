# Visitor Photo Slideshow

A PHP and MySQL web application that allows visitors to upload photos and displays administrator-approved photos in a continuous slideshow on a TV or computer.

## Features

- Visitor photo submission form with name and email.
- Returning visitors are identified using their email address.
- Multiple JPG, PNG and WEBP photo uploads.
- Maximum 10 photos per submission, with a 5 MB limit per photo.
- Public-display consent is recorded for uploaded photos.
- Newly uploaded photos are assigned a `pending` status.
- Administrator can approve, reject, hide and show photos.
- Approved photos are displayed in an automatic slideshow every 5 seconds.
- Prepared SQL statements for database operations.
- Password hashing and session-based administrator authentication.
- CSRF token protection for supported form actions.

## Technology Stack

- **Backend:** PHP 8.1+
- **Database:** MySQL 8+ or compatible MariaDB
- **Frontend:** HTML, CSS and JavaScript
- **Database connection:** PDO
- **Local development environment:** XAMPP

## Project Structure

```text
visitor_photo_slideshow/
│
├── admin/
│   ├── dashboard.php
│   ├── login.php
│   ├── logout.php
│   └── photo_action.php
│
├── assets/
│   ├── slideshow.js
│   └── style.css
│
├── includes/
│   └── functions.php
│
├── tests/
│   └── MANUAL_TEST_PLAN.md
│
├── uploads/
│   └── .gitkeep
│
├── .env.example
├── .gitignore
├── AI_LOG.md
├── ARCHITECTURE.md
├── ASSUMPTIONS.md
├── database.sql
├── config.php
├── display.php
├── index.php
└── upload.php
```

## Setup with XAMPP

### 1. Install and start XAMPP

1. Install XAMPP.
2. Open the XAMPP Control Panel.
3. Start **Apache** and **MySQL**.

### 2. Copy the project

Copy the complete project folder into:

```text
C:\xampp\htdocs\photoslideshow\visitor_photo_slideshow
```

### 3. Create the database

1. Open `http://localhost/phpmyadmin`.
2. Create a database named:

```text
### 3. Create the database

1. Open `http://localhost/phpmyadmin`.
2. Select the **Import** tab.
3. Choose the project's `database.sql` file.
4. Click **Import** or **Go**.

The SQL file automatically creates and selects a database named `visitor_slideshow` and creates the required tables.

### 4. Configure the database connection

Open `config.php` and make sure the database name matches:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'visitor_slideshow');
define('DB_USER', 'root');
define('DB_PASS', '');
```

Change the credentials if your local MySQL configuration is different.

Keep `config.php` private and do not upload it to GitHub.```

3. Select the database.
4. Click **Import**.
5. Choose the project's `database.sql` file.
6. Click **Import** or **Go** to execute the SQL file.

### 4. Configure the database connection

Open `config.php` and check these settings:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'photoslideshow_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

Change the values if your local MySQL credentials are different.

Keep your actual `config.php` private. Do not upload it to GitHub.

### 5. Check the uploads folder

Make sure the `uploads` folder exists and is writable by the web server.

### 6. Open the application

Visitor upload page:

```text
http://localhost/photoslideshow/visitor_photo_slideshow/
```

Administrator login:

```text
http://localhost/photoslideshow/visitor_photo_slideshow/admin/login.php
```

Slideshow display:

```text
http://localhost/photoslideshow/visitor_photo_slideshow/display.php
```

**Administrator account:** An administrator account must exist in the database before logging in. The administrator password must be stored as a secure password hash. Do not publish administrator credentials in this repository.

After logging in, use the administrator dashboard to review and approve submitted photos.

## Configuration

The application database connection is configured in `config.php` using the following constants:

- `DB_HOST` – MySQL server hostname.
- `DB_NAME` – Database name.
- `DB_USER` – Database username.
- `DB_PASS` – Database password.

The `.env.example` file contains configuration placeholders for reference. The current application does not automatically load `.env` files.

Do not commit real database credentials, passwords or other secrets.

## Upload Limits

The PHP configuration must allow the application's upload requirements.

In `php.ini`, check the following settings:

```ini
upload_max_filesize = 5M
post_max_size = 55M
max_file_uploads = 10
```

Restart Apache after changing `php.ini`.

## Important Deployment Notes

- Use secure database credentials on a public server.
- Enable HTTPS for production.
- Protect uploaded visitor photos and personal information.
- Use appropriate file permissions for the uploads directory.
- Consider rate limiting, malware scanning, regular backups and a photo-removal process before public production use.
- Never publish passwords, private keys or personal visitor data.

## Repository

GitHub repository:

https://github.com/khushilalwani/visitor-photo-slideshow

Live demo: Deployment in progress.

## Main Application Files

| File | Purpose |
|---|---|
| `index.php` | Visitor photo submission form |
| `upload.php` | Validates and saves uploaded photos |
| `display.php` | Displays the approved photo slideshow |
| `admin/login.php` | Administrator login |
| `admin/dashboard.php` | Administrator moderation dashboard |
| `admin/photo_action.php` | Handles photo moderation actions |
| `database.sql` | Database structure |
| `includes/functions.php` | Common application functions |

## Documentation

- `ARCHITECTURE.md` – Application architecture and database design.
- `ASSUMPTIONS.md` – Project assumptions and decisions.
- `AI_LOG.md` – AI assistance log and corrections.
- `tests/MANUAL_TEST_PLAN.md` – Manual application testing plan.