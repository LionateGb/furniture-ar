<?php
/**
 * api/convert.php
 * Attempt to convert a model (GLB/GLTF) to USDZ using an external converter.
 * Behavior:
 * - Requires POST + model_id and admin auth (checkAuth()).
 * - Looks for an environment variable USDZ_CMD (a command template containing {input} and {output}).
 * - If USDZ_CMD is not set, will try to run `usdzconvert "{input}" "{output}"` if available in PATH.
 * - On success returns { success:true, data:{ usdz_url: 'http://.../uploads/models/<base>.usdz' } }
 */

include_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid method', null, 405);
}

checkAuth();

$input = $_POST;
if (!isset($input['model_id']) || intval($input['model_id']) <= 0) {
    sendResponse(false, 'Missing model_id', null, 400);
}

$modelId = intval($input['model_id']);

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
    $sourcePath = $uploadDir . $modelFilename;
    if (!file_exists($sourcePath)) sendResponse(false, 'Source model not found on disk', null, 404);

    $targetPath = $uploadDir . $base . '.usdz';

    // Allow a configurable command via env USDZ_CMD (must include {input} and {output})
    $cmdTemplate = getenv('USDZ_CMD') ?: null;

    // Helper to run command and check for output
    $runCmd = function($cmd) use ($targetPath) {
        $output = [];
        $exit = 1;
        exec($cmd . ' 2>&1', $output, $exit);
        return ['exit' => $exit, 'out' => implode("\n", $output)];
    };

    // If USDZ_CMD provided, use it
    if ($cmdTemplate) {
        if (strpos($cmdTemplate, '{input}') === false || strpos($cmdTemplate, '{output}') === false) {
            sendResponse(false, 'USDZ_CMD environment variable must contain {input} and {output} placeholders', null, 500);
        }
        $cmd = str_replace(['{input}','{output}'], [escapeshellarg($sourcePath), escapeshellarg($targetPath)], $cmdTemplate);
        $res = $runCmd($cmd);
        if ($res['exit'] === 0 && file_exists($targetPath)) {
            $host = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '');
            $usdzUrl = $host . '/furniture-ar/uploads/models/' . $base . '.usdz';
            sendResponse(true, 'Converted using USDZ_CMD', ['usdz_url' => $usdzUrl, 'output' => $res['out']]);
        } else {
            sendResponse(false, 'Converter failed: ' . $res['out'], null, 500);
        }
    }

    // Try to auto-detect 'usdzconvert' in PATH
    // On Windows 'where' can be used; on Unix 'which'
    $detectCmd = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? 'where usdzconvert' : 'which usdzconvert';
    $detOut = [];
    $detExit = 1;
    exec($detectCmd . ' 2>&1', $detOut, $detExit);
    if ($detExit === 0) {
        // usdzconvert appears available
        $cmd = 'usdzconvert ' . escapeshellarg($sourcePath) . ' ' . escapeshellarg($targetPath);
        $res = $runCmd($cmd);
        if ($res['exit'] === 0 && file_exists($targetPath)) {
            $host = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '');
            $usdzUrl = $host . '/furniture-ar/uploads/models/' . $base . '.usdz';
            sendResponse(true, 'Converted using usdzconvert', ['usdz_url' => $usdzUrl, 'output' => $res['out']]);
        } else {
            sendResponse(false, 'usdzconvert failed: ' . $res['out'], null, 500);
        }
    }

    // If we reach here, no converter configured/detected
    $message = "No converter available.\n" .
        "Set the environment variable USDZ_CMD to a command template (use {input} and {output}).\n" .
        "Example (usdzconvert): USDZ_CMD=usdzconvert {input} {output}\n" .
        "Example (Blender): USDZ_CMD=blender --background --python /path/to/export_usdz.py -- {input} {output}\n" .
        "Or install a converter on the server and ensure it's in PATH.";
    sendResponse(false, $message, null, 500);

} catch (Exception $ex) {
    sendResponse(false, 'Server error: ' . $ex->getMessage(), null, 500);
}

?>
