<?php
header('Content-Type: application/json');
require 'connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $invoiceNo     = trim($_POST['invoice_number'] ?? '');
    $assignedUser  = trim($_POST['assigned_user'] ?? '');
    $message       = trim($_POST['message'] ?? '');

    // Validate inputs
    if ($invoiceNo === '' || $assignedUser === '') {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit;
    }

    // Insert task into tr_user_tasks
    $stmt = $con->prepare("
        INSERT INTO tr_user_tasks (invoice_number, assigned_user_id, message, status, created_at) 
        VALUES (?, ?, ?, 'Pending', NOW())
    ");
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Prepare failed: ' . $con->error]);
        exit;
    }

    $stmt->bind_param("sis", $invoiceNo, $assignedUser, $message);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }

    $stmt->close();
    $con->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}