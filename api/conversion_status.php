<?php
// API endpoint: get latest conversion job for a model
include_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(false, 'Invalid method', null, 405);
}
if (!isset($_GET['model_id']) || intval($_GET['model_id']) <= 0) {
    sendResponse(false, 'Missing model_id', null, 400);
}
$modelId = intval($_GET['model_id']);

$database = new Database();
$db = $database->getConnection();

$stmt = $db->prepare("SELECT * FROM conversion_queue WHERE model_id = ? ORDER BY COALESCE(requested_at, created_at) DESC LIMIT 1");
$stmt->execute([$modelId]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$job) {
    sendResponse(true, 'No conversion jobs found', null);
}
// Only return safe fields
$data = [
    'status' => $job['status'],
    'requested_at' => $job['requested_at'],
    'started_at' => $job['started_at'],
    'finished_at' => $job['finished_at'],
    'log' => $job['log'],
    'usdz_url' => $job['usdz_url'],
];
sendResponse(true, 'Job found', $data);
