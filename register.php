<?php
// Start session
session_start();

// Include database connection and functions
require_once 'config/database.php';
require_once 'includes/functions.php';

// Initialize variables
$username = $email = $password = $confirm_password = '';
$errors = [];

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect to products page
    redirect('products.php');
}

// Process registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password']; // Don't sanitize password
    $confirm_password = $_POST['confirm_password']; // Don't sanitize password
    
    // Validate form data
    if (empty($username)) {
        $errors[] = 'Username is required';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $errors[] = 'Username must be between 3 and 50 characters';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!is_valid_email($email)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters';
    }
    
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }
    
    // Check if username or email already exists
    if (empty($errors)) {
        try {
            // Check username
            $stmt = $conn->prepare('SELECT id FROM users WHERE username = :username');
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $errors[] = 'Username already exists';
            }
            
            // Check email
            $stmt = $conn->prepare('SELECT id FROM users WHERE email = :email');
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $errors[] = 'Email already exists';
            }
        } catch (PDOException $e) {
            // Database error
            display_error('Database error', 500, $e->getMessage());
        }
    }
    
    // If no errors, register user
    if (empty($errors)) {
        try {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Prepare SQL statement
            $stmt = $conn->prepare('INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)');
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            $role = 'user'; // Default role for new users
            $stmt->bindParam(':role', $role);
            $stmt->execute();
            
            // Get user ID
            $user_id = $conn->lastInsertId();
            
            // Create session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['user_role'] = $role;
            
            // Redirect to products page
            redirect('products.php');
        } catch (PDOException $e) {
            // Database error
            display_error('Database error', 500, $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FlexMarket</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>FlexMarket</h1>
        <button class="hamburger" id="hamburger-menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="header-right">
            <nav id="main-nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="auth-container">
            <h2>Register</h2>
            
            <?php if (!empty($errors)): ?>
            <div class="error-list">
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <form action="register.php" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn">Register</button>
            </form>
            
            <div class="auth-links">
                <p>Already have an account? <a href="login.php">Login</a></p>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-left">
                <div class="footer-logo">FlexMarket</div>
                <p>A modern, flexible e-commerce platform</p>
            </div>
            <div class="footer-right">
                <div class="footer-links">
                    <a href="index.php">Home</a>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 FlexMarket. All rights reserved.</p>
        </div>
    </footer>
    <script src="js/hamburger.js"></script>
</body>
</html>