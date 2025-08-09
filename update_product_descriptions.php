<?php
/**
 * Update Product Descriptions Script
 * 
 * This script updates descriptions for products that have no description or no image
 * Only accessible to admin users.
 */

// Start session if not already started
session_start();

// Include database connection and functions
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is admin, redirect if not
require_admin();

// Sample descriptions for different product types
$product_descriptions = [
    // Electronics
    'smartphone' => 'High-performance smartphone with advanced camera system, long battery life, and sleek design. Features the latest processor technology for smooth multitasking and gaming. Includes fast charging capability and expandable storage options.',
    'phone' => 'Feature-rich phone with excellent call quality and reliable performance. Includes essential apps and a user-friendly interface for seamless communication.',
    'laptop' => 'Powerful laptop with high-resolution display, fast processor, and ample storage. Perfect for work, entertainment, and creative projects. Features long battery life and premium build quality.',
    'computer' => 'High-performance computer system with advanced processing capabilities and expandable storage options. Ideal for professional work, gaming, and multimedia applications.',
    'headphones' => 'Premium quality headphones with noise cancellation technology, comfortable ear cushions, and exceptional sound clarity. Ideal for music lovers and professionals. Features durable construction and ergonomic design.',
    'tablet' => 'Versatile tablet with vibrant display, responsive touch screen, and long battery life. Great for browsing, reading, and media consumption. Includes front and rear cameras for video calls and photography.',
    'watch' => 'Elegant smartwatch with health monitoring features, customizable watch faces, and seamless smartphone connectivity. Combines style with advanced technology. Water-resistant design suitable for active lifestyles.',
    'camera' => 'High-resolution camera with advanced image processing, multiple shooting modes, and excellent low-light performance. Perfect for capturing special moments with professional quality.',
    'tv' => 'Ultra HD television with vibrant color reproduction, smart features, and immersive sound. Transforms your living room into a premium entertainment center.',
    'speaker' => 'Powerful speaker system with rich, room-filling sound and wireless connectivity options. Perfect for home entertainment and social gatherings.',
    
    // Clothing
    'shirt' => 'Premium quality shirt made from soft, breathable fabric. Features a modern fit and stylish design suitable for casual and semi-formal occasions. Available in multiple sizes and colors.',
    't-shirt' => 'Comfortable cotton t-shirt with a classic fit. Available in multiple sizes and perfect for everyday wear. Features durable stitching and color-fast fabric that maintains its appearance after multiple washes.',
    'jeans' => 'Durable denim jeans with perfect fit and classic styling. Made from high-quality materials for long-lasting comfort and wear. Features reinforced stitching at stress points for extended durability.',
    'dress' => 'Elegant dress with flattering silhouette and premium fabric. Perfect for special occasions and formal events. Features thoughtful details and expert tailoring for a sophisticated look.',
    'jacket' => 'Stylish and warm jacket with quality stitching and comfortable lining. Ideal for cool weather and casual outings. Includes practical pockets and adjustable features for a perfect fit.',
    'shoes' => 'Comfortable and stylish shoes crafted from quality materials. Designed for all-day wear with cushioned insoles and durable outsoles. Perfect balance of fashion and functionality.',
    'hat' => 'Fashionable hat that provides style and protection from the elements. Features quality materials and comfortable fit for extended wear.',
    'scarf' => 'Soft and versatile scarf made from premium fabrics. Adds a touch of elegance to any outfit while providing warmth and comfort during cooler weather.',
    'gloves' => 'Well-crafted gloves that combine style with functionality. Provides warmth and protection while maintaining dexterity for everyday tasks.',
    
    // Furniture
    'sofa' => 'Comfortable and stylish sofa with premium upholstery and solid wood frame. Perfect centerpiece for your living room. Features ergonomic design for optimal relaxation and durable construction for years of use.',
    'chair' => 'Ergonomic chair designed for maximum comfort and support. Features adjustable height and premium materials. Perfect for home office or dining spaces with its versatile design and sturdy construction.',
    'table' => 'Elegant table crafted from high-quality materials. Combines functionality with sophisticated design for any room. Features stable construction and timeless aesthetic that complements various interior styles.',
    'bed' => 'Luxurious bed frame with solid construction and elegant design. Provides excellent support for a restful night\'s sleep. Includes thoughtful details and quality craftsmanship for long-lasting durability.',
    'cabinet' => 'Spacious cabinet with multiple compartments for efficient storage. Crafted from durable materials with attention to detail. Features smooth-operating doors and drawers with ample space for organization.',
    'desk' => 'Functional desk with spacious work surface and smart storage solutions. Combines ergonomic design with aesthetic appeal for a productive workspace.',
    'bookshelf' => 'Versatile bookshelf with adjustable shelving and sturdy construction. Perfect for displaying books, collectibles, and decorative items in any room.',
    'wardrobe' => 'Spacious wardrobe with thoughtful organization features for clothing and accessories. Combines practical storage with elegant design to enhance your bedroom.',
    
    // Accessories
    'bag' => 'Stylish and functional bag with multiple compartments and durable construction. Perfect for daily use and travel. Features comfortable carrying options and secure closures for peace of mind.',
    'wallet' => 'Premium leather wallet with multiple card slots and secure closure. Combines classic design with practical functionality. Slim profile fits comfortably in pocket while providing ample storage.',
    'belt' => 'High-quality leather belt with durable buckle. Adds a perfect finishing touch to any outfit. Features precision craftsmanship and timeless design for versatile wear.',
    'sunglasses' => 'Stylish sunglasses with UV protection and comfortable fit. Combines fashion with essential eye protection. Features durable frame and premium lenses for clear vision and lasting performance.',
    'jewelry' => 'Elegant jewelry piece crafted with attention to detail. Adds a touch of sophistication to any outfit. Features quality materials and timeless design for everyday wear or special occasions.',
    'watch' => 'Precision timepiece that combines functionality with elegant design. Features reliable movement and quality materials for years of dependable use.',
    'scarf' => 'Versatile scarf crafted from premium fabrics. Adds style and warmth to any outfit with its luxurious feel and attractive design.',
    'hat' => 'Stylish hat that provides protection from the elements while enhancing your outfit. Features quality construction and comfortable fit.',
    
    // Home & Kitchen
    'kettle' => 'Efficient electric kettle with rapid boiling technology and automatic shut-off safety feature. Perfect for quick preparation of hot beverages and instant foods.',
    'blender' => 'Powerful blender with multiple speed settings and durable blades. Perfect for smoothies, soups, and food preparation with consistent results every time.',
    'toaster' => 'Reliable toaster with adjustable browning control and wide slots. Delivers perfect toast, bagels, and pastries with consistent results every time.',
    'pan' => 'Premium non-stick pan with even heat distribution and ergonomic handle. Makes cooking and cleanup easy while delivering excellent culinary results.',
    'pot' => 'Durable cooking pot with excellent heat retention and comfortable handles. Perfect for soups, stews, pasta, and more with its versatile design.',
    'knife' => 'Precision-crafted knife with sharp edge and ergonomic handle. Essential kitchen tool for efficient food preparation with comfort and control.',
    'plate' => 'Elegant dinnerware with durable construction and timeless design. Perfect for everyday meals and special occasions with its versatile style.',
    'cup' => 'Quality drinking vessel with comfortable grip and durable construction. Perfect for hot or cold beverages with its versatile design.',
    
    // Default
    'default' => 'High-quality product designed with attention to detail and customer satisfaction in mind. Made from premium materials for durability and performance. Features thoughtful design elements that enhance functionality while maintaining aesthetic appeal.'
];

// Function to find the best matching description based on product name
function findBestDescription($product_name, $descriptions) {
    $product_name = strtolower($product_name);
    $words = explode(' ', $product_name);
    $best_match = null;
    $best_match_score = 0;
    
    // First try to find exact matches in the product name
    foreach ($descriptions as $key => $description) {
        if (strpos($product_name, $key) !== false) {
            // Calculate how significant the match is (longer matches are better)
            $match_score = strlen($key);
            if ($match_score > $best_match_score) {
                $best_match = $description;
                $best_match_score = $match_score;
            }
        }
    }
    
    // If we found a match, return it
    if ($best_match !== null) {
        return $best_match;
    }
    
    // If no direct match, try to match individual words
    foreach ($words as $word) {
        if (strlen($word) < 3) continue; // Skip very short words
        
        foreach ($descriptions as $key => $description) {
            // Check if the word is similar to any key
            similar_text($word, $key, $percent);
            if ($percent > 80) { // 80% similarity threshold
                return $description;
            }
        }
    }
    
    // If still no match, try to determine category based on common words
    $categories = [
        'electronics' => ['device', 'electronic', 'digital', 'tech', 'gadget', 'wireless', 'smart'],
        'clothing' => ['wear', 'apparel', 'fashion', 'outfit', 'garment', 'cloth'],
        'furniture' => ['furnishing', 'decor', 'home', 'living', 'room', 'house'],
        'accessories' => ['accessory', 'style', 'fashion', 'personal'],
        'kitchen' => ['kitchen', 'cook', 'food', 'meal', 'dining']
    ];
    
    foreach ($categories as $category => $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($product_name, $keyword) !== false) {
                // Return a relevant description from this category if possible
                foreach ($descriptions as $key => $description) {
                    if (in_array($key, array_keys($descriptions)) && 
                        (strpos($key, $category) !== false || 
                         strpos($category, $key) !== false)) {
                        return $description;
                    }
                }
            }
        }
    }
    
    // If all else fails, return the default description
    return $descriptions['default'];
}

try {
    // Add basic styling for the page
    echo "<!DOCTYPE html>\n<html lang='en'>\n<head>\n<meta charset='UTF-8'>\n<meta name='viewport' content='width=device-width, initial-scale=1.0'>\n<title>Update Product Descriptions - FlexMarket</title>\n<link rel='stylesheet' href='css/style.css'>\n</head>\n<body>\n<header>\n<h1>Update Product Descriptions</h1>\n<button class='hamburger' id='hamburger-menu'>\n<span></span>\n<span></span>\n<span></span>\n</button>\n<div class='header-right'>\n<nav id='main-nav'>\n<ul>\n<li><a href='index.php'>Home</a></li>\n<li><a href='products.php'>Products</a></li>\n</ul>\n</nav>\n</div>\n</header>\n<main>\n<section class='page-content'>";
    
    // Find products with empty descriptions
    $query = "SELECT id, name, description FROM products WHERE description IS NULL OR description = '' OR LENGTH(description) < 50";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $empty_description_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Update products with empty descriptions
    $description_updates = 0;
    $updated_products = [];
    
    if (count($empty_description_products) > 0) {
        $update_query = "UPDATE products SET description = :description WHERE id = :id";
        $update_stmt = $conn->prepare($update_query);
        
        foreach ($empty_description_products as $product) {
            $new_description = findBestDescription($product['name'], $product_descriptions);
            
            $update_stmt->bindParam(':description', $new_description);
            $update_stmt->bindParam(':id', $product['id']);
            
            if ($update_stmt->execute()) {
                $description_updates++;
                $updated_products[] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'old_description' => $product['description'],
                    'new_description' => $new_description
                ];
            }
        }
    }
    
    // Output results with better styling
    echo "<h2>Product Description Updates</h2>";
    
    if ($description_updates > 0) {
        echo "<div class='alert alert-success'>";
        echo "<p>Successfully updated descriptions for {$description_updates} products.</p>";
        echo "</div>";
        
        echo "<h3>Updated Products</h3>";
        echo "<div class='updated-products'>";
        
        foreach ($updated_products as $product) {
            echo "<div class='product-update-card'>";
            echo "<h4>{$product['name']} (ID: {$product['id']})</h4>";
            
            if (empty($product['old_description'])) {
                echo "<p><strong>Previous:</strong> <em>No description</em></p>";
            } else {
                echo "<p><strong>Previous:</strong> <em>" . htmlspecialchars($product['old_description']) . "</em></p>";
            }
            
            echo "<p><strong>New:</strong> " . htmlspecialchars($product['new_description']) . "</p>";
            echo "</div>";
        }
        
        echo "</div>";
    } else {
        echo "<div class='alert alert-info'>";
        echo "<p>No products needed description updates.</p>";
        echo "</div>";
    }
    
    // Find products with no images
    $query = "SELECT id, name FROM products WHERE image_path IS NULL OR image_path = ''";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $no_image_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Products with No Images</h3>";
    
    if (count($no_image_products) > 0) {
        echo "<div class='no-image-products'>";
        foreach ($no_image_products as $product) {
            echo "<div class='product-card'>";
            echo "<div class='product-image'><div class='no-image'>No Image</div></div>";
            echo "<h4>{$product['name']} (ID: {$product['id']})</h4>";
            echo "<div class='product-actions'>";
            echo "<a href='update_product_image.php?id={$product['id']}' class='btn btn-small'>Upload New</a>";
            echo "<a href='update_product_image_path.php?id={$product['id']}' class='btn btn-small btn-secondary'>Use Existing</a>";
            echo "</div>";
            echo "</div>";
        }
        echo "</div>";
    } else {
        echo "<div class='alert alert-success'>";
        echo "<p>All products have images.</p>";
        echo "</div>";
    }
    
    echo "<div class='action-buttons'>";
    echo "<a href='products.php' class='btn'>Back to Products</a>";
    echo "</div>";
    
    // Add custom CSS for this page
    echo "<style>\n";
    echo ".alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }\n";
    echo ".alert-success { background-color: #dff0d8; color: #3c763d; border: 1px solid #d6e9c6; }\n";
    echo ".alert-info { background-color: #d9edf7; color: #31708f; border: 1px solid #bce8f1; }\n";
    echo ".updated-products, .no-image-products { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin: 20px 0; }\n";
    echo ".product-update-card { background-color: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }\n";
    echo ".product-update-card h4 { margin-bottom: 10px; color: #2c3e50; }\n";
    echo ".product-update-card p { margin-bottom: 10px; }\n";
    echo ".product-update-card p:last-child { margin-bottom: 0; }\n";
    echo ".action-buttons { margin-top: 30px; text-align: center; }\n";
    echo "</style>\n";
    
    // Close the HTML structure
    echo "</section>\n</main>\n<footer>\n<div class='footer-content'>\n<div class='footer-left'>\n<div class='footer-logo'>PHP MySQL Project</div>\n<p>A simple demonstration of PHP and MySQL integration</p>\n</div>\n</div>\n<div class='footer-bottom'>\n<p>&copy; 2025 PHP MySQL Project. All rights reserved.</p>\n</div>\n</footer>\n<script src='js/hamburger.js'></script>\n</body>\n</html>";

    
} catch (PDOException $e) {
    // Display error with consistent styling
    echo "<h2>Database Error</h2>";
    echo "<div class='alert alert-danger'>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "</div>";
    echo "<div class='action-buttons'>";
    echo "<a href='products.php' class='btn'>Back to Products</a>";
    echo "</div>";
    
    // Add CSS for error alert
    echo "<style>\n";
    echo ".alert-danger { background-color: #f2dede; color: #a94442; border: 1px solid #ebccd1; }\n";
    echo "</style>\n";
    
    // Close the HTML structure
    echo "</section>\n</main>\n<footer>\n<div class='footer-content'>\n<div class='footer-left'>\n<div class='footer-logo'>PHP MySQL Project</div>\n<p>A simple demonstration of PHP and MySQL integration</p>\n</div>\n</div>\n<div class='footer-bottom'>\n<p>&copy; 2025 PHP MySQL Project. All rights reserved.</p>\n</div>\n</footer>\n<script src='js/hamburger.js'></script>\n</body>\n</html>";
}
?>