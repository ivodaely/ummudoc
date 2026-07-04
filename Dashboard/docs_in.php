<?php
session_start();
require 'connect.php';
$userid = $_SESSION['id'];

// Sanitize and collect POST inputs
$tipevoucher = $_POST['tipevoucher'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$ket = $_POST['ket'] ?? '';
$taksi = $_POST['taksi'] ?? 0;
$bensin = $_POST['bensin'] ?? 0;
$parkir = $_POST['parkir'] ?? 0;
$claim = $_POST['claim'] ?? 0;
$status = "No Action";

// Insert main voucher data
$stmt = $con->prepare("INSERT INTO voucher (userid, tipevoucher, tanggal, ket, taksi, bensin, parkir, claim, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssdddds", $userid, $tipevoucher, $tanggal, $ket, $taksi, $bensin, $parkir, $claim, $status);
$stmt->execute();

if ($stmt->error) {
    die("Error inserting voucher data: " . $stmt->error);
}

$voucher_id = $stmt->insert_id;
$stmt->close();

// Handle multiple file uploads
if (!empty($_FILES['image']['name'][0])) {
	$uploadDir = __DIR__ . '/uploads/';
	$relativePath = 'uploads/';

	if (!is_dir($uploadDir)) {
	    if (!mkdir($uploadDir, 0755, true)) {
	        die("Failed to create upload directory.");
	    }
	}

	foreach ($_FILES['image']['tmp_name'] as $index => $tmpName) {
	    $originalName = $_FILES['image']['name'][$index];
	    $error = $_FILES['image']['error'][$index];

	    if ($error === UPLOAD_ERR_OK && is_uploaded_file($tmpName)) {
	        $fileName = time() . '_' . basename($originalName);
	        $fullPath = $uploadDir . $fileName; // for storage
	        $dbPath = $relativePath . $fileName; // for DB

	        if (move_uploaded_file($tmpName, $fullPath)) {
	            $stmtFile = $con->prepare("INSERT INTO voucher_files (voucher_id, file_path) VALUES (?, ?)");
	            $stmtFile->bind_param("is", $voucher_id, $dbPath);
	            $stmtFile->execute();

	            if ($stmtFile->error) {
	                echo "DB insert error: " . $stmtFile->error;
	            }

	            $stmtFile->close();
	        } else {
	            echo "move_uploaded_file failed: $originalName<br>";
	        }
	    } else {
	        echo "Upload error $error for $originalName<br>";
	    }
	}
}

$con->close();

// Redirect or success message
header("Location: runsdoc.php?success=1");
exit;
?>
