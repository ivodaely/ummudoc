<?php
session_start();

// Access control
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 403 Forbidden');
    exit('Unauthorized access');
}

require 'connect.php';

$invoiceNumber = $_GET['invoice_number'] ?? '';
$format = $_GET['format'] ?? 'json';

if (empty($invoiceNumber)) {
    header('HTTP/1.1 400 Bad Request');
    exit('Invoice number is required');
}

// Fetch invoice header data
$invoiceSql = "
    SELECT 
        ti.*,
        mv.company_name,
        mv.industry_type,
        mv.company_taxnumber,
        mv.company_bank_no,
        mv.company_bank_name,
        mu.email as vendor_email
    FROM tr_invoices ti
    LEFT JOIN ms_vendor mv ON mv.company_id = ti.company_id
    LEFT JOIN ms_user mu ON mu.user_id = ti.user_id
    WHERE ti.invoice_number = ?
";

$stmt = $con->prepare($invoiceSql);
$stmt->bind_param('s', $invoiceNumber);
$stmt->execute();
$invoiceResult = $stmt->get_result();
$invoice = $invoiceResult->fetch_assoc();

if (!$invoice) {
    header('HTTP/1.1 404 Not Found');
    exit('Invoice not found');
}

// Fetch invoice line items
$detailSql = "
    SELECT 
        po_number,
        item_description,
        price
    FROM tr_invoice_detail
    WHERE invoice_number = ?
    ORDER BY invoice_detail_id
";

$stmt = $con->prepare($detailSql);
$stmt->bind_param('s', $invoiceNumber);
$stmt->execute();
$detailResult = $stmt->get_result();

$lineItems = [];
while ($row = $detailResult->fetch_assoc()) {
    $lineItems[] = $row;
}

// Fetch documents
$docSql = "
    SELECT 
        doc_type,
        doc_name,
        doc_path,
        uploaded_at
    FROM tr_invoice_documents
    WHERE invoice_number = ?
    ORDER BY uploaded_at
";

$stmt = $con->prepare($docSql);
$stmt->bind_param('s', $invoiceNumber);
$stmt->execute();
$docResult = $stmt->get_result();

$documents = [];
while ($row = $docResult->fetch_assoc()) {
    $documents[] = $row;
}

// Fetch approval/task info
$taskSql = "
    SELECT 
        tut.status as task_status,
        tut.message,
        tut.created_at,
        mu.email as assigned_to
    FROM tr_user_tasks tut
    LEFT JOIN ms_user mu ON mu.user_id = tut.assigned_user_id
    WHERE tut.invoice_number = ?
    ORDER BY tut.created_at DESC
    LIMIT 1
";

$stmt = $con->prepare($taskSql);
$stmt->bind_param('s', $invoiceNumber);
$stmt->execute();
$taskResult = $stmt->get_result();
$taskInfo = $taskResult->fetch_assoc();

// Prepare complete data structure
$exportData = [
    'invoice_header' => [
        'invoice_number' => $invoice['invoice_number'],
        'invoice_date' => $invoice['invoice_date'],
        'due_date' => $invoice['due_date'],
        'status' => $invoice['status'],
        'currency' => $invoice['currency'],
        'subtotal' => $invoice['sub_amount'],
        'tax_amount' => $invoice['tax_amount'],
        'total_amount' => $invoice['total_amount'],
        'discount' => $invoice['total_discount'],
        'tax_percent' => $invoice['tax_percent'],
        'quantity_uom' => $invoice['quantity_uom'],
        'do_number' => $invoice['do_number'],
        'payment_terms' => $invoice['payment_terms'],
        'bank_info' => $invoice['bank_info']
    ],
    'vendor_info' => [
        'company_name' => $invoice['company_name'],
        'vendor_name' => $invoice['vendor_name'],
        'vendor_address' => $invoice['vendor_address'],
        'vendor_phone' => $invoice['vendor_phone'],
        'vendor_email' => $invoice['vendor_email'],
        'industry_type' => $invoice['industry_type'],
        'tax_number' => $invoice['company_taxnumber'],
        'bank_account' => $invoice['company_bank_no'],
        'bank_name' => $invoice['company_bank_name']
    ],
    'buyer_info' => [
        'buyer_name' => $invoice['buyer_name'],
        'buyer_address' => $invoice['buyer_address']
    ],
    'line_items' => $lineItems,
    'documents' => $documents,
    'approval_info' => $taskInfo
];

// Export based on format
if ($format === 'json') {
    // JSON Export
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="invoice_' . $invoiceNumber . '.json"');
    echo json_encode($exportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} elseif ($format === 'excel') {
    // Excel Export (HTML table format that Excel can read)
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="invoice_' . $invoiceNumber . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
    echo '<head>';
    echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
    echo '<xml>';
    echo '<x:ExcelWorkbook>';
    echo '<x:ExcelWorksheets>';
    echo '<x:ExcelWorksheet>';
    echo '<x:Name>Invoice ' . htmlspecialchars($invoiceNumber) . '</x:Name>';
    echo '<x:WorksheetOptions><x:Print><x:ValidPrinterInfo/></x:Print></x:WorksheetOptions>';
    echo '</x:ExcelWorksheet>';
    echo '</x:ExcelWorksheets>';
    echo '</x:ExcelWorkbook>';
    echo '</xml>';
    echo '</head>';
    echo '<body>';
    
    // Invoice Header Section
    echo '<h2>INVOICE DETAILS</h2>';
    echo '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
    echo '<tr style="background-color: #667eea; color: white; font-weight: bold;">';
    echo '<th colspan="2">Invoice Information</th>';
    echo '</tr>';
    
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Invoice Number</td><td>' . htmlspecialchars($invoice['invoice_number']) . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Invoice Date</td><td>' . htmlspecialchars($invoice['invoice_date']) . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Due Date</td><td>' . htmlspecialchars($invoice['due_date']) . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Status</td><td>' . htmlspecialchars($invoice['status']) . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Currency</td><td>' . htmlspecialchars($invoice['currency'] ?? 'N/A') . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Subtotal</td><td>' . number_format($invoice['sub_amount'], 2) . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Tax Amount</td><td>' . number_format($invoice['tax_amount'], 2) . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Total Amount</td><td>' . number_format($invoice['total_amount'], 2) . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Discount</td><td>' . number_format($invoice['total_discount'], 2) . '</td></tr>';
    echo '</table>';
    
    echo '<br/><br/>';
    
    // Vendor Information
    echo '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
    echo '<tr style="background-color: #11998e; color: white; font-weight: bold;">';
    echo '<th colspan="2">Vendor Information</th>';
    echo '</tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Company Name</td><td>' . htmlspecialchars($invoice['company_name'] ?? 'N/A') . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Vendor Name</td><td>' . htmlspecialchars($invoice['vendor_name'] ?? 'N/A') . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Address</td><td>' . htmlspecialchars($invoice['vendor_address'] ?? 'N/A') . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Phone</td><td>' . htmlspecialchars($invoice['vendor_phone'] ?? 'N/A') . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Email</td><td>' . htmlspecialchars($invoice['vendor_email'] ?? 'N/A') . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Tax Number</td><td>' . htmlspecialchars($invoice['company_taxnumber'] ?? 'N/A') . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Bank Account</td><td>' . htmlspecialchars($invoice['company_bank_no'] ?? 'N/A') . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Bank Name</td><td>' . htmlspecialchars($invoice['company_bank_name'] ?? 'N/A') . '</td></tr>';
    echo '</table>';
    
    echo '<br/><br/>';
    
    // Buyer Information
    echo '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
    echo '<tr style="background-color: #4facfe; color: white; font-weight: bold;">';
    echo '<th colspan="2">Buyer Information</th>';
    echo '</tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Buyer Name</td><td>' . htmlspecialchars($invoice['buyer_name'] ?? 'N/A') . '</td></tr>';
    echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Address</td><td>' . htmlspecialchars($invoice['buyer_address'] ?? 'N/A') . '</td></tr>';
    echo '</table>';
    
    echo '<br/><br/>';
    
    // Line Items
    echo '<h3>LINE ITEMS</h3>';
    echo '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
    echo '<tr style="background-color: #667eea; color: white; font-weight: bold;">';
    echo '<th>No</th>';
    echo '<th>PO Number</th>';
    echo '<th>Description</th>';
    echo '<th>Price</th>';
    echo '</tr>';
    
    if (!empty($lineItems)) {
        $no = 1;
        foreach ($lineItems as $item) {
            echo '<tr>';
            echo '<td>' . $no++ . '</td>';
            echo '<td>' . htmlspecialchars($item['po_number'] ?? '-') . '</td>';
            echo '<td>' . htmlspecialchars($item['item_description'] ?? '-') . '</td>';
            echo '<td>' . number_format($item['price'], 2) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="4" style="text-align: center;">No line items found</td></tr>';
    }
    echo '</table>';
    
    echo '<br/><br/>';
    
    // Documents
    echo '<h3>DOCUMENTS</h3>';
    echo '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
    echo '<tr style="background-color: #11998e; color: white; font-weight: bold;">';
    echo '<th>No</th>';
    echo '<th>Document Type</th>';
    echo '<th>File Name</th>';
    echo '<th>Uploaded At</th>';
    echo '</tr>';
    
    if (!empty($documents)) {
        $no = 1;
        foreach ($documents as $doc) {
            echo '<tr>';
            echo '<td>' . $no++ . '</td>';
            echo '<td>' . htmlspecialchars($doc['doc_type']) . '</td>';
            echo '<td>' . htmlspecialchars($doc['doc_name'] ?? basename($doc['doc_path'])) . '</td>';
            echo '<td>' . htmlspecialchars($doc['uploaded_at']) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="4" style="text-align: center;">No documents uploaded</td></tr>';
    }
    echo '</table>';
    
    echo '<br/><br/>';
    
    // Approval Info
    if ($taskInfo) {
        echo '<h3>APPROVAL INFORMATION</h3>';
        echo '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
        echo '<tr style="background-color: #f093fb; color: white; font-weight: bold;">';
        echo '<th colspan="2">Task Status</th>';
        echo '</tr>';
        echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Status</td><td>' . htmlspecialchars($taskInfo['task_status']) . '</td></tr>';
        echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Assigned To</td><td>' . htmlspecialchars($taskInfo['assigned_to'] ?? 'N/A') . '</td></tr>';
        echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Message</td><td>' . htmlspecialchars($taskInfo['message'] ?? 'N/A') . '</td></tr>';
        echo '<tr><td style="background-color: #f0f0f0; font-weight: bold;">Created At</td><td>' . htmlspecialchars($taskInfo['created_at']) . '</td></tr>';
        echo '</table>';
    }
    
    echo '<br/><br/>';
    echo '<p style="font-size: 10px; color: #666;">Generated on ' . date('Y-m-d H:i:s') . ' by Intelligent Document Platform</p>';
    
    echo '</body>';
    echo '</html>';
    
} else {
    header('HTTP/1.1 400 Bad Request');
    exit('Invalid format specified');
}

$stmt->close();
$con->close();
?>