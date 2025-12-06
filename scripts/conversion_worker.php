<?php
// CLI worker: polls conversion_queue for pending jobs and runs USDZ_CMD or usdzconvert
// Usage: php scripts/conversion_worker.php [--once]

chdir(__DIR__ . '/..');
require_once __DIR__ . '/../config/database.php';

$runOnce = in_array('--once', $argv);
$pollInterval = 10; // seconds between polls

function logmsg($msg) {
    echo '[' . date('Y-m-d H:i:s') . "] $msg\n";
}

$database = new Database();
$db = $database->getConnection();
if (!$db) {
    logmsg("Database connection failed");
    exit(1);
}

while (true) {
    // Find one pending job
    $q = $db->prepare("SELECT * FROM conversion_queue WHERE status = 'pending' ORDER BY requested_at ASC LIMIT 1");
    $q->execute();
    $job = $q->fetch(PDO::FETCH_ASSOC);
    if (!$job) {
        if ($runOnce) break;
        sleep($pollInterval);
        continue;
    }
    $jobId = $job['id'];
    $modelId = $job['model_id'];
    logmsg("Processing job #$jobId for model $modelId");
    // Mark as processing
    $db->prepare("UPDATE conversion_queue SET status='processing', started_at=NOW() WHERE id=?")->execute([$jobId]);
    // Get model info
    $q2 = $db->prepare('SELECT model_filename FROM furniture_models WHERE id = ? LIMIT 1');
    $q2->execute([$modelId]);
    $row = $q2->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        $db->prepare("UPDATE conversion_queue SET status='error', finished_at=NOW(), log=? WHERE id=?")
            ->execute(["Model not found", $jobId]);
        continue;
    }
    $modelFilename = $row['model_filename'];
    $base = pathinfo($modelFilename, PATHINFO_FILENAME);
    $uploadDir = __DIR__ . '/../uploads/models/';
    $sourcePath = $uploadDir . $modelFilename;
    $targetPath = $uploadDir . $base . '.usdz';
    if (!file_exists($sourcePath)) {
        $db->prepare("UPDATE conversion_queue SET status='error', finished_at=NOW(), log=? WHERE id=?")
            ->execute(["Source model not found: $sourcePath", $jobId]);
        continue;
    }
    $cmdTemplate = getenv('USDZ_CMD') ?: null;
    $runCmd = function($cmd) {
        $out = [];
        $exit = 1;
        exec($cmd . ' 2>&1', $out, $exit);
        return ["exit" => $exit, "out" => implode("\n", $out)];
    };
    $log = '';
    $success = false;
    $usdzUrl = null;
    if ($cmdTemplate) {
        if (strpos($cmdTemplate, '{input}') === false || strpos($cmdTemplate, '{output}') === false) {
            $log = "USDZ_CMD must contain {input} and {output}";
        } else {
            $cmd = str_replace(['{input}','{output}'], [escapeshellarg($sourcePath), escapeshellarg($targetPath)], $cmdTemplate);
            $res = $runCmd($cmd);
            $log = $res['out'];
            if ($res['exit'] === 0 && file_exists($targetPath)) {
                $success = true;
                $host = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '');
                $usdzUrl = '/furniture-ar/uploads/models/' . $base . '.usdz';
            }
        }
    } else {
        // Try usdzconvert in PATH
        $detectCmd = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? 'where usdzconvert' : 'which usdzconvert';
        $detOut = [];
        $detExit = 1;
        exec($detectCmd . ' 2>&1', $detOut, $detExit);
        if ($detExit === 0) {
            $cmd = 'usdzconvert ' . escapeshellarg($sourcePath) . ' ' . escapeshellarg($targetPath);
            $res = $runCmd($cmd);
            $log = $res['out'];
            if ($res['exit'] === 0 && file_exists($targetPath)) {
                $success = true;
                $host = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '');
                $usdzUrl = '/furniture-ar/uploads/models/' . $base . '.usdz';
            }
        } else {
            $log = "No converter available. Set USDZ_CMD or install usdzconvert.";
        }
    }
    if ($success) {
        $db->prepare("UPDATE conversion_queue SET status='success', finished_at=NOW(), log=?, usdz_url=? WHERE id=?")
            ->execute([$log, $usdzUrl, $jobId]);
        logmsg("Job #$jobId succeeded: $usdzUrl");
    } else {
        $db->prepare("UPDATE conversion_queue SET status='error', finished_at=NOW(), log=? WHERE id=?")
            ->execute([$log, $jobId]);
        logmsg("Job #$jobId failed");
    }
    if ($runOnce) break;
}
logmsg("Worker exiting");
