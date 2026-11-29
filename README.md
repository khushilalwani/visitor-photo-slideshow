# Visitor Photo Slideshow

A PHP and MySQL application for visitors to upload photos and have approved photos displayed in a continuous slideshow on a TV or computer.

## Features
- Visitor upload form with name and email.
- Returning visitors are matched by email address.
- Multiple JPG, PNG and WEBP uploads (maximum 10 photos per submission; 5 MB each).
- Public-display consent is recorded for each uploaded photo.
- Uploaded photos start as `pending`.
- Administrator can approve, reject, hide or show photos.
- Display page rotates approved photos every 5 seconds.
- Uses prepared statements, password hashing, session-based admin authentication and CSRF tokens.

## Technology
- PHP 8.1+ (PDO, Fileinfo, GD/image metadata support)
- MySQL 8+ or compatible MariaDB
- HTML, CSS, JavaScript
- XAMPP for local development

## Setup with XAMPP
1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Copy this complete folder into `C:\xampp\htdocs\visitor_photo_slideshow`.
4. Open `http://localhost/phpmyadmin`.
5. Select **Import**, choose `database.sql`, and run it.
6. Open `config.php`. The defaults match a typical local XAMPP installation (`root` with an empty password). Change them if your MySQL credentials differ.
7. Make sure the `uploads` folder exists and is writable by the web server.
8. Visit `http://localhost/visitor_photo_slideshow/`.
9. Create the first admin at `http://localhost/visitor_photo_slideshow/admin/setup_admin.php`.
10. After creating the administrator, delete `admin/setup_admin.php` from the project folder.
11. Log in at `http://localhost/visitor_photo_slideshow/admin/login.php`.
12. Approve uploaded photos in the dashboard.
13. Open `http://localhost/visitor_photo_slideshow/display.php` on the TV/computer. Use browser full-screen mode (F11).

## Configuration
The application reads these environment variables if set: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`. Local development defaults are in `config.php`. See `.env.example` for placeholders. PHP does not automatically load `.env` files; configure environment variables in Apache/PHP or edit `config.php`.

## Upload limits
PHP's `upload_max_filesize` and `post_max_size` must permit the selected uploads. For the defaults in this app, set `upload_max_filesize = 5M` and `post_max_size = 55M` in `php.ini`, then restart Apache. `max_file_uploads` should be at least 10.

## Important deployment notes
- Do not use the default XAMPP database credentials on a public server.
- Use HTTPS in production.
- Store uploads outside the public web root or serve them through an access-controlled endpoint in a production deployment.
- Add rate limiting, malware scanning, backups and a clear photo-removal contact process before public production use.
- Do not commit real passwords, private keys or personal visitor data.

## Repository
Push the project to a **public GitHub repository**. Add your actual repository URL and live demo URL here after publishing.

## Main routes
- `index.php`: visitor upload form
- `upload.php`: validates and saves photos
- `display.php`: public slideshow
- `admin/login.php`: administrator login
- `admin/dashboard.php`: moderation dashboard
