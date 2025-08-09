<?php
/**
 * Database Configuration File
 * 
 * This file contains the database connection settings and establishes
 * a PDO connection to the MySQL database.
 */

// Database credentials
$host = 'localhost';      // Database host (usually localhost)
$db_name = 'flexmarket'; // Database name
$username = 'root';       // Database username (default: root)
$password = '';           // Database password (default: empty for XAMPP/WAMP)

// Set DSN (Data Source Name)
$dsn = "mysql:host={$host};dbname={$db_name};charset=utf8";

// Set PDO options
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,           // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,      // Return associative arrays
    PDO::ATTR_EMULATE_PREPARES => false,                   // Use real prepared statements
];

try {
    // Create a new PDO instance
    $conn = new PDO($dsn, $username, $password, $options);
    
    // Connection successful
    // echo "Database connection established successfully.";
} catch (PDOException $e) {
    // Connection failed
    die("Connection failed: " . $e->getMessage());
}
?>