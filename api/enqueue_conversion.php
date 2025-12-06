<?php
// API endpoint: enqueue a GLB→USDZ conversion job for a model
include_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid method', null, 405);
}
checkAuth();

$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['model_id']) || intval($input['model_id']) <= 0) {
    sendResponse(false, 'Missing model_id', null, 400);
}
$modelId = intval($input['model_id']);

$database = new Database();
$db = $database->getConnection();

// Check if model exists
$stmt = $db->prepare('SELECT id FROM furniture_models WHERE id = ? LIMIT 1');
$stmt->execute([$modelId]);
if (!$stmt->fetch()) {
    sendResponse(false, 'Model not found', null, 404);
}
// Check if a pending/processing job already exists
$stmt2 = $db->prepare("SELECT id FROM conversion_queue WHERE model_id = ? AND status IN ('pending','processing') LIMIT 1");
$stmt2->execute([$modelId]);
if ($stmt2->fetch()) {
    sendResponse(false, 'A conversion job is already pending or processing for this model.', null, 409);
}
// Insert new job - handle tables with/without requested_at column
$hasRequested = false;
try {
    $colCheck = $db->query("SHOW COLUMNS FROM conversion_queue LIKE 'requested_at'")->fetch();
    $hasRequested = (bool)$colCheck;
} catch (Exception $ex) { $hasRequested = false; }

if ($hasRequested) {
    $stmt3 = $db->prepare("INSERT INTO conversion_queue (model_id, status, requested_at) VALUES (?, 'pending', NOW())");
    $ok = $stmt3->execute([$modelId]);
} else {
    // Try inserting and let DB use created_at default if present
    $stmt3 = $db->prepare("INSERT INTO conversion_queue (model_id, status) VALUES (?, 'pending')");
    $ok = $stmt3->execute([$modelId]);
}
// Return response
if ($ok) {
    sendResponse(true, 'Conversion job enqueued', null);
} else {
    sendResponse(false, 'Failed to enqueue job', null, 500);
}
