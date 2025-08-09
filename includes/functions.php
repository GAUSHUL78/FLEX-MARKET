<?php
/**
 * Common Functions
 * 
 * This file contains utility functions that can be used throughout the project.
 */

/**
 * Sanitize user input to prevent XSS attacks
 * 
 * @param string $data The input data to sanitize
 * @return string The sanitized data
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email address
 * 
 * @param string $email The email address to validate
 * @return bool True if valid, false otherwise
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Generate a random string
 * 
 * @param int $length The length of the random string
 * @return string The generated random string
 */
function generate_random_string($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $random_string = '';
    
    for ($i = 0; $i < $length; $i++) {
        $random_string .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $random_string;
}

/**
 * Format price with currency symbol
 * 
 * @param float $price The price to format
 * @param string $currency The currency symbol (default: $)
 * @return string The formatted price
 */
function format_price($price, $currency = '$') {
    return $currency . number_format($price, 2);
}

/**
 * Redirect to another page
 * 
 * @param string $url The URL to redirect to
 * @param int $status_code The HTTP status code (default: 302)
 * @return void
 */
function redirect($url, $status_code = 302) {
    header('Location: ' . $url, true, $status_code);
    exit;
}

/**
 * Display error message and redirect to error page
 * 
 * @param string $message The error message
 * @param int $code The HTTP error code (default: 500)
 * @param string $details Additional error details (optional)
 * @return void
 */
function display_error($message, $code = 500, $details = '') {
    $url = 'error.php?code=' . urlencode($code) . '&message=' . urlencode($message);
    
    if (!empty($details)) {
        $url .= '&details=' . urlencode($details);
    }
    
    redirect($url);
}

/**
 * Check if the user is logged in
 * 
 * @return bool True if logged in, false otherwise
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if the current user is an admin
 * 
 * @return bool True if admin, false otherwise
 */
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Check if the user has permission to perform admin actions
 * If not, redirect to products page with error message
 * 
 * @return void
 */
function require_admin() {
    if (!is_logged_in()) {
        redirect('login.php');
    }
    
    if (!is_admin()) {
        redirect('products.php?status=error&message=' . urlencode('You do not have permission to perform this action'));
    }
}

/**
 * Truncate text to a specified length
 * 
 * @param string $text The text to truncate
 * @param int $length The maximum length
 * @param string $append The string to append if truncated (default: ...)
 * @return string The truncated text
 */
function truncate_text($text, $length = 100, $append = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    
    $text = substr($text, 0, $length);
    $text = substr($text, 0, strrpos($text, ' '));
    
    return $text . $append;
}

/**
 * Format date in a human-readable way
 * 
 * @param string $date The date string
 * @param string $format The date format (default: 'F j, Y')
 * @return string The formatted date
 */
function format_date($date, $format = 'F j, Y') {
    $timestamp = strtotime($date);
    return date($format, $timestamp);
}
?>