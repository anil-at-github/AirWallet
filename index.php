<?php
/**
 * AirWallet Backend API
 * Main entry point for PHP backend
 */

// Enable error reporting in debug mode
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors to users
ini_set('log_errors', 1);

// Set timezone
date_default_timezone_set('UTC');

// Load configuration
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/utils/response.php';
require_once __DIR__ . '/utils/logger.php';
require_once __DIR__ . '/utils/cors.php';

// Start session for admin auth
session_start();

// Handle request
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace('/backend_php', '', $uri); // Remove base path if needed

// Load route handlers
$routes = [
    // Admin routes
    '/admin/login' => 'api/admin/login.php',
    '/admin/logout' => 'api/admin/logout.php',
    '/admin/users/all' => 'api/admin/users.php',
    '/admin/flights/all' => 'api/admin/flights.php',
    '/admin/hotels/all' => 'api/admin/hotels.php',
    '/admin/services/all' => 'api/admin/services.php',
    '/admin/logs' => 'api/admin/logs.php',
    '/admin/error-codes' => 'api/admin/error-codes.php',
    
    // User routes
    '/users' => 'api/users.php',
    '/users/' => 'api/users.php',
    
    // Flight routes
    '/flights' => 'api/flights.php',
    '/flights/' => 'api/flights.php',
    
    // Hotel routes
    '/hotels' => 'api/hotels.php',
    '/hotels/' => 'api/hotels.php',
    
    // Travel Companion routes
    '/companions' => 'api/companions.php',
    '/companions/' => 'api/companions.php',
    
    // Loyalty Program routes
    '/loyalty-programs' => 'api/loyalty.php',
    '/loyalty-programs/' => 'api/loyalty.php',
    
    // Document routes
    '/documents' => 'api/documents.php',
    '/documents/' => 'api/documents.php',
    
    // Achievement routes
    '/achievements' => 'api/achievements.php',
    '/achievements/' => 'api/achievements.php',
    
    // Other Services routes
    '/services' => 'api/services.php',
    '/services/' => 'api/services.php',
    
    // Airport/Airline routes
    '/airports/search' => 'api/airports.php',
    '/airlines/search' => 'api/airlines.php',
    
    // Weather routes
    '/weather/forecast' => 'api/weather.php',
    
    // Flight performance routes
    '/flights/{id}/performance' => 'api/flight_performance.php',
    '/flights/{id}/status' => 'api/flight_status.php',
    
    // Sync route
    '/sync' => 'api/sync.php',
];

// Route matching
$handler = null;
foreach ($routes as $route => $file) {
    $pattern = '#^' . preg_replace('/\{[^}]+\}/', '[^/]+', $route) . '$#';
    if (preg_match($pattern, $uri)) {
        $handler = __DIR__ . '/' . $file;
        break;
    }
}

if ($handler && file_exists($handler)) {
    require_once $handler;
} else {
    Response::error('Endpoint not found', 404, 'NOT_FOUND');
}

