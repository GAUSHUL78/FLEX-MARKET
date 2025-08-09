<?php
/**
 * Update Product Image Path Action
 * 
 * This script updates the image path for an existing product in the database
 * without requiring a new file upload. This is useful when you want to
 * point a product to an existing image file.
 * Only accessible to admin users.
 */

// Start session if not already started
session_start();

// Include database connection and functions
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is admin, redirect if not
require_admin();

// Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input data
    $product_id = isset($_POST['product_id']) ? filter_var($_POST['product_id'], FILTER_VALIDATE_INT) : 0;
    $new_image_path = isset($_POST['new_image_path']) ? trim($_POST['new_image_path']) : '';
    
    // Validate required fields
    $errors = [];
    
    if ($product_id <= 0) {
        $errors[] = "Invalid product ID";
    }
    
    if (empty($new_image_path)) {
        $errors[] = "New image path is required";
    }
    
    // Validate that the image file exists
    if (!file_exists('../' . $new_image_path)) {
        $errors[] = "The specified image file does not exist: {$new_image_path}";
    }
    
    // If no errors, proceed with database update
    if (empty($errors)) {
        try {
            // Update the product's image path in the database
            $query = "UPDATE products SET image_path = :image_path, updated_at = NOW() WHERE id = :id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':image_path', $new_image_path);
            $stmt->bindParam(':id', $product_id);
            
            if ($stmt->execute()) {
                // Redirect back to products page with success message
                header("Location: ../products.php?status=success&message=" . urlencode("Product image path updated successfully"));
                exit;
            } else {
                $errors[] = "Failed to update product image path in database";
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
    
    // If there are errors, redirect back with error messages
    if (!empty($errors)) {
        $error_string = implode(", ", $errors);
        header("Location: ../products.php?status=error&message=" . urlencode($error_string));
        exit;
    }
} else {
    // Not a POST request, redirect to products page
    header("Location: ../products.php");
    exit;
}
?>