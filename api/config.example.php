<?php
// Database Configuration Example
// Copy this file to config.php and update with your credentials

// For local development
define('DB_HOST', 'localhost');
define('DB_NAME', 'reactecom');
define('DB_USER', 'root');
define('DB_PASS', '');

// For production (shared hosting) - Update these:
// define('DB_HOST', 'localhost'); // Usually localhost on shared hosting
// define('DB_NAME', 'your_database_name');
// define('DB_USER', 'your_database_user');
// define('DB_PASS', 'your_database_password');

// Base URL Configuration
// For local development
define('BASE_URL', 'http://localhost/reactecom');

// For production - Update with your domain:
// define('BASE_URL', 'https://yourdomain.com');
// Or use relative path:
// define('BASE_URL', '');

// API Base URL
define('API_BASE_URL', BASE_URL . '/api');

// Uploads directory
define('UPLOADS_DIR', __DIR__ . '/uploads/');
define('UPLOADS_URL', API_BASE_URL . '/uploads/');

// Debug mode (set to false in production)
define('DEBUG', false);
?>

