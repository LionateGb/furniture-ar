<?php
// CLI seeder: insert model records for existing files into DB
// Usage: php seed_models.php

chdir(__DIR__);
require_once __DIR__ . '/../config/database.php';

$dbClass = new Database();
$db = $dbClass->getConnection();

if (!$db) {
    echo "Database connection failed\n";
    exit(1);
}

$paths = [
    'C:\\xampp\\htdocs\\furniture-ar\\uploads\\models\\table.glb',
    'C:\\xampp\\htdocs\\furniture-ar\\uploads\\models\\sofa.glb',
    'C:\\xampp\\htdocs\\furniture-ar\\uploads\\models\\chair.glb',
    'C:\\xampp\\htdocs\\furniture-ar\\uploads\\models\\bed.glb'
];

$inserted = 0;
$errors = [];

$sql = "INSERT INTO furniture_models 
    (name, description, category_id, model_filename, model_url, file_format, file_size, price, width, height, depth, created_at, is_active)
    VALUES
    (:name, :description, :category_id, :model_filename, :model_url, :file_format, :file_size, :price, :width, :height, :depth, NOW(), 1)";

$stmt = $db->prepare($sql);

foreach ($paths as $fullPath) {
    if (!file_exists($fullPath)) {
        $errors[] = "File not found: $fullPath";
        continue;
    }

    $filename = basename($fullPath);
    $ext = strtoupper(pathinfo($filename, PATHINFO_EXTENSION));
    $filesize = filesize($fullPath);
    $name = preg_replace('/[_\-0-9]+/', ' ', pathinfo($filename, PATHINFO_FILENAME));
    $name = ucwords(str_replace(['_', '-'], ' ', $name));
    $description = "Auto-seeded model for $filename";
    $category_id = 1;
    $model_url = '/furniture-ar/uploads/models/' . $filename;
    $price = 0.00;
    $width = 0; $height = 0; $depth = 0;

    try {
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':model_filename', $filename);
        $stmt->bindParam(':model_url', $model_url);
        $stmt->bindParam(':file_format', $ext);
        $stmt->bindParam(':file_size', $filesize);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':width', $width);
        $stmt->bindParam(':height', $height);
        $stmt->bindParam(':depth', $depth);

        if ($stmt->execute()) {
            $inserted++;
            echo "Inserted: $filename\n";
        } else {
            $errors[] = "Failed to insert: $filename";
        }
    } catch (Exception $ex) {
        $errors[] = "Error for $filename: " . $ex->getMessage();
    }
}

echo "\nSummary:\n";
echo "Inserted: $inserted\n";
if (count($errors) > 0) {
    echo "Errors:\n";
    foreach ($errors as $err) echo " - $err\n";
}

?>
