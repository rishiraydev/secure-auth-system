<?php
/**
 * Application Configuration File (EXAMPLE)
 * 
 * Edit the variables below to match your environment settings.
 * Rename this file to config.php before running the application.
 */

// Database Settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');

// SMTP Settings (PHPMailer)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587); // 587 for TLS, 465 for SSL
define('SMTP_USER', 'your_email@gmail.com');
define('SMTP_PASS', 'your_app_password'); // Use Gmail App Password, not regular password
define('SMTP_SECURE', 'tls'); // 'tls' or 'ssl'
define('EMAIL_FROM', 'your_email@gmail.com');
define('EMAIL_FROM_NAME', 'Secure Auth System');

// Application Settings
define('APP_URL', 'http://localhost/email_verification'); // No trailing slash
define('APP_NAME', 'Secure Auth');
define('OTP_EXPIRY_MINUTES', 10);

// Error Reporting (Set to 0 for Production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
