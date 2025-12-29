<?php
/**
 * Bootstrap Application
 * Loads environment variables and initializes autoloader
 */

// Set error reporting based on environment
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Define base paths
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('CACHE_PATH', STORAGE_PATH . '/cache');
define('LOG_PATH', STORAGE_PATH . '/logs');

// Ensure storage directories exist
$dirs = [STORAGE_PATH, CACHE_PATH, LOG_PATH, STORAGE_PATH . '/invoices', STORAGE_PATH . '/uploads'];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Load Composer autoloader
require_once BASE_PATH . '/vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(BASE_PATH);
$dotenv->load();

// Set timezone
date_default_timezone_set('Asia/Dhaka');

// Set error handling in production
if ($_ENV['APP_ENV'] === 'production') {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_secure', $_ENV['SESSION_SECURE'] ?? '1');
    ini_set('session.use_strict_mode', '1');
    session_name('travely_session');
    session_start();
}
