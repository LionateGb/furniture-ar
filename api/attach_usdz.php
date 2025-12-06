<?php
include_once 'config.php';

// Attach a USDZ file to an existing model by saving the USDZ with the same base filename
// as the model record so existing detection (in models.php) finds it.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid method', null, 405);
}

checkAuth();

if (!isset($_POST['model_id']) || intval($_POST['model_id']) <= 0) {
    sendResponse(false, 'Missing model_id', null, 400);
}

$modelId = intval($_POST['model_id']);

if (!isset($_FILES['usdz_file'])) {
    sendResponse(false, 'No USDZ file uploaded', null, 400);
}

$file = $_FILES['usdz_file'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    sendResponse(false, 'File upload error: ' . $file['error'], null, 400);
}

$fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if ($fileExt !== 'usdz') {
    sendResponse(false, 'Invalid file type. Only .usdz allowed', null, 400);
}

// size limit 100MB for USDZ attachments
$maxSize = 100 * 1024 * 1024;
if ($file['size'] > $maxSize) {
    sendResponse(false, 'USDZ file too large. Max size: 100MB', null, 400);
}

$database = new Database();
$db = $database->getConnection();

try {
    $q = $db->prepare('SELECT model_filename FROM furniture_models WHERE id = :id LIMIT 1');
    $q->bindParam(':id', $modelId);
    $q->execute();
    $row = $q->fetch(PDO::FETCH_ASSOC);
    if (!$row) sendResponse(false, 'Model not found', null, 404);

    $modelFilename = $row['model_filename'];
    $base = pathinfo($modelFilename, PATHINFO_FILENAME);

    $uploadDir = __DIR__ . '/../uploads/models/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $target = $uploadDir . $base . '.usdz';

    // Move uploaded file to target path (overwrite if exists)
    if (move_uploaded_file($file['tmp_name'], $target)) {
        $host = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '');
        $usdzUrl = $host . '/furniture-ar/uploads/models/' . $base . '.usdz';
        sendResponse(true, 'USDZ attached', ['usdz_url' => $usdzUrl]);
    } else {
        sendResponse(false, 'Failed to save USDZ file', null, 500);
    }
} catch (Exception $ex) {
    sendResponse(false, 'Server error: ' . $ex->getMessage(), null, 500);
}

?>
