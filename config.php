<?php

/**
 * Configuration file for the application
 * Contains database settings and application constants
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'login');

// Application Settings
define('APP_NAME', 'Hasna Digital Services');
define('APP_URL', 'http://localhost');
define('DEBUG_MODE', false);

// Session Settings
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('SESSION_SECURE', isset($_SERVER['HTTPS']));
define('SESSION_HTTPONLY', true);

// Password Requirements
define('MIN_PASSWORD_LENGTH', 6);
define('MIN_USERNAME_LENGTH', 3);
define('MAX_USERNAME_LENGTH', 50);

// File Upload Settings (for future use)
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Error Reporting (disable in production)
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
}

?>
