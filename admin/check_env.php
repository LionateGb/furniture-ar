<?php
// admin/check_env.php
// Simple page to display environment visibility for USDZ_CMD when served via Apache
// NOTE: This file intentionally does not require auth so you can access it from the browser

header('Content-Type: text/html; charset=UTF-8');

$usdCmd = getenv('USDZ_CMD');
$serverUsd = isset($_SERVER['USDZ_CMD']) ? $_SERVER['USDZ_CMD'] : null;
$path = getenv('PATH');
$phpSapi = php_sapi_name();

function esc($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Check USDZ_ENV</title>
    <style>body{font-family:Segoe UI,Arial,sans-serif;background:#f7f7f7;color:#222;padding:18px}pre{background:#fff;border:1px solid #ddd;padding:12px;overflow:auto}</style>
</head>
<body>
    <h2>USDZ environment visibility</h2>
    <p>This page shows whether Apache/PHP exposes the <code>USDZ_CMD</code> environment variable to PHP when accessed via the web server.</p>

    <h3>getenv('USDZ_CMD')</h3>
    <pre><?php echo esc($usdCmd !== false && $usdCmd !== null ? $usdCmd : '<not set>'); ?></pre>

    <h3>$_SERVER['USDZ_CMD']</h3>
    <pre><?php echo esc($serverUsd !== null ? $serverUsd : '<not set>'); ?></pre>

    <h3>PHP SAPI</h3>
    <pre><?php echo esc($phpSapi); ?></pre>

    <h3>PATH (first 200 chars)</h3>
    <pre><?php echo esc(substr($path ?? '',0,200)); ?><?php if(strlen($path ?? '')>200) echo '...'; ?></pre>

    <p>How to use:</p>
    <ol>
        <li>Open <code>http://localhost/furniture-ar/admin/check_env.php</code> in your browser.</li>
        <li>You should see the value you set with <code>SetEnv USDZ_CMD "..."</code> in Apache, or <code>&amp;lt;not set&gt;</code> if Apache does not expose it.</li>
        <li>If <code>&amp;lt;not set&gt;</code>, add the <code>SetEnv</code> line to your VirtualHost or <code>httpd.conf</code>, then restart Apache.</li>
    </ol>

    <p><a href="/furniture-ar/admin/">Back to Admin</a></p>
</body>
</html>
