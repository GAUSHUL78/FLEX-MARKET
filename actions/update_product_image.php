<?php
/**
 * Update Product Image Action
 * 
 * This script handles updating the image for an existing product.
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
    $old_image_path = isset($_POST['old_image_path']) ? trim($_POST['old_image_path']) : '';
    
    // Validate required fields
    $errors = [];
    
    if ($product_id <= 0) {
        $errors[] = "Invalid product ID";
    }
    
    // Handle image upload if a file was submitted
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        // Validate file type
        $file_info = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($file_info, $_FILES['product_image']['tmp_name']);
        finfo_close($file_info);
        
        if (!in_array($mime_type, $allowed_types)) {
            $errors[] = "Invalid file type. Allowed types: JPEG, PNG, GIF, WEBP, SVG";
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
                $new_image_path = 'uploads/products/' . $filename; // Store relative path in database
                
                // Delete the old image file if it exists
                if (!empty($old_image_path) && file_exists('../' . $old_image_path)) {
                    unlink('../' . $old_image_path);
                }
                
                // Update the database with the new image path
                try {
                    $query = "UPDATE products SET image_path = :image_path, updated_at = NOW() WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':image_path', $new_image_path);
                    $stmt->bindParam(':id', $product_id);
                    
                    if ($stmt->execute()) {
                        // Redirect back to products page with success message
                        header("Location: ../products.php?status=success&message=" . urlencode("Product image updated successfully"));
                        exit;
                    } else {
                        $errors[] = "Failed to update product image in database";
                    }
                } catch (PDOException $e) {
                    $errors[] = "Database error: " . $e->getMessage();
                }
            } else {
                $errors[] = "Failed to upload image. Please try again.";
            }
        }
    } else {
        $errors[] = "No image file uploaded or upload error occurred";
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