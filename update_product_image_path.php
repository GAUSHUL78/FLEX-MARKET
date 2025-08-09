<?php
// Start session
session_start();

// Include functions
require_once 'includes/functions.php';

// Check if user is logged in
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

// Get list of available images in the uploads/products directory
$available_images = [];
$uploads_dir = 'uploads/products/';

if (is_dir($uploads_dir)) {
    $files = scandir($uploads_dir);
    foreach ($files as $file) {
        $file_path = $uploads_dir . $file;
        $file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
        
        // Only include image files
        if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']) && is_file($file_path)) {
            $available_images[] = $file_path;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product Image Path - FlexMarket</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
    <style>
        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .image-option {
            border: 2px solid #ddd;
            border-radius: 4px;
            padding: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .image-option:hover {
            border-color: #3498db;
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .image-option.selected {
            border-color: #27ae60;
            background-color: rgba(39, 174, 96, 0.1);
        }
        
        .image-option img {
            width: 100%;
            height: 100px;
            object-fit: contain;
        }
        
        .image-option .image-name {
            font-size: 0.8rem;
            margin-top: 0.5rem;
            text-align: center;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <header>
        <h1>Update Product Image Path</h1>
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
            <h2>Update Image Path for: <?php echo htmlspecialchars($product['name']); ?></h2>
            
            <div class="product-image-preview">
                <h3>Current Image</h3>
                <?php if (!empty($product['image_path'])): ?>
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <p>Current path: <?php echo htmlspecialchars($product['image_path']); ?></p>
                <?php else: ?>
                    <div class="product-image">
                        <div class="no-image">No Image</div>
                    </div>
                    <p>No image currently assigned</p>
                <?php endif; ?>
            </div>
            
            <div class="update-image-form">
                <h3>Select Existing Image</h3>
                <form action="actions/update_product_image_path.php" method="post">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" id="new_image_path" name="new_image_path" value="">
                    
                    <?php if (empty($available_images)): ?>
                        <p>No images found in the uploads directory. Please upload images first.</p>
                    <?php else: ?>
                        <div class="form-group">
                            <label>Available Images:</label>
                            <div class="image-gallery">
                                <?php foreach ($available_images as $image_path): ?>
                                    <div class="image-option" data-path="<?php echo htmlspecialchars($image_path); ?>" onclick="selectImage(this)">
                                        <img src="<?php echo htmlspecialchars($image_path); ?>" alt="Available Image">
                                        <div class="image-name"><?php echo htmlspecialchars(basename($image_path)); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn" id="submitBtn" disabled>Update Image Path</button>
                            <a href="products.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    <?php endif; ?>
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
    
    <script>
        function selectImage(element) {
            // Remove selected class from all options
            document.querySelectorAll('.image-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            element.classList.add('selected');
            
            // Update hidden input with selected image path
            const imagePath = element.getAttribute('data-path');
            document.getElementById('new_image_path').value = imagePath;
            
            // Enable submit button
            document.getElementById('submitBtn').disabled = false;
        }
    </script>
</body>
</html>