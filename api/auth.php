<?php
// Start output buffering immediately to catch any output
if (!ob_get_level()) {
    ob_start();
}

// Set CORS headers first, before any output
if (!headers_sent()) {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Content-Type: application/json");
}

// Error handling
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

try {
    if ($method == 'POST') {
        $data = json_decode(file_get_contents("php://input"));
        $action = isset($data->action) ? $data->action : '';

        if ($action == 'login') {
        if (!empty($data->username) && !empty($data->password)) {
            $stmt = $db->prepare("SELECT * FROM admin WHERE username = ?");
            $stmt->execute([$data->username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($data->password, $user['password_hash'])) {
                echo json_encode(["success" => true, "message" => "Login successful"]);
            } else {
                echo json_encode(["success" => false, "message" => "Invalid credentials"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Incomplete data"]);
        }
    } elseif ($action == 'change_password') {
        if (!empty($data->username) && !empty($data->old_password) && !empty($data->new_password)) {
            $stmt = $db->prepare("SELECT * FROM admin WHERE username = ?");
            $stmt->execute([$data->username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($data->old_password, $user['password_hash'])) {
                $new_hash = password_hash($data->new_password, PASSWORD_DEFAULT);
                $update = $db->prepare("UPDATE admin SET password_hash = ? WHERE id = ?");
                if ($update->execute([$new_hash, $user['id']])) {
                    echo json_encode(["success" => true, "message" => "Password updated"]);
                } else {
                    echo json_encode(["success" => false, "message" => "Update failed"]);
                }
            } else {
                echo json_encode(["success" => false, "message" => "Invalid old password"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Incomplete data"]);
        }
        } else {
            echo json_encode(["success" => false, "message" => "Invalid action"]);
        }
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
