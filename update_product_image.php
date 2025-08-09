<?php
// Start session
session_start();

// Include functions
require_once 'includes/functions.php';

// Check if user is admin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if user is admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: products.php?status=error&message=" . urlencode("You do not have permission to perform this action"));
    exit;
}

// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: products.php?status=error&message=" . urlencode("Product ID is required"));
    exit;
}

$product_id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
if ($product_id === false || $product_id <= 0) {
    header("Location: products.php?status=error&message=" . urlencode("Invalid product ID"));
    exit;
}

// Include database connection
require_once 'config/database.php';

// Fetch product details
try {
    $query = "SELECT * FROM products WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $product_id);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        header("Location: products.php?status=error&message=" . urlencode("Product not found"));
        exit;
    }
    
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    header("Location: products.php?status=error&message=" . urlencode("Database error: " . $e->getMessage()));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product Image - FlexMarket</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>
    <header>
        <h1>Update Product Image</h1>
        <div class="header-right">
            <nav>
                <ul>
                    <li><a href="products.php">Back to Products</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
            <div class="user-menu">
                <span class="welcome-message">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
            </div>
        </div>
    </header>

    <main>
        <section class="page-content">
            <h2>Update Image for: <?php echo htmlspecialchars($product['name']); ?></h2>
            
            <div class="product-image-preview">
                <h3>Current Image</h3>
                <?php if (!empty($product['image_path'])): ?>
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                <?php else: ?>
                    <div class="product-image">
                        <div class="no-image">No Image</div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="update-image-form">
                <h3>Upload New Image</h3>
                <form action="actions/update_product_image.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" name="old_image_path" value="<?php echo htmlspecialchars($product['image_path']); ?>">
                    
                    <div class="form-group">
                        <label for="product_image">Select New Image:</label>
                        <input type="file" id="product_image" name="product_image" accept="image/*" required>
                        <small>Recommended size: 500x500 pixels. Max file size: 2MB.</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn">Update Image</button>
                        <a href="products.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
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
                    <a href="products.php">Products</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 PHP MySQL Project. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>