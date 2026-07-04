<?php
session_start();
require 'connect.php';

// ✅ Enable error reporting during development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Access control
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$role   = strtolower(trim($_SESSION['user_level'] ?? ''));

// ✅ Build query with LEFT JOINs so missing data doesn’t break it
$sql = "
    SELECT 
        tut.task_id,
        tut.invoice_number,
        ti.invoice_date,
        mv.company_name,
        mu.email AS assigned_email,
        tut.message,
        tut.status,
        tut.created_at
    FROM tr_user_tasks tut
    LEFT JOIN tr_invoices ti ON ti.invoice_number = tut.invoice_number
    LEFT JOIN ms_vendor mv ON mv.company_id = ti.company_id
    LEFT JOIN ms_user mu ON mu.user_id = tut.assigned_user_id
    WHERE 1=1
";

if ($role !== 'administrator') {
    $sql .= " AND tut.assigned_to = ?";
}

$sql .= " ORDER BY tut.created_at DESC";

$stmt = $con->prepare($sql);
if ($role !== 'administrator') {
    $stmt->bind_param('i', $userId);
}
$stmt->execute();
$res = $stmt->get_result();
$tasks = $res->fetch_all(MYSQLI_ASSOC);

function fmt_date($d) {
    if (!$d || $d === '0000-00-00') return '-';
    $ts = strtotime($d);
    return $ts ? date('Y-m-d', $ts) : htmlspecialchars($d);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Tasks</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header class="bg-dark text-white">
  <div class="container d-flex justify-content-between align-items-center py-3">
    <div class="fs-5 fw-bold">Task Dashboard</div>
    <nav>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </nav>
  </div>
</header>

<div class="container py-5">
  <h2 class="text-center mb-4 text-primary">
    <?= $role === 'administrator' ? 'All Approval Tasks' : 'My Approval Tasks' ?>
  </h2>

  <?php if (empty($tasks)): ?>
    <div class="alert alert-info">No tasks found.</div>
  <?php else: ?>
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                <th>Invoice #</th>
                <th>Vendor</th>
                <th>Invoice Date</th>
                <th>Assigned To</th>
                <th>Message</th>
                <th>Status</th>
                <th>Created At</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($tasks as $t): ?>
              <tr>
                <td><?= htmlspecialchars($t['invoice_number']) ?></td>
                <td><?= htmlspecialchars($t['company_name'] ?? '-') ?></td>
                <td><?= fmt_date($t['invoice_date']) ?></td>
                <td><?= htmlspecialchars($t['assigned_email'] ?? '-') ?></td>
                <td><?= nl2br(htmlspecialchars($t['message'] ?? '')) ?></td>
                <td>
                  <span class="badge <?= ($t['status']==='completed' ? 'bg-success' : 'bg-warning') ?>">
                    <?= htmlspecialchars($t['status'] ?? 'pending') ?>
                  </span>
                </td>
                <td><?= fmt_date($t['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
</body>
</html>