<?php
// Simple CLI checker to list furniture_models rows
chdir(__DIR__);
require_once __DIR__ . '/../config/database.php';

$dbClass = new Database();
$db = $dbClass->getConnection();

if (!$db) {
    echo "Database connection failed\n";
    exit(1);
}

try {
    $stmt = $db->prepare('SELECT id, name, model_filename, model_url, category_id, price, width, height, depth FROM furniture_models ORDER BY id DESC');
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($rows) === 0) {
        echo "No rows found in furniture_models\n";
        exit(0);
    }

    // Print header
    $fmt = "%-5s %-25s %-30s %-10s %-8s %-6s %-6s %-6s\n";
    printf($fmt, 'ID', 'Name', 'Filename', 'Category', 'Price', 'W', 'H', 'D');
    printf($fmt, str_repeat('-',5), str_repeat('-',25), str_repeat('-',30), str_repeat('-',8), str_repeat('-',6), str_repeat('-',6), str_repeat('-',6), str_repeat('-',6));

    foreach ($rows as $r) {
        $name = strlen($r['name']) > 24 ? substr($r['name'],0,22) . '..' : $r['name'];
        printf($fmt, $r['id'], $name, $r['model_filename'], $r['category_id'], $r['price'], $r['width'], $r['height'], $r['depth']);
    }

} catch (Exception $ex) {
    echo 'Error: ' . $ex->getMessage() . "\n";
    exit(1);
}

?>
