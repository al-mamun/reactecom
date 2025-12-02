<?php
require_once 'config.php';
include_once 'db.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Add is_featured column to products if not exists
    $sql = "SHOW COLUMNS FROM products LIKE 'is_featured'";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE products ADD COLUMN is_featured TINYINT(1) DEFAULT 0";
        $db->exec($sql);
        echo "Column 'is_featured' added to products table.<br>";
    } else {
        echo "Column 'is_featured' already exists.<br>";
    }

    // Add sku column to products if not exists
    $sql = "SHOW COLUMNS FROM products LIKE 'sku'";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE products ADD COLUMN sku VARCHAR(100) DEFAULT NULL";
        $db->exec($sql);
        echo "Column 'sku' added to products table.<br>";
    } else {
        echo "Column 'sku' already exists.<br>";
    }

    // Add stock column to products if not exists
    $sql = "SHOW COLUMNS FROM products LIKE 'stock'";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE products ADD COLUMN stock INT(11) DEFAULT 0";
        $db->exec($sql);
        echo "Column 'stock' added to products table.<br>";
    } else {
        echo "Column 'stock' already exists.<br>";
    }

    // Create admin table
    $sql = "CREATE TABLE IF NOT EXISTS admin (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL
    )";
    $db->exec($sql);
    echo "Table 'admin' created or already exists.<br>";

    // Create default admin user if not exists
    $stmt = $db->query("SELECT COUNT(*) FROM admin");
    if ($stmt->fetchColumn() == 0) {
        $username = 'admin';
        $password = 'admin'; // Default password
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO admin (username, password_hash) VALUES (:username, :hash)";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':hash', $hash);
        $stmt->execute();
        echo "Default admin user created (admin/admin).<br>";
    }

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
