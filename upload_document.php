<?php
session_start();
require 'connect.php';

// Enable error reporting (development only)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $invoiceNumber = $_POST['invoice_number'] ?? '';
    $docType       = $_POST['doc_type'] ?? '';
    $file          = $_FILES['doc_file'] ?? null;

    if (!$invoiceNumber || !$docType || !$file) {
        die("⚠️ Missing parameters. Please provide invoice number, document type, and file.");
    }

    // Create upload directory: /documents/{invoice_number}/
    $uploadDir = __DIR__ . "/documents/" . $invoiceNumber;
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            die("⚠️ Failed to create upload directory: $uploadDir");
        }
    }

    $fileName     = basename($file['name']);
    $targetPath   = $uploadDir . "/" . $fileName;
    $relativePath = "documents/$invoiceNumber/$fileName";

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        // Save or update record in database
        $stmt = $con->prepare("
            INSERT INTO tr_invoice_documents (invoice_number, doc_type, doc_path)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE doc_path = VALUES(doc_path)
        ");
        if (!$stmt) {
            die("⚠️ SQL Prepare failed: " . $con->error);
        }

        $stmt->bind_param("sss", $invoiceNumber, $docType, $relativePath);

        if ($stmt->execute()) {
            $stmt->close();
            // Redirect back to list-invoices.php
            header("Location: list-invoices.php?success=1");
            exit();
        } else {
            $stmt->close();
            die("⚠️ Database error: " . $con->error);
        }
    } else {
        die("⚠️ Failed to move uploaded file to $targetPath");
    }
} else {
    echo "⚠️ Invalid request.";
}