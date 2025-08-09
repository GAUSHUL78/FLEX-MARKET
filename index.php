<?php
// Start session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlexMarket</title>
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

        /* Landing page specific styles */
        .landing-hero {
            background: linear-gradient(rgba(52, 152, 219, 0.8), rgba(41, 128, 185, 0.9));
            color: #fff;
            padding: 5rem 2rem;
            text-align: center;
            margin-bottom: 3rem;
        }

        .landing-hero h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: #fff;
        }

        .landing-hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 2rem;
            color: rgba(255, 255, 255, 0.9);
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .cta-btn {
            padding: 0.8rem 2rem;
            border-radius: 30px;
            font-weight: bold;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .primary-btn {
            background-color: #fff;
            color: #3498db;
            border: 2px solid #fff;
        }

        .primary-btn:hover {
            background-color: transparent;
            color: #fff;
        }

        .secondary-btn {
            background-color: transparent;
            color: #fff;
            border: 2px solid #fff;
        }

        .secondary-btn:hover {
            background-color: #fff;
            color: #3498db;
        }

        .features-section {
            padding: 3rem 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .feature-card {
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: #3498db;
            margin-bottom: 1rem;
        }

        .about-section {
            background-color: #f9f9f9;
            padding: 4rem 2rem;
            text-align: center;
            margin: 3rem 0;
        }

        .about-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .contact-section {
            background-color: #fff;
            padding: 3rem 2rem;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 3rem;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #3498db;
            color: #fff;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background-color: #2980b9;
            transform: translateY(-3px);
        }
    </style>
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
                    <li><a href="#features">Features</a></li>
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
        <section class="landing-hero">
            <h2>Welcome to FlexMarket</h2>
            <p>A modern, flexible e-commerce platform for all your marketplace needs.</p>
            <div class="cta-buttons">
                <?php if (isset($_SESSION['user_id'])): ?>
                <a href="products.php" class="cta-btn primary-btn">View Products</a>
                <?php else: ?>
                <a href="login.php" class="cta-btn primary-btn">Login to View Products</a>
                <?php endif; ?>
                <a href="#about" class="cta-btn secondary-btn">Learn More</a>
            </div>
        </section>

        <section id="features" class="features-section">
            <div class="container">
                <h2 class="section-title">Key Features</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">🔒</div>
                        <h3>Secure Authentication</h3>
                        <p>User registration and login system with secure password hashing and session management.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🗃️</div>
                        <h3>Database Integration</h3>
                        <p>Seamless MySQL database integration for storing and retrieving product information.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📱</div>
                        <h3>Responsive Design</h3>
                        <p>Modern, mobile-friendly interface that works on all devices and screen sizes.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="about-section">
            <div class="about-content">
                <h2 class="section-title">About FlexMarket</h2>
                <p>FlexMarket is a modern e-commerce platform built with PHP and MySQL. It showcases a complete marketplace solution with user authentication, product management, and contact functionality.</p>
                <p>The platform implements modern design patterns, secure coding practices, and responsive design principles to create a robust and user-friendly shopping experience.</p>
                <p>Whether you're a small business owner looking for an online presence or a developer exploring e-commerce solutions, FlexMarket provides a flexible foundation for your marketplace needs.</p>
            </div>
        </section>

        <section id="contact" class="contact-section">
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <p><strong>Email:</strong> <a href="mailto:info@flexmarket.com">info@flexmarket.com</a></p>
                    <p><strong>Phone:</strong> (123) 456-7890</p>
                    <p><strong>Address:</strong> 123 Web Development St, Coding City</p>
                    <div class="social-links">
                        <a href="#" class="social-link">FB</a>
                        <a href="#" class="social-link">TW</a>
                        <a href="#" class="social-link">IG</a>
                        <a href="#" class="social-link">LI</a>
                    </div>
                </div>
                <div class="contact-form">
                    <h3>Send us a message</h3>
                    <form id="contactForm" action="actions/submit_contact.php" method="post">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" required></textarea>
                        </div>
                        <button type="submit" class="btn">Send Message</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Product section removed - only available after login -->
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
                    <a href="#features">Features</a>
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
            <p>&copy; 2025 FlexMarket. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script src="js/hamburger.js"></script>
</body>
</html>