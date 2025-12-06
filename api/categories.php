<?php
include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// GET - Get all categories
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $query = "SELECT * FROM categories WHERE is_active = 1 ORDER BY name";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    sendResponse(true, 'Categories retrieved successfully', $categories);
}
?>
