<?php
session_start();
include "connect.php";

$user_id = $_SESSION['id'] ?? 'unknown';

// Handle form input
$doc_type = $_POST['doc_type'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$bbk_no = $_POST['bbk_no'] ?? '';
$account_no = $_POST['account_no'] ?? [];
$keterangan = $_POST['keterangan'] ?? [];
$bank_info = $_POST['bank_info'] ?? [];
$jumlah = $_POST['jumlah'] ?? [];

// 1. Insert into `vouchers`
$stmt = $con->prepare("INSERT INTO vouchers (user_id, doc_type, tanggal, bbk_no) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $user_id, $doc_type, $tanggal, $bbk_no);
$stmt->execute();
$voucher_id = $stmt->insert_id;
$stmt->close();

// 2. Insert each transaction detail and files
for ($i = 0; $i < count($account_no); $i++) {
    $acc = $account_no[$i];
    $ket = $keterangan[$i];
    $bank = $bank_info[$i];
    $amt = $jumlah[$i];

    $stmt = $con->prepare("INSERT INTO voucher_details (voucher_id, account_no, keterangan, bank_info, jumlah) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isssd", $voucher_id, $acc, $ket, $bank, $amt);
    $stmt->execute();
    $detail_id = $stmt->insert_id;
    $stmt->close();

    // Handle uploaded files for this row (assuming `supporting_docs_0[]`, `supporting_docs_1[]`, etc.)
    $key = "supporting_docs_" . $i;
    if (!empty($_FILES[$key]['name'][0])) {
        $upload_dir = "uploads/";
        foreach ($_FILES[$key]['name'] as $index => $filename) {
            $tmp_name = $_FILES[$key]['tmp_name'][$index];
            $target = $upload_dir . uniqid() . "_" . basename($filename);
            if (move_uploaded_file($tmp_name, $target)) {
                $stmt = $con->prepare("INSERT INTO voucher_files (detail_id, filename, filepath) VALUES (?, ?, ?)");
                $stmt->bind_param("iss", $detail_id, $filename, $target);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
}

header("Location: workspace.php?success=1");
exit;
?>