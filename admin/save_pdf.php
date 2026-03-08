<?php
$response = ['success' => false];
$uploadDir = 'receipts/';
$fullPath = __DIR__ . '/' . $uploadDir;
$maxLifetimeSeconds = 1 * 60; // 60 minutes

// Create receipts folder if it doesn't exist
if (!is_dir($fullPath)) {
    mkdir($fullPath, 0755, true);
}

// Clean up old PDFs
foreach (glob($fullPath . "*.pdf") as $file) {
    if (is_file($file) && (time() - filemtime($file)) > $maxLifetimeSeconds) {
        unlink($file);
    }
}

if (isset($_FILES['pdf'])) {
    $fileName = basename($_FILES['pdf']['name']);
    $uploadPath = $uploadDir . $fileName; // relative path
    $fullUploadPath = $fullPath . $fileName; // full server path

    if (move_uploaded_file($_FILES['pdf']['tmp_name'], $fullUploadPath)) {
        $response['success'] = true;
        $response['url'] = $uploadPath . '?v=' . time(); // 👈 this forces fresh browser load
    } else {
        $response['error'] = 'Failed to move uploaded file.';
    }
    
} else {
    $response['error'] = 'No file uploaded.';
}

header('Content-Type: application/json');
echo json_encode($response);
