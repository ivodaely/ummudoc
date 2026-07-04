<?php
require 'connect.php';

if (!isset($_GET['invoice_number'])) {
    echo json_encode([]);
    exit;
}

$invoiceNo = $_GET['invoice_number'];

$sql = "SELECT po_number, item_description, price 
        FROM tr_invoice_detail 
        WHERE invoice_number = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $invoiceNo);
$stmt->execute();
$res = $stmt->get_result();

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}
$stmt->close();

header('Content-Type: application/json');
echo json_encode($data);