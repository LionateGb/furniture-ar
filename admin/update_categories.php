<?php
// Update categories for seeded models
chdir(__DIR__);
require_once __DIR__ . '/../config/database.php';

$dbClass = new Database();
$db = $dbClass->getConnection();

if (!$db) {
    echo "Database connection failed\n";
    exit(1);
}

$updates = [
    [ 'filename' => 'table.glb', 'category_id' => 2 ],
    [ 'filename' => 'chair.glb', 'category_id' => 3 ],
    [ 'filename' => 'bed.glb',   'category_id' => 4 ],
    // sofa.glb remains category 1
];

try {
    $db->beginTransaction();
    $stmt = $db->prepare('UPDATE furniture_models SET category_id = :cat WHERE model_filename = :fn');
    foreach ($updates as $u) {
        $stmt->bindParam(':cat', $u['category_id']);
        $stmt->bindParam(':fn', $u['filename']);
        $stmt->execute();
        $count = $stmt->rowCount();
        echo "Updated {$u['filename']} -> category {$u['category_id']} (rows affected: $count)\n";
    }
    $db->commit();
    echo "\nCategory updates applied.\n";
} catch (Exception $ex) {
    $db->rollBack();
    echo "Error: " . $ex->getMessage() . "\n";
    exit(1);
}

?>
