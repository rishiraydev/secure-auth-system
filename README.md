# Secure User Authentication System (Plug-and-Play)

A production-ready, secure User Authentication System using PHP, MySQL, and Tailwind CSS. Designed for commercial resale, featuring a modern minimalist UI, integrated OTP verification via PHPMailer, and robust security practices.

## Features

- **Modern UI**: Clean, responsive interface built with Tailwind CSS, featuring glassmorphism elements and smooth micro-animations.
- **OTP Verification**: Integrated email verification via PHPMailer (6-digit OTP).
- **Secure Authentication**: Uses Password Hashing (`password_hash`), Prepared Statements (PDO) to prevent SQL Injection, and robust session management.
- **Forgot Password Flow**: Secure password reset mechanism using OTP verification.
- **Plug-and-Play Configuration**: A single `config.php` file manages all database and SMTP settings.
- **Form Validation**: Client-side and robust server-side validation.
- **Toast Notifications**: Built-in Toastr.js for elegant pop-up alerts.

## Requirements

- PHP 7.4 or higher
- MySQL / MariaDB
- Composer (for installing dependencies)

## Installation Guide

1. **Upload Files**: Extract the provided source code to your web server (`htdocs`, `www`, or public directory).
2. **Setup Database**: 
   - Create a new MySQL database (e.g., `auth_system`).
   - Import the provided `database.sql` file into your newly created database.
3. **Install Dependencies**:
   - Open your terminal or command prompt.
   - Navigate to the project root directory.
   - Run the command: `composer install` (If you haven't, you need to run `composer require phpmailer/phpmailer` to fetch PHPMailer).
4. **Configure Settings**:
   - Open `config.php` in the root folder.
   - Update the **Database Settings** (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
   - Update the **SMTP Settings** for PHPMailer to enable email sending. E.g., for Gmail, use `smtp.gmail.com` and an App Password.
   - Update `APP_URL` to point to your live site or local server path.

## Folder Structure

- `classes/` (If applicable) / `includes/` - Contains core logic (`db.php`, `functions.php`), and UI partials (`header.php`, `footer.php`).
- `config.php` - Main configuration file.
- `database.sql` - Database schema dump.
- `login.php`, `register.php`, `forgot-password.php`, `reset-password.php` - Auth Flows.
- `verify.php` - OTP input screen.
- `index.php` - Secured Dashboard.

## Notes on Security

- All user inputs are sanitized against XSS.
- All database queries use PDO prepared statements to protect against SQL injections.
- Sessions are strictly managed and verified on each protected page.
