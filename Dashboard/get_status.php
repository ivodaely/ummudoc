<?php
include 'connect.php';

if (!isset($_GET['id'])) {
    echo json_encode(['status' => 'Error', 'reviewer' => 'Invalid ID']);
    exit;
}

$voucherId = intval($_GET['id']);

$query = "
    SELECT va.approve_status, dp.nama AS reviewer_name
    FROM voucher_approval va
    LEFT JOIN db_pekerja dp ON va.reviewer_id = dp.nomor
    WHERE va.voucher_id = ?
    LIMIT 1
";

$stmt = $con->prepare($query);
$stmt->bind_param("i", $voucherId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'status' => $row['approve_status'] ?? 'Unknown',
        'reviewer' => $row['reviewer_name'] ?? 'N/A'
    ]);
} else {
    echo json_encode([
        'status' => 'Not Found',
        'reviewer' => 'No reviewer assigned'
    ]);
}
?>