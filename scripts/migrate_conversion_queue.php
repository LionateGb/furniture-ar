<?php
// Migration script: make conversion_queue schema compatible with worker expectations
chdir(__DIR__ . '/..');
require_once __DIR__ . '/../config/database.php';
$database = new Database();
$db = $database->getConnection();
if (!$db) { echo "DB connection failed\n"; exit(1); }

function colExists($db, $col) {
    try {
        $r = $db->query("SHOW COLUMNS FROM conversion_queue LIKE '" . $col . "'")->fetch();
        return (bool)$r;
    } catch (Exception $ex) { return false; }
}

try {
    // If status enum uses old values, update them
    $col = $db->query("SHOW COLUMNS FROM conversion_queue LIKE 'status'")->fetch(PDO::FETCH_ASSOC);
    if ($col && strpos($col['Type'], "done") !== false) {
        echo "Updating status values mapping...\n";
        // map done->success, failed->error
        $db->exec("UPDATE conversion_queue SET status = 'success' WHERE status = 'done'");
        $db->exec("UPDATE conversion_queue SET status = 'error' WHERE status = 'failed'");
        // alter enum
        $db->exec("ALTER TABLE conversion_queue MODIFY COLUMN status ENUM('pending','processing','success','error') NOT NULL DEFAULT 'pending'");
        echo "Status enum updated.\n";
    }

    // Add requested_at if missing
    if (!colExists($db, 'requested_at')) {
        echo "Adding requested_at column and populating from created_at if present...\n";
        $db->exec("ALTER TABLE conversion_queue ADD COLUMN requested_at DATETIME NULL AFTER status");
        // Try populate from created_at
        try { $db->exec("UPDATE conversion_queue SET requested_at = created_at WHERE created_at IS NOT NULL"); } catch (Exception $ex) {}
        // If requested_at should be NOT NULL with default, attempt to modify
        try { $db->exec("ALTER TABLE conversion_queue MODIFY COLUMN requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP"); } catch (Exception $ex) {}
        echo "requested_at added.\n";
    }
    // Add started_at/finished_at/usdz_url if missing
    if (!colExists($db, 'started_at')) { $db->exec("ALTER TABLE conversion_queue ADD COLUMN started_at DATETIME NULL"); echo "started_at added.\n"; }
    if (!colExists($db, 'finished_at')) { $db->exec("ALTER TABLE conversion_queue ADD COLUMN finished_at DATETIME NULL"); echo "finished_at added.\n"; }
    if (!colExists($db, 'usdz_url')) { $db->exec("ALTER TABLE conversion_queue ADD COLUMN usdz_url VARCHAR(255) NULL"); echo "usdz_url added.\n"; }

    echo "Migration completed.\n";
} catch (Exception $ex) {
    echo "Migration error: " . $ex->getMessage() . "\n";
    exit(1);
}
?>