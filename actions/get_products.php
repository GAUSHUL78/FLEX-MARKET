<?php
/**
 * Get Products Action
 * 
 * This script retrieves products from the database and returns them as JSON
 * for AJAX requests from the frontend.
 * Requires user to be logged in to access products.
 */

// Start session if not already started
session_start();

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Return error if not logged in
    echo json_encode([
        'error' => true,
        'message' => 'Authentication required. Please log in to view products.'
    ]);
    exit;
}

// Include database connection
require_once '../config/database.php';

try {
    // Prepare SQL statement to fetch products
    $query = "SELECT id, name, price, description, image_path FROM products ORDER BY id DESC";
    $stmt = $conn->prepare($query);
    
    // Execute the query
    $stmt->execute();
    
    // Fetch all products as associative array
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Return products as JSON
    echo json_encode($products);
} catch (PDOException $e) {
    // Return error as JSON
    echo json_encode([
        'error' => true,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
    
    // Log the error (in a production environment)
    // error_log("Database Error in get_products.php: " . $e->getMessage());
}
?>