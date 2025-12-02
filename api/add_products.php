<?php
require_once 'config.php';
include_once 'db.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Check if products already exist
    $stmt = $db->query("SELECT COUNT(*) FROM products");
    $count = $stmt->fetchColumn();
    
    // Array of products to add
    $products = [
        [
            'title' => 'Premium Leather Jacket',
            'description' => 'Handcrafted genuine leather jacket with modern design. Perfect for any season.',
            'price' => 299.99,
            'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=500&q=80',
            'sku' => 'JKT-001',
            'stock' => 15,
            'is_featured' => 1
        ],
        [
            'title' => 'Smart Fitness Tracker',
            'description' => 'Track your steps, heart rate, and sleep patterns with this advanced fitness tracker.',
            'price' => 79.99,
            'image' => 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=500&q=80',
            'sku' => 'FIT-002',
            'stock' => 45,
            'is_featured' => 1
        ],
        [
            'title' => 'Designer Handbag',
            'description' => 'Luxurious designer handbag made from premium materials. Spacious and elegant.',
            'price' => 249.99,
            'image' => 'https://images.unsplash.com/photo-1594633313593-bab3825d0caf?w=500&q=80',
            'sku' => 'BAG-003',
            'stock' => 8,
            'is_featured' => 0
        ],
        [
            'title' => 'Wireless Earbuds Pro',
            'description' => 'Premium wireless earbuds with active noise cancellation and 30-hour battery life.',
            'price' => 129.99,
            'image' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=500&q=80',
            'sku' => 'EAR-004',
            'stock' => 32,
            'is_featured' => 1
        ],
        [
            'title' => 'Minimalist Backpack',
            'description' => 'Sleek and functional backpack perfect for work, travel, or daily commute.',
            'price' => 89.99,
            'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&q=80',
            'sku' => 'BPK-005',
            'stock' => 22,
            'is_featured' => 0
        ],
        [
            'title' => 'Luxury Perfume Set',
            'description' => 'Elegant fragrance collection with three signature scents. Perfect gift set.',
            'price' => 149.99,
            'image' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=500&q=80',
            'sku' => 'PRF-006',
            'stock' => 12,
            'is_featured' => 0
        ],
        [
            'title' => 'Smartphone Case & Stand',
            'description' => 'Protective case with built-in stand. Compatible with all major smartphone models.',
            'price' => 24.99,
            'image' => 'https://images.unsplash.com/photo-1601972602237-8c79241f5df9?w=500&q=80',
            'sku' => 'CAS-007',
            'stock' => 67,
            'is_featured' => 0
        ],
        [
            'title' => 'Vintage Camera',
            'description' => 'Classic film camera with modern features. Perfect for photography enthusiasts.',
            'price' => 399.99,
            'image' => 'https://images.unsplash.com/photo-1606983340126-99ab4feaa64a?w=500&q=80',
            'sku' => 'CAM-008',
            'stock' => 5,
            'is_featured' => 1
        ],
        [
            'title' => 'Yoga Mat Premium',
            'description' => 'Eco-friendly yoga mat with superior grip and cushioning. Non-slip surface.',
            'price' => 49.99,
            'image' => 'https://images.unsplash.com/photo-1601925260368-ae2f83d41f98?w=500&q=80',
            'sku' => 'YGA-009',
            'stock' => 28,
            'is_featured' => 0
        ],
        [
            'title' => 'Coffee Maker Deluxe',
            'description' => 'Professional-grade coffee maker with programmable settings and thermal carafe.',
            'price' => 179.99,
            'image' => 'https://images.unsplash.com/photo-1517487881594-2787fef5ebf7?w=500&q=80',
            'sku' => 'CFE-010',
            'stock' => 18,
            'is_featured' => 1
        ],
        [
            'title' => 'Running Shoes Pro',
            'description' => 'Lightweight running shoes with advanced cushioning technology for maximum comfort.',
            'price' => 119.99,
            'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&q=80',
            'sku' => 'SHO-011',
            'stock' => 35,
            'is_featured' => 0
        ],
        [
            'title' => 'Bluetooth Speaker',
            'description' => 'Portable Bluetooth speaker with 360-degree sound and waterproof design.',
            'price' => 69.99,
            'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=500&q=80',
            'sku' => 'SPK-012',
            'stock' => 41,
            'is_featured' => 0
        ],
        [
            'title' => 'Laptop Stand Ergonomic',
            'description' => 'Adjustable laptop stand to improve posture and workspace ergonomics.',
            'price' => 39.99,
            'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=500&q=80',
            'sku' => 'LAP-013',
            'stock' => 54,
            'is_featured' => 0
        ],
        [
            'title' => 'Gaming Mouse RGB',
            'description' => 'High-precision gaming mouse with customizable RGB lighting and programmable buttons.',
            'price' => 59.99,
            'image' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=500&q=80',
            'sku' => 'GAM-014',
            'stock' => 29,
            'is_featured' => 0
        ],
        [
            'title' => 'Minimalist Wallet',
            'description' => 'Slim RFID-blocking wallet with premium leather. Holds cards and cash securely.',
            'price' => 34.99,
            'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=500&q=80',
            'sku' => 'WLT-015',
            'stock' => 38,
            'is_featured' => 0
        ],
        [
            'title' => 'Stainless Steel Water Bottle',
            'description' => 'Insulated water bottle keeps drinks cold for 24 hours or hot for 12 hours.',
            'price' => 29.99,
            'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=500&q=80',
            'sku' => 'BTL-016',
            'stock' => 62,
            'is_featured' => 0
        ]
    ];
    
    $added = 0;
    $skipped = 0;
    
    foreach ($products as $product) {
        // Check if product with same SKU already exists
        if (!empty($product['sku'])) {
            $checkStmt = $db->prepare("SELECT COUNT(*) FROM products WHERE sku = ?");
            $checkStmt->execute([$product['sku']]);
            if ($checkStmt->fetchColumn() > 0) {
                $skipped++;
                continue;
            }
        }
        
        // Insert product
        $sql = "INSERT INTO products (title, description, price, image, sku, stock, is_featured) 
                VALUES (:title, :description, :price, :image, :sku, :stock, :is_featured)";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':title', $product['title']);
        $stmt->bindParam(':description', $product['description']);
        $stmt->bindParam(':price', $product['price']);
        $stmt->bindParam(':image', $product['image']);
        $stmt->bindParam(':sku', $product['sku']);
        $stmt->bindParam(':stock', $product['stock']);
        $stmt->bindParam(':is_featured', $product['is_featured']);
        
        if ($stmt->execute()) {
            $added++;
        }
    }
    
    echo "<h2>Products Added Successfully!</h2>";
    echo "<p>Added: $added products</p>";
    echo "<p>Skipped (already exist): $skipped products</p>";
    echo "<p>Total products in database: " . ($count + $added) . "</p>";
    echo "<p><a href='../frontend/'>Go to Frontend</a></p>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

