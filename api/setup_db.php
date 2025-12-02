<?php
require_once 'config.php';

try {
    // Create connection without DB (for initial setup)
    $conn = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create Database if not exists
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
    $conn->exec($sql);
    echo "Database created successfully<br>";
    
    // Connect to DB
    $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create Products Table
    $sql = "CREATE TABLE IF NOT EXISTS products (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "Table products created successfully<br>";
    
    // Insert Demo Data if empty
    $stmt = $conn->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() == 0) {
        $sql = "INSERT INTO products (title, description, price, image) VALUES
        ('Stylish Sneakers', 'Comfortable and trendy sneakers for everyday wear.', 49.99, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&q=80'),
        ('Classic Watch', 'Elegant timepiece with a leather strap.', 120.00, 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=500&q=80'),
        ('Wireless Headphones', 'High-quality sound with noise cancellation.', 89.99, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&q=80'),
        ('Sunglasses', 'UV protection with a modern frame.', 25.50, 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=500&q=80')";
        $conn->exec($sql);
        echo "Demo data inserted<br>";
    }

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
