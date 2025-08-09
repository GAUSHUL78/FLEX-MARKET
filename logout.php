<?php
// Start session
session_start();

// Include functions
require_once 'includes/functions.php';

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to login page
redirect('login.php');
?>