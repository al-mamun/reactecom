<?php
// Start output buffering immediately to catch any output
if (!ob_get_level()) {
    ob_start();
}

// Set CORS headers first, before any output
if (!headers_sent()) {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Content-Type: application/json");
}

// Error handling - catch all errors and return JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Set error handler to catch fatal errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== NULL && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        // Clean any output
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        // Set headers if not already sent
        if (!headers_sent()) {
            http_response_code(500);
            header("Content-Type: application/json");
            header("Access-Control-Allow-Origin: *");
        }
        
        echo json_encode([
            "error" => true,
            "message" => "Server error: " . (defined('DEBUG') && DEBUG ? $error['message'] . " in " . basename($error['file']) . " on line " . $error['line'] : "Internal server error")
        ]);
        exit();
    }
});

// Function to send JSON error response
function sendJsonError($message, $code = 500) {
    // Clean any output
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    if (!headers_sent()) {
        http_response_code($code);
        header("Content-Type: application/json");
        header("Access-Control-Allow-Origin: *");
    }
    
    echo json_encode(["error" => true, "message" => $message]);
    exit();
}

try {
    require_once 'config.php';
    include_once 'db.php';

    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        sendJsonError("Database connection failed", 500);
    }
} catch (Exception $e) {
    sendJsonError("Server error: " . (defined('DEBUG') && DEBUG ? $e->getMessage() : "Internal server error"), 500);
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Ensure database connection exists before proceeding
if (!$db) {
    sendJsonError("Database connection failed. Please check your database configuration.", 500);
}

try {
    switch($method) {
        case 'GET':
            if(isset($_GET['id'])) {
                $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($product) {
                    echo json_encode($product);
                } else {
                    sendJsonError("Product not found", 404);
                }
            } else {
                $sql = "SELECT * FROM products ORDER BY created_at DESC";
                if (isset($_GET['featured']) && $_GET['featured'] == 'true') {
                    $sql = "SELECT * FROM products WHERE is_featured = 1 ORDER BY created_at DESC";
                }
                $stmt = $db->query($sql);
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($products);
            }
            break;

    case 'POST':
        if (isset($_FILES['image_file'])) {
            // Handle File Upload
            $target_dir = UPLOADS_DIR;
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            $target_file = $target_dir . basename($_FILES["image_file"]["name"]);
            if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
                // Use config for base URL
                $image_url = UPLOADS_URL . basename($_FILES["image_file"]["name"]);
            } else {
                $image_url = '';
            }
            $data = (object) $_POST;
            $data->image = $image_url ? $image_url : (isset($data->image) ? $data->image : ''); // Use uploaded URL if available
        } else {
            $data = json_decode(file_get_contents("php://input"));
        }

        if(!empty($data->title) && !empty($data->price)) {
            $sql = "INSERT INTO products (title, description, price, image, is_featured, sku, stock) VALUES (:title, :description, :price, :image, :is_featured, :sku, :stock)";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':title', $data->title);
            $stmt->bindParam(':description', $data->description);
            $stmt->bindParam(':price', $data->price);
            $stmt->bindParam(':image', $data->image);
            $is_featured = isset($data->is_featured) ? $data->is_featured : 0;
            $stmt->bindParam(':is_featured', $is_featured);
            $sku = isset($data->sku) ? $data->sku : null;
            $stmt->bindParam(':sku', $sku);
            $stock = isset($data->stock) ? $data->stock : 0;
            $stmt->bindParam(':stock', $stock);
            
            if($stmt->execute()) {
                echo json_encode(["message" => "Product created."]);
            } else {
                echo json_encode(["message" => "Unable to create product."]);
            }
        } else {
            echo json_encode(["message" => "Incomplete data."]);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->id)) {
            $sql = "UPDATE products SET title = :title, description = :description, price = :price, image = :image, is_featured = :is_featured, sku = :sku, stock = :stock WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':title', $data->title);
            $stmt->bindParam(':description', $data->description);
            $stmt->bindParam(':price', $data->price);
            $stmt->bindParam(':image', $data->image);
            $is_featured = isset($data->is_featured) ? $data->is_featured : 0;
            $stmt->bindParam(':is_featured', $is_featured);
            $sku = isset($data->sku) ? $data->sku : null;
            $stmt->bindParam(':sku', $sku);
            $stock = isset($data->stock) ? $data->stock : 0;
            $stmt->bindParam(':stock', $stock);
            $stmt->bindParam(':id', $data->id);
            if($stmt->execute()) {
                echo json_encode(["message" => "Product updated."]);
            } else {
                echo json_encode(["message" => "Unable to update product."]);
            }
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->id)) {
            $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
            if($stmt->execute([$data->id])) {
                echo json_encode(["message" => "Product deleted."]);
            } else {
                echo json_encode(["message" => "Unable to delete product."]);
            }
        }
            break;
    }
} catch (PDOException $e) {
    sendJsonError("Database error: " . (defined('DEBUG') && DEBUG ? $e->getMessage() : "Database operation failed"), 500);
} catch (Exception $e) {
    sendJsonError("Server error: " . (defined('DEBUG') && DEBUG ? $e->getMessage() : "Internal server error"), 500);
}

// Clean any unexpected output and send
if (ob_get_level()) {
    ob_end_flush();
}
?>
