<?php
// Remove duplicate model records: keep only the latest row per model_filename
// Usage: php remove_duplicates.php

chdir(__DIR__);
require_once __DIR__ . '/../config/database.php';

$dbClass = new Database();
$db = $dbClass->getConnection();

if (!$db) {
    echo "Database connection failed\n";
    exit(1);
}

$filenames = [ 'table.glb','sofa.glb','chair.glb','bed.glb' ];
$inList = "'" . implode("','", $filenames) . "'";

try {
    echo "Preview: rows that WOULD be deleted:\n\n";
    $previewSql = "SELECT fm.id, fm.model_filename, fm.name, fm.created_at
FROM furniture_models fm
INNER JOIN (
  SELECT model_filename, MAX(id) as keep_id
  FROM furniture_models
  WHERE model_filename IN ($inList)
  GROUP BY model_filename
) keepers ON fm.model_filename = keepers.model_filename
WHERE fm.id <> keepers.keep_id
ORDER BY fm.model_filename, fm.id";

    $stmt = $db->prepare($previewSql);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($rows) === 0) {
        echo "No duplicate rows found for the given filenames. Nothing to delete.\n";
        exit(0);
    }

    foreach ($rows as $r) {
        printf("ID: %-5s  File: %-20s  Name: %-30s  Created: %s\n", $r['id'], $r['model_filename'], $r['name'], $r['created_at']);
    }

    echo "\nProceeding to delete these older duplicate rows...\n";

    $deleteSql = "DELETE fm FROM furniture_models fm
INNER JOIN (
  SELECT model_filename, MAX(id) as keep_id
  FROM furniture_models
  WHERE model_filename IN ($inList)
  GROUP BY model_filename
) keepers ON fm.model_filename = keepers.model_filename
WHERE fm.id <> keepers.keep_id";

    $delStmt = $db->prepare($deleteSql);
    $delStmt->execute();
    $deleted = $delStmt->rowCount();

    echo "\nDeletion complete. Rows deleted: $deleted\n";

} catch (Exception $ex) {
    echo 'Error: ' . $ex->getMessage() . "\n";
    exit(1);
}

?>
