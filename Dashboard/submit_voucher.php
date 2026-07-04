<?php
include 'connect.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);


$voucherId = $_POST['voucher_id'];
$requestorId = $_POST['requestor_id'];
$reviewerId = $_POST['reviewer_id'];
$approvalId = substr(md5(uniqid(mt_rand(), true)), 0, 10);

if (!is_numeric($voucherId)) {
    die("Invalid voucher ID");
}

$stmtUpdate = $con->prepare("UPDATE voucher SET status = 'On Running' WHERE id = ?");
$stmtUpdate->bind_param("i", $voucherId);
$stmtUpdate->execute();
$stmtUpdate->close();

// Insert into approval table
$stmt = $con->prepare("INSERT INTO voucher_approval (vc_approval_id, voucherid, requestor_id, reviewer_id, comment, approve_status, approve_date)
                       VALUES (?, ?, ?, ?, '', 'No Reviewed', NULL)");
$stmt->bind_param("siss", $approvalId, $voucherId, $requestorId, $reviewerId);
$stmt->execute();
$stmt->close();

header("Location: runsdoc.php");
exit;

?>