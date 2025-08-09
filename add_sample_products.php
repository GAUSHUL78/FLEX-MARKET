<?php
/**
 * Add Sample Products Script
 * 
 * This script adds sample products with SVG images to the database
 * Only accessible to admin users.
 */

// Start session if not already started
session_start();

// Include database connection and functions
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is admin, redirect if not
require_admin();

// Sample products data
$products = [
    [
        'name' => 'Modern Wooden Sofa',
        'price' => 599.99,
        'description' => 'Elegant wooden sofa with comfortable cushions. Perfect for your living room.',
        'image_path' => 'uploads/products/furniture.svg'
    ],
    [
        'name' => 'Premium Smartphone',
        'price' => 899.99,
        'description' => 'Latest model smartphone with high-resolution display and powerful processor.',
        'image_path' => 'uploads/products/smartphone.svg'
    ],
    [
        'name' => 'Classic Blue T-Shirt',
        'price' => 29.99,
        'description' => 'Comfortable cotton t-shirt in classic blue. Available in multiple sizes.',
        'image_path' => 'uploads/products/tshirt.svg'
    ],
    [
        'name' => 'Luxury Gold Watch',
        'price' => 299.99,
        'description' => 'Elegant gold-plated watch with leather strap. Perfect for formal occasions.',
        'image_path' => 'uploads/products/watch.svg'
    ],
    [
        'name' => 'Designer Leather Bag',
        'price' => 149.99,
        'description' => 'Stylish leather bag with multiple compartments. Ideal for everyday use.',
        'image_path' => 'uploads/products/bag.svg'
    ]
];

// Insert products into database
$success_count = 0;
$error_messages = [];

try {
    // Prepare SQL statement
    $query = "INSERT INTO products (name, price, description, image_path, created_at) VALUES (:name, :price, :description, :image_path, NOW())";
    $stmt = $conn->prepare($query);
    
    // Insert each product
    foreach ($products as $product) {
        // Bind parameters
        $stmt->bindParam(':name', $product['name']);
        $stmt->bindParam(':price', $product['price']);
        $stmt->bindParam(':description', $product['description']);
        $stmt->bindParam(':image_path', $product['image_path']);
        
        // Execute the statement
        if ($stmt->execute()) {
            $success_count++;
        } else {
            $error_messages[] = "Failed to add product: {$product['name']}";
        }
    }
    
    echo "<h2>Sample Products Added</h2>";
    echo "<p>Successfully added {$success_count} out of " . count($products) . " products.</p>";
    
    if (!empty($error_messages)) {
        echo "<h3>Errors:</h3>";
        echo "<ul>";
        foreach ($error_messages as $error) {
            echo "<li>{$error}</li>";
        }
        echo "</ul>";
    }
    
    echo "<p><a href='products.php'>View Products</a></p>";
    
} catch (PDOException $e) {
    echo "<h2>Database Error</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p><a href='products.php'>Back to Products</a></p>";
}
?>