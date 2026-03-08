<?php
$response = ['success' => false];
$uploadDir = 'receipts/';
$fullPath = __DIR__ . '/' . $uploadDir;
$maxLifetimeSeconds = 60 * 60 * 24 * 7; // 7 days

if (!is_dir($fullPath)) {
    mkdir($fullPath, 0755, true);
}

foreach (glob($fullPath . "*.pdf") as $file) {
    if (is_file($file) && (time() - filemtime($file)) > $maxLifetimeSeconds) {
        unlink($file);
    }
}

function buildPdfName($receiptNo)
{
    $safe = preg_replace('/[^A-Za-z0-9._-]/', '', (string)$receiptNo);
    return $safe === '' ? '' : $safe . '.pdf';
}

$action = $_GET['action'] ?? '';

if ($action === 'existing') {
    $fileName = buildPdfName($_GET['receipt_no'] ?? '');
    if ($fileName === '') {
        $response['error'] = 'Invalid receipt number.';
    } else {
        $fullUploadPath = $fullPath . $fileName;
        $response['success'] = true;
        $response['exists'] = is_file($fullUploadPath);
        if ($response['exists']) {
            $response['url'] = $uploadDir . $fileName . '?v=' . filemtime($fullUploadPath);
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

if (!isset($_FILES['pdf'])) {
    $response['error'] = 'No file uploaded.';
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

$fileName = basename($_FILES['pdf']['name']);
$fileName = preg_replace('/[^A-Za-z0-9._-]/', '', $fileName);

if ($fileName === '' || strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) !== 'pdf') {
    $response['error'] = 'Invalid file name.';
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

$uploadPath = $uploadDir . $fileName;
$fullUploadPath = $fullPath . $fileName;

if (move_uploaded_file($_FILES['pdf']['tmp_name'], $fullUploadPath)) {
    $response['success'] = true;
    $response['url'] = $uploadPath . '?v=' . time();
} else {
    $response['error'] = 'Failed to move uploaded file.';
}

header('Content-Type: application/json');
echo json_encode($response);
