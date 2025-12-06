<?php
// CLI: list categories table
chdir(__DIR__);
require_once __DIR__ . '/../config/database.php';

$dbClass = new Database();
$db = $dbClass->getConnection();

if (!$db) {
    echo "Database connection failed\n";
    exit(1);
}

try {
    $stmt = $db->prepare('SELECT id, name, icon, is_active FROM categories ORDER BY id');
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($rows) === 0) {
        echo "No categories found\n";
        exit(0);
    }

    printf("%-5s %-30s %-8s %-8s\n", 'ID', 'Name', 'Icon', 'Active');
    printf("%-5s %-30s %-8s %-8s\n", str_repeat('-',5), str_repeat('-',30), str_repeat('-',8), str_repeat('-',8));
    foreach ($rows as $r) {
        printf("%-5s %-30s %-8s %-8s\n", $r['id'], $r['name'], $r['icon'] ?: '-', $r['is_active']);
    }

} catch (Exception $ex) {
    echo 'Error: ' . $ex->getMessage() . "\n";
    exit(1);
}

?>
