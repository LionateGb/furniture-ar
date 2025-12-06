<?php
include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// GET - Get all furniture models for AR
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $query = "SELECT 
                fm.id,
                fm.name,
                fm.description,
                fm.model_url,
                fm.price,
                c.icon
              FROM furniture_models fm
              LEFT JOIN categories c ON fm.category_id = c.id
              WHERE fm.is_active = 1
              ORDER BY fm.name";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $furniture = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $furniture[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'description' => $row['description'],
            'model_url' => 'http://localhost' . $row['model_url'], // Full URL for model-viewer
            'price' => $row['price'],
            'icon' => $row['icon'] ?: '🪑'
        ];
    }
    
    // Return as JSON
    header('Content-Type: application/json');
    echo json_encode($furniture);
    exit;
}
?>