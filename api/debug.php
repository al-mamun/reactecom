<?php
// Simple debug endpoint
ob_start();

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

try {
    require_once 'config.php';
    $result = ["status" => "ok", "config" => "loaded"];
    
    try {
        include_once 'db.php';
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db) {
            $result["database"] = "connected";
            $stmt = $db->query("SELECT COUNT(*) as count FROM products");
            $count = $stmt->fetch(PDO::FETCH_ASSOC);
            $result["products"] = $count['count'];
        } else {
            $result["database"] = "failed";
        }
    } catch (Exception $e) {
        $result["database_error"] = $e->getMessage();
    }
    
    echo json_encode($result);
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json");
    echo json_encode(["error" => true, "message" => $e->getMessage()]);
}

ob_end_flush();
?>

