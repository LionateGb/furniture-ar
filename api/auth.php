<?php
include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);
    
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        sendResponse(false, 'Username and password are required', null, 400);
    }
    
    $query = "SELECT * FROM admin_users WHERE username = :username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // For demo, we'll use simple password check
        // In real app, use password_verify($password, $user['password_hash'])
        if ($password === 'admin123') {
            // Simple token for demo (use JWT in production)
            $token = 'demo-token-123';
            
            sendResponse(true, 'Login successful', [
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]
            ]);
        }
    }
    
    sendResponse(false, 'Invalid credentials', null, 401);
}
?>