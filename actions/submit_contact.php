<?php
/**
 * Submit Contact Form Action
 * 
 * This script handles the contact form submission and stores the message in the database.
 * It returns a JSON response for AJAX requests.
 */

// Set content type to JSON
header('Content-Type: application/json');

// Include database connection
require_once '../config/database.php';

// Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : 'Contact Form Submission'; // Default subject if not provided
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Validate required fields
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email) || $email === false) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    }
    
    // If no errors, proceed with database insertion
    if (empty($errors)) {
        try {
            // Prepare SQL statement
            $query = "INSERT INTO contacts (name, email, subject, message, created_at) VALUES (:name, :email, :subject, :message, NOW())";
            $stmt = $conn->prepare($query);
            
            // Bind parameters
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':subject', $subject);
            $stmt->bindParam(':message', $message);
            
            // Execute the statement
            if ($stmt->execute()) {
                // Return success response
                echo json_encode([
                    'success' => true,
                    'message' => 'Your message has been sent successfully. We will get back to you soon!'
                ]);
            } else {
                // Return error response
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to send your message. Please try again.'
                ]);
            }
        } catch (PDOException $e) {
            // Log the error (in a production environment)
            // error_log("Database Error in submit_contact.php: " . $e->getMessage());
            
            // Return error response
            echo json_encode([
                'success' => false,
                'message' => 'Database error occurred. Please try again later.'
            ]);
        }
    } else {
        // Return validation errors
        echo json_encode([
            'success' => false,
            'message' => implode(", ", $errors)
        ]);
    }
} else {
    // Not a POST request
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>