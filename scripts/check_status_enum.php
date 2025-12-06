<?php
chdir(__DIR__ . '/..');
require_once __DIR__ . '/../config/database.php';
$db = (new Database())->getConnection();
$q = $db->prepare("SELECT COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='conversion_queue' AND COLUMN_NAME='status'");
$q->execute();
$r = $q->fetch(PDO::FETCH_ASSOC);
print_r($r);
?>