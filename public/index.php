<?php
/**
 * Travely.com.bd - Lightweight Travel Booking Platform
 * Entry point for all requests
 */

// Load environment
require_once __DIR__ . '/../app/bootstrap.php';

// Initialize application
$app = new App\Core\Application();

// Run the application
$app->run();
