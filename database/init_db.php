<?php
/**
 * Database Initialization Script
 * 
 * This script initializes the database by executing the SQL commands in setup.sql.
 * Run this script once to set up your database structure and sample data.
 */

// Database credentials (should match config/database.php)
$host = 'localhost';      // Database host
$username = 'root';       // Database username
$password = '';           // Database password

try {
    // Connect to MySQL server without selecting a database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Database Initialization</h2>";
    
    // Read the SQL files
    $setup_sql = file_get_contents(__DIR__ . '/setup.sql');
    $role_sql = file_get_contents(__DIR__ . '/add_role_to_users.sql');
    
    // Execute multi-query SQL commands
    $pdo->exec($setup_sql);
    $pdo->exec($role_sql);
    
    // Execute the init_users.php script to ensure users table is properly set up
    require_once __DIR__ . '/init_users.php';
    
    echo "<div style='color: green; margin: 20px 0;'>Database setup completed successfully!</div>";
    echo "<div>The following operations were performed:</div>";
    echo "<ul>";
    echo "<li>Created database 'flexmarket' (if it didn't exist)</li>";
    echo "<li>Created 'products' table</li>";
    echo "<li>Created 'contacts' table</li>";
    echo "<li>Created 'users' table with role column</li>";
    echo "<li>Created admin user</li>";
    echo "<li>Inserted sample product data</li>";
    echo "</ul>";
    
    echo "<div style='margin-top: 10px;'><strong>Admin Login:</strong> username: admin, password: Admin@123</div>";
    
    echo "<div style='margin-top: 20px;'><a href='../index.php'>Go to Homepage</a></div>";
    
} catch (PDOException $e) {
    // Display error message
    echo "<div style='color: red; margin: 20px 0;'>Database setup failed: " . $e->getMessage() . "</div>";
    echo "<h3>Troubleshooting:</h3>";
    echo "<ul>";
    echo "<li>Make sure your MySQL server is running</li>";
    echo "<li>Verify that the username and password are correct</li>";
    echo "<li>Check if you have sufficient privileges to create databases</li>";
    echo "</ul>";
}
?>