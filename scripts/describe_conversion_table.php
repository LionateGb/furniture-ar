<?php
chdir(__DIR__ . '/..');
require_once __DIR__ . '/../config/database.php';
$database = new Database();
$db = $database->getConnection();
if (!$db) { echo "No DB\n"; exit(1); }
$stmt = $db->query('SHOW COLUMNS FROM conversion_queue');
$cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($cols);
?>