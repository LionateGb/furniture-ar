<?php
$url = 'http://localhost/furniture-ar/api/enqueue_conversion.php';
$data = json_encode(['model_id' => 18]);
$opts = [
  'http' => [
    'method' => 'POST',
    'header' => "Content-Type: application/json\r\nAuthorization: Bearer demo-token-123\r\n",
    'content' => $data,
    'ignore_errors' => true
  ]
];
$context = stream_context_create($opts);
$result = file_get_contents($url, false, $context);
echo $result . "\n";
?>