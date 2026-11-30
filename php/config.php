<?php
/**
 * Application Configuration
 * Medical Store Management System
 */

// Prevent direct script access if needed
if (!defined('APP_INIT')) {
    define('APP_INIT', true);
}

// Database Credentials
define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_USER', 'root');
// Set your MySQL password below (if your XAMPP root user has a password)
define('DB_PASS', 'rahul143');
define('DB_NAME', 'medical_store');

// Application Settings
define('APP_NAME', 'MedStore ERP');
define('APP_VERSION', '2.0.0');
define('CURRENCY_SYMBOL', '₹');
define('TAX_PERCENTAGE', 5.00); // Default GST / Tax %

// Base URL configuration
define('BASE_URL', '/MedicalStoreManagement/');

// Session timeout (in seconds - 2 hours)
define('SESSION_LIFETIME', 7200);

// Initialize Session securely if not already started
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
    session_start();
}
