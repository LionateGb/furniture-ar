<?php
// Fix conversion_queue.status enum values to use 'success' and 'error'
chdir(__DIR__ . '/..');
require_once __DIR__ . '/../config/database.php';
$dbClass = new Database();
$db = $dbClass->getConnection();
if (!$db) { echo "DB connection failed\n"; exit(1); }
try {
    echo "Altering status enum to (pending, processing, success, error)...\n";
    $db->exec("ALTER TABLE conversion_queue MODIFY COLUMN status ENUM('pending','processing','success','error') NOT NULL DEFAULT 'pending'");
    echo "Enum updated.\n";
} catch (Exception $ex) {
    echo "Failed to alter enum: " . $ex->getMessage() . "\n";
    exit(1);
}
?>
