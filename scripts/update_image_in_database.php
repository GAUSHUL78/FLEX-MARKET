<?php
/**
 * Direct Database Image Update Script
 * 
 * This script allows you to directly update a product's image path in the database
 * without going through the web interface. This is useful for batch updates or
 * when you need to quickly change image paths.
 * Only accessible to admin users.
 * 
 * Usage: 
 * 1. Edit the $updates array below with product IDs and new image paths
 * 2. Run this script from the command line: php scripts/update_image_in_database.php
 * 3. Or access it via browser: http://localhost/php/scripts/update_image_in_database.php
 */

// Start session if not already started
session_start();

// Include database connection and functions
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is admin, redirect if not
require_admin();

// Define the updates you want to make
// Format: [product_id => 'new/image/path.jpg']
$updates = [
    // Example: Update product with ID 1 to use the furniture.svg image
    // 1 => 'uploads/products/furniture.svg',
    
    // Example: Update product with ID 2 to use the smartphone.svg image
    // 2 => 'uploads/products/smartphone.svg',
    
    // Add your updates here
];

// Track results
$results = [];

// Process each update
foreach ($updates as $product_id => $new_image_path) {
    try {
        // Verify the product exists
        $check_query = "SELECT name FROM products WHERE id = :id";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bindParam(':id', $product_id);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() === 0) {
            $results[] = "Error: Product with ID {$product_id} not found.";
            continue;
        }
        
        $product_name = $check_stmt->fetch(PDO::FETCH_ASSOC)['name'];
        
        // Verify the image file exists (if it's a local path)
        if (strpos($new_image_path, 'http') !== 0 && !file_exists('../' . $new_image_path)) {
            $results[] = "Error: Image file '../{$new_image_path}' for product '{$product_name}' (ID: {$product_id}) does not exist.";
            continue;
        }
        
        // Update the product's image path
        $update_query = "UPDATE products SET image_path = :image_path, updated_at = NOW() WHERE id = :id";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bindParam(':image_path', $new_image_path);
        $update_stmt->bindParam(':id', $product_id);
        
        if ($update_stmt->execute()) {
            $results[] = "Success: Updated image for '{$product_name}' (ID: {$product_id}) to '{$new_image_path}'.";
        } else {
            $results[] = "Error: Failed to update image for '{$product_name}' (ID: {$product_id}).";
        }
    } catch (PDOException $e) {
        $results[] = "Error: Database error for product ID {$product_id}: " . $e->getMessage();
    }
}

// Display results
echo "<h1>Image Path Update Results</h1>";

if (empty($updates)) {
    echo "<p>No updates were specified. Edit this script to add updates to the \$updates array.</p>";
    echo "<p>Example:</p>";
    echo "<pre>\$updates = [
    1 => 'uploads/products/furniture.svg',
    2 => 'uploads/products/smartphone.svg'
];</pre>";
} else {
    echo "<ul>";
    foreach ($results as $result) {
        echo "<li>{$result}</li>";
    }
    echo "</ul>";
}

echo "<p><a href='../products.php'>Back to Products</a></p>";
?>