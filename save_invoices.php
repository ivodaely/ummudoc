<?php
session_start();
require_once "connect.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Unauthorized. Please login."]);
    exit;
}

function normalizeLineItems($lineItems) {
    $normalized = [];
    foreach ($lineItems as $item) {
        $normalized[] = [
            'PO_Number'    => $item['PO_Number'] ?? ($item['po_number'] ?? null),
            'Description'  => $item['Description'] ?? ($item['description'] ?? null),
            'Amount'       => $item['Amount'] ?? ($item['price'] ?? null),
        ];
    }
    return $normalized;
}

function safeDate($dateStr, $fallback = null) {
    if (!$dateStr) return $fallback ?? date('Y-m-d');
    $ts = strtotime($dateStr);
    return $ts ? date('Y-m-d', $ts) : ($fallback ?? date('Y-m-d'));
}

function sanitizePrice($value) {
    if (!$value || $value === '-' || strtolower(trim($value)) === 'null') {
        return 0;
    }
    $clean = preg_replace('/[^\d.\-]/', '', $value);
    return is_numeric($clean) ? (float)$clean : 0;
}

if (!isset($_POST['data']) || !isset($_FILES['spk_file'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required POST parameters"]);
    exit;
}

$data = json_decode($_POST['data'], true);
if (!$data) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid JSON data"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$sqlUser = "SELECT email, company_id FROM ms_user WHERE user_id = ?";
$stmtUser = $con->prepare($sqlUser);
$stmtUser->bind_param("i", $user_id);
$stmtUser->execute();
$resUser = $stmtUser->get_result();
$user = $resUser->fetch_assoc();
$stmtUser->close();

if (!$user) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "User not found"]);
    exit;
}

$company_id = (int)$user['company_id'];
$email = $user['email'];

$invoice_number  = $data['invoice_number'] ?? uniqid("INV");
$invoice_date    = safeDate($data['invoice_date']);
$due_date        = safeDate($data['Payment_Due_Date'], date('Y-m-d', strtotime('+30 days')));
$status          = "on review";

$sub_amount      = sanitizePrice($data['sub_amount'] ?? null);
$tax_amount      = sanitizePrice($data['tax_amount'] ?? null);
$total_amount    = sanitizePrice($data['total_amount'] ?? null);
$total_discount  = sanitizePrice($data['total_discount'] ?? null);

$stmt = $con->prepare("
    INSERT INTO tr_invoices 
    (invoice_number, invoice_date, due_date, status, company_id, created_by, user_id, sub_amount, tax_amount, total_amount, total_discount) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE 
        invoice_date = VALUES(invoice_date), 
        due_date = VALUES(due_date), 
        status = VALUES(status),
        user_id = VALUES(user_id),
        sub_amount = VALUES(sub_amount),
        tax_amount = VALUES(tax_amount),
        total_amount = VALUES(total_amount),
        total_discount = VALUES(total_discount)
");

$stmt->bind_param(
    "ssssisidddd",
    $invoice_number,
    $invoice_date,
    $due_date,
    $status,
    $company_id,
    $email,
    $user_id,
    $sub_amount,
    $tax_amount,
    $total_amount,
    $total_discount
);
$stmt->execute();
$stmt->close();

if (!empty($data['line_items'])) {
    $lineItems = normalizeLineItems($data['line_items']);
    $stmtDetail = $con->prepare("
        INSERT INTO tr_invoice_detail (invoice_number, po_number, item_description, price)
        VALUES (?, ?, ?, ?)
    ");
    foreach ($lineItems as $item) {
        $po_number   = $item['PO_Number'] ?? null;
        $description = $item['Description'] ?? null;
        $price       = sanitizePrice($item['Amount'] ?? null);
        $stmtDetail->bind_param("sssd", $invoice_number, $po_number, $description, $price);
        $stmtDetail->execute();
    }
    $stmtDetail->close();
}

$file = $_FILES['spk_file'];
$vendor = preg_replace('/[^A-Za-z0-9_\-]/', '_', $data['seller_name'] ?? 'UnknownVendor');
$uploadDir = __DIR__ . "/documents/" . $vendor;
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$filePath = $uploadDir . "/" . $invoice_number . "." . $ext;

if (move_uploaded_file($file['tmp_name'], $filePath)) {
    $stmtDoc = $con->prepare("
        INSERT INTO tr_invoice_documents (invoice_number, doc_type, doc_path)
        VALUES (?, ?, ?)
    ");
    $docType = "Invoice";
    $relPath = "documents/" . $vendor . "/" . $invoice_number . "." . $ext;
    $stmtDoc->bind_param("sss", $invoice_number, $docType, $relPath);
    $stmtDoc->execute();
    $stmtDoc->close();

    echo json_encode(["status" => "success", "redirect" => "list_invoices.php"]);
    exit;
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Failed to save uploaded file"]);
    exit;
}