<?php
header('Content-Type: application/json');

// Debug: catch PHP errors and output JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);
set_exception_handler(function($e) {
    echo json_encode(['status' => 'error', 'message' => 'Exception: ' . $e->getMessage()]);
    exit;
});
set_error_handler(function($severity, $message, $file, $line) {
    echo json_encode(['status' => 'error', 'message' => "PHP Error: $message in $file on line $line"]);
    exit;
});

// Check POST input
$vendorName = $_POST['vendor_name'] ?? '';
$fileName   = $_POST['invoice_file'] ?? '';

if (!$vendorName || !$fileName) {
    echo json_encode(['status' => 'error', 'message' => 'Missing vendor_name or invoice_file']);
    exit;
}

// Build local path
$basePath  = __DIR__ . "/documents";
$vendorDir = $basePath . '/' . str_replace(' ', '_', $vendorName);
$filePath  = $vendorDir . '/' . $fileName;

if (!file_exists($filePath)) {
    echo json_encode(['status' => 'error', 'message' => "File not found: $filePath"]);
    exit;
}

// Load Google Client via Composer autoload
$autoloadCandidates = [
    __DIR__ . '/vendor/autoload.php',
    __DIR__ . '/gdrive/vendor/autoload.php', // fallback if libs in subfolder
];

$autoload = null;
foreach ($autoloadCandidates as $p) {
    if (file_exists($p)) { 
        $autoload = $p; 
        break; 
    }
}

if (!$autoload) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Composer autoloader not found. Run: composer require google/apiclient:^2.15'
    ]);
    exit;
}
require $autoload;

// Google Client Setup
putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/service_account.json');

$client = new Google_Client();
$client->useApplicationDefaultCredentials();
$client->addScope(Google_Service_Drive::DRIVE_FILE);

$service = new Google_Service_Drive($client);

// ✅ Use your shared folder ID directly
$folderId = '1pIWm8EpPlEL2BISEOPaFhUgTSZKKIyfN';  // <-- replace with your folder ID

try {
    // Upload file into shared folder
    $fileMetadata = new Google_Service_Drive_DriveFile([
        'name' => basename($filePath),
        'parents' => [$folderId]
    ]);

    $content = file_get_contents($filePath);

    $file = $service->files->create($fileMetadata, [
        'data' => $content,
        'mimeType' => mime_content_type($filePath),
        'uploadType' => 'multipart',
        'fields' => 'id, webViewLink'
    ]);

    if ($file && isset($file->id)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'File uploaded successfully',
            'viewLink' => $file->webViewLink
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to upload file to Google Drive']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Google API Exception: ' . $e->getMessage()]);
}