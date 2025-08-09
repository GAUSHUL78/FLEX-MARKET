<?php
// Start session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - FlexMarket</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>
    <header>
        <h1>Products</h1>
        <button class="hamburger" id="hamburger-menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="header-right">
            <nav id="main-nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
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
            <h2>Our Products</h2>
            
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="auth-required">
                    <p>Please <a href="login.php">login</a> or <a href="register.php">register</a> to view our products.</p>
                </div>
            <?php else: ?>
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <div class="add-product-button">
                <button id="toggleAddProductForm" class="btn">Add New Item</button>
                <a href="update_product_descriptions.php" class="btn btn-secondary">Update Missing Descriptions</a>
            </div>
            <?php else: ?>
            <div class="user-message">
                <p>Welcome to our product catalog. Only administrators can add or modify products.</p>
            </div>
            <?php endif; ?>
            <div class="products-list">
                <?php
                // Include database connection
                require_once 'config/database.php';
                
                // Query to fetch products
                $query = "SELECT * FROM products ORDER BY id DESC";
                $stmt = $conn->prepare($query);
                $stmt->execute();
                
                if ($stmt->rowCount() > 0) {
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<div class="product-card">';
                        
                        // Display product image if available
                        if (!empty($row['image_path'])) {
                            echo '<div class="product-image"><img src="' . htmlspecialchars($row['image_path']) . '" alt="' . htmlspecialchars($row['name']) . '"></div>';
                        } else {
                            echo '<div class="product-image"><div class="no-image">No Image</div></div>';
                        }
                        
                        echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                        echo '<p class="price">$' . htmlspecialchars($row['price']) . '</p>';
                        echo '<p class="description">' . htmlspecialchars($row['description']) . '</p>';
                        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
                            echo '<div class="product-actions">';
                            echo '<a href="update_product_image.php?id=' . $row['id'] . '" class="btn btn-small">Upload New</a>';
                            echo '<a href="update_product_image_path.php?id=' . $row['id'] . '" class="btn btn-small btn-secondary">Use Existing</a>';
                            echo '</div>';
                        }
                        echo '</div>';
                    }
                } else {
                    echo '<p class="no-products">No products found in the database.</p>';
                }
                ?>
            </div>
            
            <div class="add-product-form" id="addProductForm" style="display: none;">
                <h3>Add New Product</h3>
                <form action="actions/add_product.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Product Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Price:</label>
                        <input type="number" id="price" name="price" step="0.01" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="product_image">Product Image:</label>
                        <input type="file" id="product_image" name="product_image" accept="image/*">
                        <small>Recommended size: 500x500 pixels. Max file size: 2MB.</small>
                    </div>
                    
                    <button type="submit" class="btn">Add Product</button>
                </form>
            </div>
            <?php endif; ?>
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
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="logout.php">Logout</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 PHP MySQL Project. All rights reserved.</p>
        </div>
    </footer>
    <script src="js/hamburger.js"></script>
</body>
</html>