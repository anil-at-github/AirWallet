<?php
/**
 * AirWallet Backend Configuration
 * PHP Backend API for AirWallet iOS App
 */

// Load environment variables if available
if (file_exists(__DIR__ . '/.env')) {
    $env = parse_ini_file(__DIR__ . '/.env');
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
    }
}

class Config {
    // Database Configuration
    const DB_HOST = '82.180.143.52';
    const DB_NAME = 'u422404707_flightinfo';
    const DB_USER = 'u422404707_flightusr';
    const DB_PASS = 'F%nZw#7u2OQ5';
    const DB_CHARSET = 'utf8mb4';
    
    // API Keys
    const AERODATABOX_API_KEY = '62c7a59b58mshc472f23021a3db7p130578jsn197f0c119908';
    const AVIATIONSTACK_API_KEY = '4bfcc420107bf904a962793d2d8afc74';
    const OPENAI_API_KEY = ''; // Set via environment or .env file
    
    // Server Configuration
    const HOST = '0.0.0.0';
    const PORT = 8182;
    const DEBUG = true;
    
    // JWT Configuration
    const SECRET_KEY = 'your-secret-key-here-change-in-production';
    const ALGORITHM = 'HS256';
    const ACCESS_TOKEN_EXPIRE_MINUTES = 30;
    
    // CORS Configuration
    const CORS_ORIGINS = ['*'];
    const CORS_METHODS = ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'];
    const CORS_HEADERS = ['Content-Type', 'Authorization'];
    
    // External API URLs
    const AERODATABOX_URL = 'https://aerodatabox.p.rapidapi.com';
    const AVIATIONSTACK_URL = 'http://api.aviationstack.com/v1';
    const OPENAI_URL = 'https://api.openai.com/v1';
    
    // Admin Authentication
    const ADMIN_USERNAME = 'admin';
    const ADMIN_PASSWORD = 'admin123';
}

// Helper function to get environment variable
function getEnv($key, $default = null) {
    return isset($_ENV[$key]) ? $_ENV[$key] : $default;
}

