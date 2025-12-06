<?php
// CLI helper: convert_model.php
// Usage: php convert_model.php <model_id>
// This script uses the same conversion strategy as api/convert.php but is usable from CLI

chdir(__DIR__ . '/..');
require_once __DIR__ . '/../config/database.php';

if ($argc < 2) {
    echo "Usage: php convert_model.php <model_id>\n";
    exit(2);
}

$modelId = intval($argv[1]);
if ($modelId <= 0) {
    echo "Invalid model_id\n";
    exit(2);
}

$database = new Database();
$db = $database->getConnection();
if (!$db) {
    echo "Database connection failed\n";
    exit(1);
}

try {
    $q = $db->prepare('SELECT model_filename FROM furniture_models WHERE id = :id LIMIT 1');
    $q->bindParam(':id', $modelId);
    $q->execute();
    $row = $q->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        echo "Model not found\n";
        exit(3);
    }

    $modelFilename = $row['model_filename'];
    $base = pathinfo($modelFilename, PATHINFO_FILENAME);
    $uploadDir = __DIR__ . '/../uploads/models/';
    $sourcePath = $uploadDir . $modelFilename;
    if (!file_exists($sourcePath)) {
        echo "Source model not found at: $sourcePath\n";
        exit(4);
    }

    $targetPath = $uploadDir . $base . '.usdz';

    $cmdTemplate = getenv('USDZ_CMD') ?: null;

    $runCmd = function($cmd) {
        echo "Running: $cmd\n";
        $out = [];
        $exit = 1;
        exec($cmd . ' 2>&1', $out, $exit);
        echo implode("\n", $out) . "\n";
        return $exit === 0;
    };

    if ($cmdTemplate) {
        if (strpos($cmdTemplate, '{input}') === false || strpos($cmdTemplate, '{output}') === false) {
            echo "USDZ_CMD must contain {input} and {output}\n";
            exit(5);
        }
        $cmd = str_replace(['{input}','{output}'], [escapeshellarg($sourcePath), escapeshellarg($targetPath)], $cmdTemplate);
        if ($runCmd($cmd)) {
            echo "Converted to: $targetPath\n";
            exit(0);
        } else {
            echo "Conversion failed\n";
            exit(6);
        }
    }

    // Try to detect usdzconvert
    $detectCmd = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? 'where usdzconvert' : 'which usdzconvert';
    $detOut = [];
    $detExit = 1;
    exec($detectCmd . ' 2>&1', $detOut, $detExit);
    if ($detExit === 0) {
        $cmd = 'usdzconvert ' . escapeshellarg($sourcePath) . ' ' . escapeshellarg($targetPath);
        if ($runCmd($cmd)) {
            echo "Converted to: $targetPath\n";
            exit(0);
        } else {
            echo "usdzconvert failed\n";
            exit(7);
        }
    }

    echo "No converter available. Set USDZ_CMD or install a converter (usdzconvert).\n";
    exit(8);

} catch (Exception $ex) {
    echo 'Error: ' . $ex->getMessage() . "\n";
    exit(9);
}

?>
