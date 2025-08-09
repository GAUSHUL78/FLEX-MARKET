<?php
// Start session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - FlexMarket</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .user-menu {
            margin-top: 1rem;
            text-align: center;
        }
        
        .user-menu span {
            color: #fff;
            margin-right: 1rem;
        }
        
        .error-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .error-code {
            font-size: 5rem;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 1rem;
        }
        
        .error-message {
            font-size: 1.5rem;
            color: #2c3e50;
            margin-bottom: 2rem;
        }
        
        .error-details {
            background-color: #f9f9f9;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 2rem;
            text-align: left;
        }
        
        .back-button {
            display: inline-block;
            background-color: #3498db;
            color: #fff;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .back-button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <header>
        <h1>Error Page</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="user-menu">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
        </div>
        <?php endif; ?>
    </header>

    <main>
        <div class="error-container">
            <?php
            // Get error parameters from URL
            $error_code = isset($_GET['code']) ? intval($_GET['code']) : 404;
            $error_message = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : 'Page not found';
            
            // Set default messages based on error code
            switch ($error_code) {
                case 400:
                    $default_message = 'Bad Request';
                    break;
                case 401:
                    $default_message = 'Unauthorized';
                    break;
                case 403:
                    $default_message = 'Forbidden';
                    break;
                case 404:
                    $default_message = 'Page Not Found';
                    break;
                case 500:
                    $default_message = 'Internal Server Error';
                    break;
                case 503:
                    $default_message = 'Service Unavailable';
                    break;
                default:
                    $default_message = 'An Error Occurred';
            }
            
            // Use default message if none provided
            if ($error_message == 'Page not found' && $error_code != 404) {
                $error_message = $default_message;
            }
            ?>
            
            <div class="error-code"><?php echo $error_code; ?></div>
            <div class="error-message"><?php echo $error_message; ?></div>
            
            <?php if (isset($_GET['details']) && !empty($_GET['details'])): ?>
            <div class="error-details">
                <h3>Error Details:</h3>
                <p><?php echo htmlspecialchars($_GET['details']); ?></p>
            </div>
            <?php endif; ?>
            
            <a href="index.php" class="back-button">Back to Homepage</a>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> FlexMarket</p>
    </footer>
</body>
</html>