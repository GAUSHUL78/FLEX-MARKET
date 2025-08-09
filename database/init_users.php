<?php
/**
 * Database Initialization Script for Users Table
 * 
 * This script initializes the users table in the database.
 * It should be run after the main init_db.php script.
 */

// Include database connection
require_once __DIR__ . '/../config/database.php';

try {
    // Create users table if it doesn't exist
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $conn->exec($sql);
    
    // Check if admin user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = 'admin'");
    $stmt->execute();
    
    // If admin user doesn't exist, create it
    if ($stmt->rowCount() == 0) {
        // Create admin user
        $username = 'admin';
        $email = 'admin@example.com';
        $password = password_hash('Admin@123', PASSWORD_DEFAULT); // Default password: Admin@123
        
        $role = 'admin';
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':role', $role);
        $stmt->execute();
        
        echo "Admin user created successfully!\n";
    } else {
        echo "Admin user already exists.\n";
    }
    
    echo "Users table initialized successfully!\n";
    
} catch (PDOException $e) {
    echo "Error initializing users table: " . $e->getMessage() . "\n";
}
?>