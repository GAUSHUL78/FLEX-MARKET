<?php
// Start session
session_start();

// Include database connection and functions
require_once 'config/database.php';
require_once 'includes/functions.php';

// Initialize variables
$username = $password = '';
$errors = [];

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect to products page
    redirect('products.php');
}

// Process login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password']; // Don't sanitize password
    
    // Validate form data
    if (empty($username)) {
        $errors[] = 'Username is required';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    }
    
    // If no errors, attempt to log in
    if (empty($errors)) {
        try {
            // Prepare SQL statement
            $stmt = $conn->prepare('SELECT id, username, password, role FROM users WHERE username = :username');
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            // Check if user exists
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch();
                
                // Verify password
                if (password_verify($password, $user['password'])) {
                    // Password is correct, create session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    // Redirect to products page
                    redirect('products.php');
                } else {
                    // Password is incorrect
                    $errors[] = 'Invalid username or password';
                }
            } else {
                // User does not exist
                $errors[] = 'Invalid username or password';
            }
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
    <title>Login - FlexMarket</title>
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
            <h2>Login</h2>
            
            <?php if (!empty($errors)): ?>
            <div class="error-list">
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <form action="login.php" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn">Login</button>
            </form>
            
            <div class="auth-links">
                <p>Don't have an account? <a href="register.php">Register</a></p>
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