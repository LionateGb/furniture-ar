<?php
// Run the SQL file to create conversion_queue table
chdir(__DIR__ . '/..');
require_once __DIR__ . '/../config/database.php';

$sqlFile = __DIR__ . '/../admin/create_conversion_queue.sql';
if (!file_exists($sqlFile)) {
    echo "SQL file not found: $sqlFile\n";
    exit(1);
}
$sql = file_get_contents($sqlFile);
if (!$sql) {
    echo "Failed to read SQL file\n";
    exit(1);
}
$database = new Database();
$db = $database->getConnection();
if (!$db) {
    echo "DB connection failed\n";
    exit(1);
}
try {
    $stmt = $db->prepare($sql);
    $stmt->execute();
    echo "conversion_queue table created or already exists.\n";
} catch (Exception $ex) {
    echo "SQL execution error: " . $ex->getMessage() . "\n";
    exit(1);
}

?>