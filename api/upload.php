<?php
// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    checkAuth();

    if (!isset($_FILES['model_file'])) {
        sendResponse(false, 'No model file uploaded', null, 400);
    }

    $file = $_FILES['model_file'];

    // Validate model file
    if ($file['error'] !== UPLOAD_ERR_OK) {
        sendResponse(false, 'Model file upload error: ' . $file['error'], null, 400);
    }

    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $fileSize = $file['size'];

    // Check file type
    if (!in_array($fileExt, $allowedModelTypes)) {
        sendResponse(false, 'Invalid model file type. Allowed: ' . implode(', ', $allowedModelTypes), null, 400);
    }

    // Check file size (50MB max for models)
    $maxSize = 50 * 1024 * 1024;
    if ($fileSize > $maxSize) {
        sendResponse(false, 'Model file too large. Max size: 50MB', null, 400);
    }

    // Create upload directory if it doesn't exist
    $uploadDir = '../uploads/models/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Generate safe filename for model
    $safeFilename = sanitizeFileName($file['name']);
    $targetPath = $uploadDir . $safeFilename;

    // Move uploaded model file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        $fileUrl = '/furniture-ar/uploads/models/' . $safeFilename;

        // Determine possible USDZ companion filename base
        $baseNoExtSafe = pathinfo($safeFilename, PATHINFO_FILENAME);
        $baseNoExtOrig = pathinfo($file['name'], PATHINFO_FILENAME);
        $usdzUrl = null;

        // If the client also uploaded a USDZ in the same request, handle it and save it using the safe base name
        if (isset($_FILES['usdz_file']) && $_FILES['usdz_file']['error'] === UPLOAD_ERR_OK) {
            $usdz = $_FILES['usdz_file'];
            $uExt = strtolower(pathinfo($usdz['name'], PATHINFO_EXTENSION));
            if ($uExt === 'usdz') {
                // USDZ size limit 100MB
                $maxUsdz = 100 * 1024 * 1024;
                if ($usdz['size'] <= $maxUsdz) {
                    $usdzTarget = $uploadDir . $baseNoExtSafe . '.usdz';
                    if (move_uploaded_file($usdz['tmp_name'], $usdzTarget)) {
                        $usdzUrl = '/furniture-ar/uploads/models/' . $baseNoExtSafe . '.usdz';
                    }
                }
            }
        }

        // If no USDZ was uploaded with the request, check for existing companion files
        if (!$usdzUrl) {
            $possibleUsdz1 = $uploadDir . $baseNoExtSafe . '.usdz';
            $possibleUsdz2 = $uploadDir . $baseNoExtOrig . '.usdz';
            if (file_exists($possibleUsdz1)) {
                $usdzUrl = '/furniture-ar/uploads/models/' . $baseNoExtSafe . '.usdz';
            } elseif (file_exists($possibleUsdz2)) {
                $usdzUrl = '/furniture-ar/uploads/models/' . $baseNoExtOrig . '.usdz';
            }
        }

        sendResponse(true, 'Model uploaded successfully', [
            'filename' => $safeFilename,
            'original_name' => $file['name'],
            'url' => $fileUrl,
            'usdz_url' => $usdzUrl,
            'file_size' => $fileSize,
            'file_format' => strtoupper($fileExt)
        ]);
    } else {
        sendResponse(false, 'Failed to save model file', null, 500);
    }
}
            'original_name' => $file['name'],
            'url' => $fileUrl,
            'usdz_url' => $usdzUrl,
            'file_size' => $fileSize,
            'file_format' => strtoupper($fileExt)
        ]);
    } else {
        sendResponse(false, 'Failed to save file', null, 500);
    }
}
?>