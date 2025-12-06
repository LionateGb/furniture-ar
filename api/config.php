<?php
// Allow requests from any origin (for development)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Include database connection
include_once '../config/database.php';

// Response helper function
function sendResponse($success, $message, $data = null, $code = 200) {
    // Clean (and end) any output buffering to avoid stray output breaking JSON
    if (ob_get_length()) {
        @ob_clean();
    }
    http_response_code($code);
    // Ensure JSON content-type header is set
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Simple authentication (for demo purposes)
function checkAuth() {
    // Try several ways to obtain request headers for portability
    $headers = [];
    if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
    } elseif (function_exists('getallheaders')) {
        $headers = getallheaders();
    } else {
        // Fallback: construct from $_SERVER
        foreach ($_SERVER as $key => $value) {
            if (strpos($key, 'HTTP_') === 0) {
                $name = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($key, 5)))));
                $headers[$name] = $value;
            }
        }
    }

    // Support Authorization via commonly available server vars too
    $authHeader = null;
    if (isset($headers['Authorization'])) $authHeader = $headers['Authorization'];
    if (isset($headers['authorization'])) $authHeader = $headers['authorization'];
    if (!$authHeader && isset($_SERVER['HTTP_AUTHORIZATION'])) $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
    if (!$authHeader && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];

    if (!$authHeader) {
        sendResponse(false, 'Authentication required', null, 401);
    }

    $token = str_replace('Bearer ', '', $authHeader);

    // Simple token check (in real app, use JWT)
    if ($token !== 'demo-token-123') {
        sendResponse(false, 'Invalid token', null, 401);
    }

    return true;
}
?>
