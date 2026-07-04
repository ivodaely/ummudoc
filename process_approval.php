<?php
session_start();
header('Content-Type: application/json');

// Access control
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taskId = trim($_POST['task_id'] ?? '');
    $action = trim($_POST['action'] ?? ''); // 'approve' or 'reject'
    $invoiceNumber = trim($_POST['invoice_number'] ?? '');
    $reason = trim($_POST['reason'] ?? ''); // For rejection

    // Validate inputs
    if (empty($taskId) || empty($action) || empty($invoiceNumber)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit;
    }

    if (!in_array($action, ['approve', 'reject'])) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        exit;
    }

    // Start transaction
    $con->begin_transaction();

    try {
        // Verify the task belongs to this user
        $checkSql = "SELECT assigned_user_id, status FROM tr_user_tasks WHERE task_id = ?";
        $checkStmt = $con->prepare($checkSql);
        $checkStmt->bind_param('i', $taskId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        $task = $checkResult->fetch_assoc();

        if (!$task) {
            throw new Exception('Task not found');
        }

        if ($task['assigned_user_id'] != $_SESSION['user_id']) {
            throw new Exception('You are not authorized to process this task');
        }

        if ($task['status'] !== 'Pending') {
            throw new Exception('This task has already been processed');
        }

        // Update task status
        $newStatus = ($action === 'approve') ? 'Approved' : 'Rejected';
        
        $updateTaskSql = "UPDATE tr_user_tasks SET status = ?, message = CONCAT(message, '\n\nUser Response: ', ?) WHERE task_id = ?";
        $updateTaskStmt = $con->prepare($updateTaskSql);
        
        $userResponse = $action === 'approve' ? 'Approved by user' : 'Rejected. Reason: ' . ($reason ?: 'No reason provided');
        $updateTaskStmt->bind_param('ssi', $newStatus, $userResponse, $taskId);
        
        if (!$updateTaskStmt->execute()) {
            throw new Exception('Failed to update task status: ' . $updateTaskStmt->error);
        }

        // Update invoice status
        $invoiceStatus = ($action === 'approve') ? 'Approved' : 'Rejected';
        $updateInvoiceSql = "UPDATE tr_invoices SET status = ? WHERE invoice_number = ?";
        $updateInvoiceStmt = $con->prepare($updateInvoiceSql);
        $updateInvoiceStmt->bind_param('ss', $invoiceStatus, $invoiceNumber);
        
        if (!$updateInvoiceStmt->execute()) {
            throw new Exception('Failed to update invoice status: ' . $updateInvoiceStmt->error);
        }

        // Log the action (optional - create tr_approval_log table if you want to keep history)
        $logSql = "INSERT INTO tr_approval_log (invoice_number, task_id, user_id, action, reason, action_date) 
                   VALUES (?, ?, ?, ?, ?, NOW())";
        
        // Check if log table exists, if not skip logging
        $tableCheck = $con->query("SHOW TABLES LIKE 'tr_approval_log'");
        if ($tableCheck && $tableCheck->num_rows > 0) {
            $logStmt = $con->prepare($logSql);
            $userId = $_SESSION['user_id'];
            $logStmt->bind_param('sisss', $invoiceNumber, $taskId, $userId, $action, $reason);
            $logStmt->execute();
        }

        // Commit transaction
        $con->commit();

        echo json_encode([
            'status' => 'success',
            'message' => ucfirst($action) . ' completed successfully',
            'new_status' => $newStatus
        ]);

    } catch (Exception $e) {
        // Rollback on error
        $con->rollback();
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }

    $con->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>