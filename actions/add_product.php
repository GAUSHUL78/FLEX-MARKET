<?php
/**
 * Add Product Action
 * 
 * This script handles the form submission for adding a new product to the database.
 * Includes image upload functionality.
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
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $price = isset($_POST['price']) ? filter_var($_POST['price'], FILTER_VALIDATE_FLOAT) : 0;
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $image_path = null; // Default to null if no image is uploaded
    
    // Validate required fields
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Product name is required";
    }
    
    if ($price === false || $price <= 0) {
        $errors[] = "Valid price is required";
    }
    
    if (empty($description)) {
        $errors[] = "Product description is required";
    }
    
    // Handle image upload if a file was submitted
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        // Validate file type
        $file_info = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($file_info, $_FILES['product_image']['tmp_name']);
        finfo_close($file_info);
        
        if (!in_array($mime_type, $allowed_types)) {
            $errors[] = "Invalid file type. Allowed types: JPEG, PNG, GIF, WEBP";
        }
        
        // Validate file size
        if ($_FILES['product_image']['size'] > $max_size) {
            $errors[] = "File size exceeds the maximum limit of 2MB";
        }
        
        // If no errors, process the image upload
        if (empty($errors)) {
            // Create uploads directory if it doesn't exist
            $upload_dir = '../uploads/products/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // Generate a unique filename
            $file_extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('product_') . '.' . $file_extension;
            $upload_path = $upload_dir . $filename;
            
            // Move the uploaded file
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $upload_path)) {
                $image_path = 'uploads/products/' . $filename; // Store relative path in database
            } else {
                $errors[] = "Failed to upload image. Please try again.";
            }
        }
    }
    
    // If no errors, proceed with database insertion
    if (empty($errors)) {
        try {
            // Prepare SQL statement with image_path
            $query = "INSERT INTO products (name, price, description, image_path, created_at) VALUES (:name, :price, :description, :image_path, NOW())";
            $stmt = $conn->prepare($query);
            
            // Bind parameters
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':image_path', $image_path);
            
            // Execute the statement
            if ($stmt->execute()) {
                // Redirect back to products page with success message
                header("Location: ../products.php?status=success&message=" . urlencode("Product added successfully"));
                exit;
            } else {
                // Redirect back with error
                header("Location: ../products.php?status=error&message=" . urlencode("Failed to add product"));
                exit;
            }
        } catch (PDOException $e) {
            // Log the error (in a production environment)
            // error_log("Database Error: " . $e->getMessage());
            
            // Redirect back with error
            header("Location: ../products.php?status=error&message=" . urlencode("Database error: " . $e->getMessage()));
            exit;
        }
    } else {
        // Redirect back with validation errors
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