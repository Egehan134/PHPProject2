<?php
/**
 * ===============================================
 * Database Connection Configuration
 * Member 4: System & Session Management
 * ===============================================
 * 
 * This file handles all database connection operations
 * using PDO (PHP Data Objects) for secure database access.
 * PDO prevents SQL injection attacks through prepared statements.
 */

// Database Configuration Constants
define('DB_HOST', 'localhost');           // MySQL server address
define('DB_NAME', 'warehouse_inventory'); // Database name
define('DB_USER', 'root');                // MySQL username
define('DB_PASS', '');                    // MySQL password (empty for local development)
define('DB_CHARSET', 'utf8mb4');          // Character set for database

// Global database connection variable
$pdo = null;

/**
 * Function to establish database connection
 * Returns PDO connection object or terminates on error
 */
function getDatabaseConnection() {
    global $pdo;
    
    // If connection already exists, return it
    if ($pdo !== null) {
        return $pdo;
    }
    
    try {
        // Create Data Source Name (DSN) for PDO
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        
        // Create PDO connection with error mode set to exceptions
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Return successful connection
        return $pdo;
        
    } catch (PDOException $e) {
        // Handle connection error
        die("Database connection failed: " . $e->getMessage());
    }
}

// Get connection on page load
$pdo = getDatabaseConnection();
?>
