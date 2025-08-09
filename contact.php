<?php
// Start session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - FlexMarket</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <header>
        <h1>Contact Us</h1>
        <button class="hamburger" id="hamburger-menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="header-right">
            <nav id="main-nav">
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
                <span class="welcome-message">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
            </div>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <section class="page-content">
            <h2>Get in Touch</h2>
            
            <div class="contact-container">
                <div class="contact-form">
                    <h3>Send us a message</h3>
                    <form id="contactForm" action="actions/submit_contact.php" method="post">
                        <div class="form-group">
                            <label for="name">Your Name:</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address:</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subject:</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message:</label>
                            <textarea id="message" name="message" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn">Send Message</button>
                    </form>
                    <div id="formStatus"></div>
                </div>
                
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <p><strong>Address:</strong> 123 PHP Street, Web City</p>
                    <p><strong>Email:</strong> info@phpproject.com</p>
                    <p><strong>Phone:</strong> (123) 456-7890</p>
                    <p><strong>Hours:</strong> Monday - Friday: 9am - 5pm</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-left">
                <div class="footer-logo">PHP MySQL Project</div>
                <p>A simple demonstration of PHP and MySQL integration</p>
            </div>
            <div class="footer-right">
                <div class="footer-links">
                    <a href="index.php">Home</a>
                    <a href="products.php">Products</a>
                    <a href="contact.php">Contact</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="logout.php">Logout</a>
                    <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 PHP MySQL Project. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/contact.js"></script>
    <script src="js/hamburger.js"></script>
</body>
</html>