<?php
// Generate simple placeholder thumbnails for each model in furniture_models
// Requires PHP GD extension. Usage: php generate_thumbnails.php

chdir(__DIR__);
require_once __DIR__ . '/../config/database.php';

$dbClass = new Database();
$db = $dbClass->getConnection();

if (!$db) {
    echo "Database connection failed\n";
    exit(1);
}

// Ensure thumbnails dir
$thumbDir = __DIR__ . '/../uploads/thumbnails/';
if (!is_dir($thumbDir)) mkdir($thumbDir, 0777, true);

try {
    $stmt = $db->prepare('SELECT id, name, model_filename FROM furniture_models');
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $r) {
        $filename = $r['model_filename'];
        $base = pathinfo($filename, PATHINFO_FILENAME);
        // Create simple SVG placeholder thumbnail (no GD required)
        $label = htmlspecialchars($r['name'] ?: $base, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $svg = '<?xml version="1.0" encoding="UTF-8"?>\n';
        $svg .= '<svg xmlns="http://www.w3.org/2000/svg" width="480" height="320">\n';
        $svg .= '<rect width="100%" height="100%" fill="#f3f3f3" />\n';
        $svg .= '<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#444" font-family="Arial,Helvetica,sans-serif" font-size="20">' . $label . '</text>\n';
        $svg .= '</svg>';

        $out = $thumbDir . $filename . '.svg';
        file_put_contents($out, $svg);
        echo "Created thumbnail: " . $out . "\n";
    }

} catch (Exception $ex) {
    echo 'Error: ' . $ex->getMessage() . "\n";
    exit(1);
}

?>
