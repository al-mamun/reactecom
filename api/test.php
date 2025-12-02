<?php
// Test endpoint to check API configuration
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$result = [
    "status" => "ok",
    "config_loaded" => false,
    "database_connected" => false,
    "errors" => []
];

try {
    require_once 'config.php';
    $result["config_loaded"] = true;
    $result["config"] = [
        "DB_HOST" => DB_HOST,
        "DB_NAME" => DB_NAME,
        "DB_USER" => DB_USER,
        "BASE_URL" => BASE_URL
    ];
} catch (Exception $e) {
    $result["errors"][] = "Config error: " . $e->getMessage();
}

try {
    include_once 'db.php';
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        $result["database_connected"] = true;
        // Test query
        $stmt = $db->query("SELECT COUNT(*) as count FROM products");
        $count = $stmt->fetch(PDO::FETCH_ASSOC);
        $result["product_count"] = $count['count'];
    } else {
        $result["errors"][] = "Database connection returned null";
    }
} catch (Exception $e) {
    $result["errors"][] = "Database error: " . $e->getMessage();
}

echo json_encode($result, JSON_PRETTY_PRINT);
?>

