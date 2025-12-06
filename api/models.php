<?php
include_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// GET - Get all furniture models
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $query = "SELECT 
                fm.*, 
                c.name as category_name,
                c.icon as category_icon
              FROM furniture_models fm
              LEFT JOIN categories c ON fm.category_id = c.id
              WHERE fm.is_active = 1
              ORDER BY fm.created_at DESC";

    $stmt = $db->prepare($query);
    $stmt->execute();

    $models = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Determine thumbnail URL per-row
        $thumbnailUrl = null;
        if (!empty($row['thumbnail_url'])) {
            $thumbnailUrl = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '') . $row['thumbnail_url'];
        } else {
            $baseName = pathinfo($row['model_url'], PATHINFO_BASENAME);
            $possiblePng = __DIR__ . '/../uploads/thumbnails/' . $baseName . '.png';
            $possibleSvg = __DIR__ . '/../uploads/thumbnails/' . $baseName . '.svg';
            if (file_exists($possiblePng)) {
                $thumbnailUrl = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '') . '/furniture-ar/uploads/thumbnails/' . $baseName . '.png';
            } elseif (file_exists($possibleSvg)) {
                $thumbnailUrl = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '') . '/furniture-ar/uploads/thumbnails/' . $baseName . '.svg';
            }
        }

        // Check for USDZ companion (iOS Quick Look)
        $usdzUrl = null;
        $baseNoExt = pathinfo($row['model_filename'], PATHINFO_FILENAME);
        $possibleUsdz = __DIR__ . '/../uploads/models/' . $baseNoExt . '.usdz';
        if (file_exists($possibleUsdz)) {
            $usdzUrl = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '') . '/furniture-ar/uploads/models/' . $baseNoExt . '.usdz';
        }

        $models[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'description' => $row['description'],
            'category' => [
                'id' => $row['category_id'],
                'name' => $row['category_name'],
                'icon' => $row['category_icon']
            ],
            'model_filename' => $row['model_filename'],
            'model_url' => $row['model_url'],
            'thumbnail_url' => $thumbnailUrl,
            'usdz_url' => $usdzUrl,
            'file_format' => $row['file_format'],
            'file_size' => $row['file_size'],
            'price' => $row['price'],
            'width' => $row['width'],
            'height' => $row['height'],
            'depth' => $row['depth'],
            'created_at' => $row['created_at'],
            'is_active' => $row['is_active']
        ];
    }

    sendResponse(true, 'Models retrieved successfully', $models);
}

// POST - Add new model (Admin only)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    checkAuth();
    // read JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        sendResponse(false, 'Invalid JSON payload', null, 400);
    }
    
    // Validate required fields
    $required = ['name', 'description', 'category_id', 'model_url', 'file_format', 'file_size'];
    foreach ($required as $field) {
        if (!isset($input[$field]) || $input[$field] === '') {
            sendResponse(false, "Missing required field: $field", null, 400);
        }
    }
    
    try {
        $query = "INSERT INTO furniture_models 
                  (name, description, category_id, model_filename, model_url, file_format, file_size, price, width, height, depth, created_at, is_active) 
                  VALUES 
                  (:name, :description, :category_id, :model_filename, :model_url, :file_format, :file_size, :price, :width, :height, :depth, NOW(), 1)";

        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':description', $input['description']);
        $stmt->bindParam(':category_id', $input['category_id']);
        $stmt->bindParam(':model_filename', $input['model_filename']);
        $stmt->bindParam(':model_url', $input['model_url']);
        $stmt->bindParam(':file_format', $input['file_format']);
        $stmt->bindParam(':file_size', $input['file_size']);
        $price = isset($input['price']) ? $input['price'] : 0;
        $stmt->bindParam(':price', $price);
        $width = isset($input['width']) ? $input['width'] : 0;
        $height = isset($input['height']) ? $input['height'] : 0;
        $depth = isset($input['depth']) ? $input['depth'] : 0;
        $stmt->bindParam(':width', $width);
        $stmt->bindParam(':height', $height);
        $stmt->bindParam(':depth', $depth);

        if ($stmt->execute()) {
            $insertId = $db->lastInsertId();
            // Return the created model
            $stmt2 = $db->prepare("SELECT * FROM furniture_models WHERE id = :id LIMIT 1");
            $stmt2->bindParam(':id', $insertId);
            $stmt2->execute();
            $created = $stmt2->fetch(PDO::FETCH_ASSOC);

            sendResponse(true, 'Model saved successfully', $created, 201);
        } else {
            sendResponse(false, 'Failed to save model', null, 500);
        }
    } catch (Exception $ex) {
        sendResponse(false, 'Server error: ' . $ex->getMessage(), null, 500);
    }
}

// DELETE - remove a model (admin)
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    checkAuth();

    $input = json_decode(file_get_contents('php://input'), true);
    $id = isset($input['id']) ? intval($input['id']) : 0;
    if ($id <= 0) sendResponse(false, 'Invalid id', null, 400);

    try {
        // Get model info first
        $q = $db->prepare('SELECT model_filename, model_url, thumbnail_url FROM furniture_models WHERE id = :id LIMIT 1');
        $q->bindParam(':id', $id);
        $q->execute();
        $row = $q->fetch(PDO::FETCH_ASSOC);
        if (!$row) sendResponse(false, 'Model not found', null, 404);

        // Delete DB row
        $del = $db->prepare('DELETE FROM furniture_models WHERE id = :id');
        $del->bindParam(':id', $id);
        if ($del->execute()) {
            // Attempt to unlink files (ignore failures)
            if (!empty($row['model_url'])) {
                $modelPath = __DIR__ . '/../' . ltrim($row['model_url'], '/');
                if (file_exists($modelPath)) @unlink($modelPath);
            }
            // try standard thumbnail names
            $base = pathinfo($row['model_filename'], PATHINFO_BASENAME);
            $png = __DIR__ . '/../uploads/thumbnails/' . $base . '.png';
            $svg = __DIR__ . '/../uploads/thumbnails/' . $base . '.svg';
            if (file_exists($png)) @unlink($png);
            if (file_exists($svg)) @unlink($svg);

            sendResponse(true, 'Model deleted', null, 200);
        } else {
            sendResponse(false, 'Failed to delete model', null, 500);
        }
    } catch (Exception $ex) {
        sendResponse(false, 'Server error: ' . $ex->getMessage(), null, 500);
    }
}

// PUT - update model metadata (admin)
if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    checkAuth();

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input) || empty($input['id'])) {
        sendResponse(false, 'Invalid payload', null, 400);
    }

    $id = intval($input['id']);
    $fields = [];
    $allowed = ['name','description','category_id','price','width','height','depth','is_active'];
    foreach ($allowed as $f) {
        if (isset($input[$f])) {
            $fields[$f] = $input[$f];
        }
    }

    if (count($fields) === 0) sendResponse(false, 'No updatable fields provided', null, 400);

    try {
        $set = [];
        foreach ($fields as $k => $v) {
            $set[] = "$k = :$k";
        }
        $sql = 'UPDATE furniture_models SET ' . implode(', ', $set) . ' WHERE id = :id';
        $stmt = $db->prepare($sql);
        foreach ($fields as $k => $v) {
            if (in_array($k, ['price','width','height','depth','category_id','is_active'])) {
                $stmt->bindValue(':' . $k, $v);
            } else {
                $stmt->bindValue(':' . $k, $v);
            }
        }
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $q = $db->prepare('SELECT * FROM furniture_models WHERE id = :id LIMIT 1');
            $q->bindParam(':id', $id);
            $q->execute();
            $row = $q->fetch(PDO::FETCH_ASSOC);
            sendResponse(true, 'Model updated', $row, 200);
        } else {
            sendResponse(false, 'Failed to update model', null, 500);
        }
    } catch (Exception $ex) {
        sendResponse(false, 'Server error: ' . $ex->getMessage(), null, 500);
    }
}
?>
