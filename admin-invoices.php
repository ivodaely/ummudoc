<?php
session_start();

// Access control
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}
$role = strtolower(trim($_SESSION['user_level'] ?? ''));
if ($role !== 'administrator') {
  header('Location: invoices.php');
  exit;
}

require 'connect.php';

// Fetch invoices with vendor + email + documents + task status
$sql = "
  SELECT 
    ti.invoice_number,
    ti.invoice_date,
    ti.due_date,
    ti.status,
    mv.company_name,
    mu.email,
    GROUP_CONCAT(DISTINCT tid.doc_type) AS docs,
    tut.status AS task_status,
    tut.task_id,
    tut.assigned_user_id,
    mu2.email AS assigned_email
  FROM tr_invoices ti
  LEFT JOIN ms_vendor mv ON mv.company_id = ti.company_id
  LEFT JOIN ms_user mu ON mu.user_id = ti.user_id
  LEFT JOIN tr_invoice_documents tid ON tid.invoice_number = ti.invoice_number
  LEFT JOIN tr_user_tasks tut ON tut.invoice_number = ti.invoice_number
  LEFT JOIN ms_user mu2 ON mu2.user_id = tut.assigned_user_id
  GROUP BY ti.invoice_number
  ORDER BY COALESCE(ti.invoice_date, '1970-01-01') DESC, ti.invoice_number DESC
";
$res = $con->query($sql);
$rows = [];
if ($res) {
  while ($r = $res->fetch_assoc()) {
    $rows[] = $r;
  }
}

// Fetch users for approval dropdown
$userSql = "SELECT user_id, email FROM ms_user";
$userRes = $con->query($userSql);
$users = [];
if ($userRes) {
  while ($u = $userRes->fetch_assoc()) {
    $users[] = $u;
  }
}

// Calculate stats
$totalInvoices = count($rows);
$onProgressCount = 0;
$notCompletedCount = 0;
$allDocsCount = 0;

foreach ($rows as $row) {
  $status = $row['status'] ?? 'Document Not Completed';
  if ($status === 'On Progress') {
    $onProgressCount++;
  } else {
    $notCompletedCount++;
  }
  
  $requiredDocs = ['Invoice','PO','FakturPajak','POC'];
  $uploadedDocs = !empty($row['docs']) ? explode(',', $row['docs']) : [];
  $uploadedDocs = array_map('trim', $uploadedDocs);
  $missingDocs = array_diff($requiredDocs, $uploadedDocs);
  
  if (empty($missingDocs) && !empty($uploadedDocs)) {
    $allDocsCount++;
  }
}

function fmt_date($d) {
  if (!$d || $d === '0000-00-00') return '-';
  $ts = strtotime($d);
  return $ts ? date('d M Y', $ts) : htmlspecialchars($d);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Invoices - Intelligent Document Platform</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      --danger-gradient: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
      --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
      --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
      --shadow-md: 0 4px 16px rgba(0,0,0,0.12);
      --shadow-lg: 0 8px 32px rgba(0,0,0,0.16);
    }

    * {
      font-family: 'Inter', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
    }

    /* Header Styles */
    header {
      background: var(--primary-gradient);
      box-shadow: var(--shadow-md);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .logo {
      font-weight: 700;
      letter-spacing: 1px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .nav-link {
      font-weight: 500;
      transition: all 0.3s ease;
      position: relative;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: white;
      transition: width 0.3s ease;
    }

    .nav-link:hover::after {
      width: 100%;
    }

    .page-title {
      font-size: 2.5rem;
      font-weight: 700;
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 2rem;
      animation: fadeInDown 0.6s ease;
    }

    .summary-card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: var(--shadow-sm);
      animation: fadeInUp 0.6s ease;
      animation-fill-mode: both;
    }

    .summary-card:nth-child(1) { animation-delay: 0.1s; }
    .summary-card:nth-child(2) { animation-delay: 0.2s; }
    .summary-card:nth-child(3) { animation-delay: 0.3s; }
    .summary-card:nth-child(4) { animation-delay: 0.4s; }

    .summary-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: var(--shadow-lg);
    }

    .summary-card .card-body {
      padding: 2rem;
      position: relative;
      overflow: hidden;
    }

    .summary-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
    }

    .summary-card.border-primary::before { background: var(--info-gradient); }
    .summary-card.border-success::before { background: var(--success-gradient); }
    .summary-card.border-danger::before { background: var(--danger-gradient); }
    .summary-card.border-warning::before { background: var(--warning-gradient); }

    .summary-card i {
      transition: transform 0.3s ease;
    }

    .summary-card:hover i {
      transform: scale(1.2) rotate(5deg);
    }

    .summary-card h5 {
      font-weight: 600;
      color: #6c757d;
      font-size: 0.95rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .summary-card .fs-4 {
      font-size: 2.5rem !important;
      font-weight: 700;
    }

    .main-card {
      border: none;
      border-radius: 20px;
      box-shadow: var(--shadow-md);
      overflow: hidden;
      animation: fadeInUp 0.6s ease 0.5s both;
      background: white;
    }

    .main-card .card-body {
      padding: 2rem;
    }

    .table {
      margin-bottom: 0;
    }

    .table thead th {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
      border: none;
      padding: 1.2rem 1rem;
      white-space: nowrap;
    }

    .table tbody tr {
      transition: all 0.3s ease;
      border-bottom: 1px solid #f0f0f0;
    }

    .table tbody tr:hover {
      background: linear-gradient(90deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
      transform: scale(1.01);
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .table tbody td {
      padding: 1.2rem 1rem;
      vertical-align: middle;
      font-weight: 500;
      color: #495057;
    }

    .invoice-link {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
      position: relative;
      transition: all 0.3s ease;
    }

    .invoice-link::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--primary-gradient);
      transition: width 0.3s ease;
    }

    .invoice-link:hover {
      color: #764ba2;
    }

    .invoice-link:hover::after {
      width: 100%;
    }

    .doc-link {
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .doc-link:hover {
      transform: translateX(5px);
    }

    .badge {
      padding: 0.6rem 1.2rem;
      font-weight: 600;
      border-radius: 50px;
      font-size: 0.85rem;
      transition: all 0.3s ease;
      border: none;
    }

    .badge.bg-success {
      background: var(--success-gradient) !important;
    }

    .badge.bg-danger {
      background: var(--danger-gradient) !important;
    }

    .badge.bg-warning {
      background: var(--warning-gradient) !important;
      color: white !important;
    }

    .badge.bg-info {
      background: var(--info-gradient) !important;
      color: white !important;
    }

    .status-badge i {
      margin-left: 6px;
    }

    .btn {
      border-radius: 50px;
      padding: 0.6rem 1.5rem;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      border: none;
    }

    .btn-primary {
      background: var(--primary-gradient);
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-warning {
      background: var(--warning-gradient);
      box-shadow: 0 4px 12px rgba(240, 147, 251, 0.3);
      color: white;
    }

    .btn-warning:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(240, 147, 251, 0.4);
      color: white;
    }

    .btn-info {
      background: var(--info-gradient);
      box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3);
      color: white;
    }

    .btn-info:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(79, 172, 254, 0.4);
      color: white;
    }

    .btn-success {
      background: var(--success-gradient);
      box-shadow: 0 4px 12px rgba(17, 153, 142, 0.3);
    }

    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(17, 153, 142, 0.4);
    }

    .btn-danger {
      background: var(--danger-gradient);
      box-shadow: 0 4px 12px rgba(235, 51, 73, 0.3);
    }

    .btn-danger:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(235, 51, 73, 0.4);
    }

    .btn-sm {
      padding: 0.4rem 1rem;
      font-size: 0.75rem;
    }

    .btn-group-sm .btn {
      padding: 0.3rem 0.8rem;
      font-size: 0.7rem;
    }

    .modal-content {
      border: none;
      border-radius: 20px;
      box-shadow: var(--shadow-lg);
      overflow: hidden;
    }

    .modal-header {
      background: var(--primary-gradient);
      color: white;
      border: none;
      padding: 1.5rem 2rem;
    }

    .modal-title {
      font-weight: 700;
      font-size: 1.3rem;
    }

    .modal-body {
      padding: 2rem;
    }

    .modal-footer {
      border: none;
      padding: 1.5rem 2rem;
      background: #f8f9fa;
    }

    .form-label {
      font-weight: 600;
      color: #495057;
      margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
      border-radius: 12px;
      border: 2px solid #e9ecef;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    .alert {
      border: none;
      border-radius: 15px;
      padding: 1.5rem;
      box-shadow: var(--shadow-sm);
      animation: fadeInUp 0.6s ease;
    }

    .alert-info {
      background: linear-gradient(135deg, rgba(79, 172, 254, 0.1) 0%, rgba(0, 242, 254, 0.1) 100%);
      color: #0c5460;
      border-left: 4px solid #4facfe;
    }

    .text-success {
      color: #11998e !important;
      font-weight: 600;
    }

    .text-danger {
      color: #eb3349 !important;
      font-weight: 600;
    }

    .text-warning {
      color: #f093fb !important;
      font-weight: 600;
    }

    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 768px) {
      .page-title {
        font-size: 1.8rem;
      }

      .summary-card .fs-4 {
        font-size: 2rem !important;
      }

      .table {
        font-size: 0.9rem;
      }

      .btn {
        padding: 0.5rem 1rem;
        font-size: 0.8rem;
      }
    }

    .filter-bar {
      background: white;
      border-radius: 15px;
      padding: 1.5rem;
      box-shadow: var(--shadow-sm);
      animation: fadeInUp 0.6s ease 0.4s both;
      margin-bottom: 2rem;
    }

    .filter-bar .form-control,
    .filter-bar .form-select {
      border-radius: 10px;
    }

    /* Export buttons styling */
    .export-btn-group {
      display: inline-flex;
      gap: 0.5rem;
    }
  </style>
</head>

<body>
  <header>
    <div class="container d-flex justify-content-between align-items-center py-3">
      <div class="logo fs-5">
        <i class="fas fa-file-invoice me-2"></i>INTELLIGENT DOCUMENT PLATFORM
      </div>
      <nav class="d-flex align-items-center gap-3">
        <a href="dashboard.php" class="nav-link text-white p-0">
          <i class="fas fa-tachometer-alt me-1"></i>Dashboard
        </a>
        <a href="admin-page.php" class="nav-link text-white p-0">
          <i class="fas fa-user-shield me-1"></i>Admin Page
        </a>
        <a href="logout.php" class="btn btn-danger btn-sm">
          <i class="fas fa-sign-out-alt me-1"></i>Logout
        </a>
      </nav>
    </div>
  </header>

  <div class="container py-5">
    <h2 class="text-center page-title">Invoice Management Portal</h2>

    <!-- Summary Cards -->
    <div class="row mb-4 g-4">
      <div class="col-md-3">
        <div class="card shadow-sm summary-card border-primary">
          <div class="card-body text-center">
            <i class="fa-solid fa-file-invoice fa-3x mb-3" style="color: #4facfe;"></i>
            <h5>Total Invoices</h5>
            <p class="fs-4 mb-0" style="color: #4facfe;"><?= $totalInvoices ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm summary-card border-success">
          <div class="card-body text-center">
            <i class="fa-solid fa-circle-check fa-3x mb-3" style="color: #11998e;"></i>
            <h5>On Progress</h5>
            <p class="fs-4 mb-0" style="color: #11998e;"><?= $onProgressCount ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm summary-card border-danger">
          <div class="card-body text-center">
            <i class="fa-solid fa-circle-xmark fa-3x mb-3" style="color: #eb3349;"></i>
            <h5>Not Completed</h5>
            <p class="fs-4 mb-0" style="color: #eb3349;"><?= $notCompletedCount ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm summary-card border-warning">
          <div class="card-body text-center">
            <i class="fa-solid fa-folder-open fa-3x mb-3" style="color: #f093fb;"></i>
            <h5>Complete Docs</h5>
            <p class="fs-4 mb-0" style="color: #f093fb;"><?= $allDocsCount ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
      <div class="row g-3 align-items-center">
        <div class="col-md-4">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0">
              <i class="fas fa-search text-muted"></i>
            </span>
            <input type="text" class="form-control border-start-0" id="searchInput" placeholder="Search invoices...">
          </div>
        </div>
        <div class="col-md-3">
          <select class="form-select" id="statusFilter">
            <option value="">All Status</option>
            <option value="On Progress">On Progress</option>
            <option value="Document Not Completed">Not Completed</option>
          </select>
        </div>
        <div class="col-md-3">
          <select class="form-select" id="docFilter">
            <option value="">All Documents</option>
            <option value="complete">Complete</option>
            <option value="incomplete">Incomplete</option>
            <option value="missing">Missing</option>
          </select>
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100" id="resetFilter">
            <i class="fas fa-redo me-1"></i>Reset
          </button>
        </div>
      </div>
    </div>

    <?php if (empty($rows)): ?>
      <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        <strong>No invoices found.</strong> Start by uploading invoices from the admin panel.
      </div>
    <?php else: ?>
      <div class="card shadow-sm main-card">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table align-middle mb-0" id="invoiceTable">
              <thead>
                <tr>
                  <th><i class="fas fa-hashtag me-2"></i>Invoice Number</th>
                  <th><i class="fas fa-calendar-alt me-2"></i>Invoice Date</th>
                  <th><i class="fas fa-calendar-check me-2"></i>Due Date</th>
                  <th><i class="fas fa-building me-2"></i>Vendor Name</th>
                  <th><i class="fas fa-envelope me-2"></i>Vendor Email</th>
                  <th><i class="fas fa-tasks me-2"></i>Status</th>
                  <th><i class="fas fa-folder-open me-2"></i>Documents</th>
                  <th><i class="fas fa-download me-2"></i>Export</th>
                  <th class="text-center"><i class="fas fa-cogs me-2"></i>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($rows as $row): 
                  $invNo   = $row['invoice_number'] ?? '-';
                  $invDate = fmt_date($row['invoice_date'] ?? null);
                  $dueDate = fmt_date($row['due_date'] ?? null);
                  $vendor  = $row['company_name'] ?? '-';
                  $email   = $row['email'] ?? '-';
                  $status  = $row['status'] ?? 'Document Not Completed';
                  $taskStatus = $row['task_status'] ?? null;
                  $assignedEmail = $row['assigned_email'] ?? null;

                  $badgeClass = $status === 'On Progress' ? 'bg-success' : 'bg-danger';
                  $icon = $status === 'On Progress' ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>';

                  $requiredDocs = ['Invoice','PO','FakturPajak','POC'];
                  $uploadedDocs = !empty($row['docs']) ? explode(',', $row['docs']) : [];
                  $uploadedDocs = array_map('trim', $uploadedDocs);
                  $missingDocs = array_diff($requiredDocs, $uploadedDocs);

                  if (empty($uploadedDocs)) {
                    $docStatus = '<span class="text-danger"><i class="fas fa-times-circle me-1"></i>No Documents</span>';
                    $docClass = 'missing';
                  } elseif (empty($missingDocs)) {
                    $docStatus = '<span class="text-success"><i class="fas fa-check-circle me-1"></i>All Uploaded</span>';
                    $docClass = 'complete';
                  } else {
                    $docStatus = '<span class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i>Missing: ' . implode(', ', $missingDocs) . '</span>';
                    $docClass = 'incomplete';
                  }

                  // Determine action button based on task status
                  if ($taskStatus === 'Approved') {
                    $actionButton = '<button class="btn btn-sm btn-success" disabled>
                                      <i class="fas fa-check-circle me-1"></i>Approved
                                    </button>';
                  } elseif ($taskStatus === 'Rejected') {
                    $actionButton = '<button class="btn btn-sm btn-danger" disabled>
                                      <i class="fas fa-times-circle me-1"></i>Rejected
                                    </button>';
                  } elseif ($taskStatus === 'Pending') {
                    $actionButton = '<button class="btn btn-sm btn-info" disabled title="Assigned to: ' . htmlspecialchars($assignedEmail) . '">
                                      <i class="fas fa-clock me-1"></i>On Progress
                                    </button>';
                  } else {
                    $actionButton = '<button class="btn btn-sm btn-warning approval-btn" data-invoice="' . htmlspecialchars($invNo, ENT_QUOTES) . '">
                                      <i class="fas fa-user-check me-1"></i>Approval
                                    </button>';
                  }
                ?>
                  <tr data-status="<?= htmlspecialchars($status) ?>" data-doc-status="<?= $docClass ?>">
                    <td>
                      <a href="#" class="invoice-link" data-invoice="<?= htmlspecialchars($invNo, ENT_QUOTES) ?>">
                        <i class="fas fa-file-alt me-2"></i><?= htmlspecialchars($invNo) ?>
                      </a>
                    </td>
                    <td><?= htmlspecialchars($invDate) ?></td>
                    <td><?= htmlspecialchars($dueDate) ?></td>
                    <td><?= htmlspecialchars($vendor) ?></td>
                    <td><?= htmlspecialchars($email) ?></td>
                    <td>
                      <span class="badge <?= $badgeClass ?> status-badge">
                        <?= htmlspecialchars($status) ?> <?= $icon ?>
                      </span>
                    </td>
                    <td>
                      <a href="#" class="doc-link" data-invoice="<?= htmlspecialchars($invNo, ENT_QUOTES) ?>">
                        <?= $docStatus ?>
                      </a>
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm export-btn-group" role="group">
                        <button class="btn btn-success export-excel-btn" data-invoice="<?= htmlspecialchars($invNo, ENT_QUOTES) ?>" title="Export to Excel">
                          <i class="fas fa-file-excel me-1"></i>Excel
                        </button>
                        <button class="btn btn-primary export-json-btn" data-invoice="<?= htmlspecialchars($invNo, ENT_QUOTES) ?>" title="Export to JSON">
                          <i class="fas fa-file-code me-1"></i>JSON
                        </button>
                      </div>
                    </td>
                    <td class="text-center">
                      <?= $actionButton ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Invoice Detail Modal -->
  <div class="modal fade" id="invoiceDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Invoice Details</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="invoiceDetailContent">
          <div class="text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Document Completeness Modal -->
  <div class="modal fade" id="docModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-folder-open me-2"></i>Document Status</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="docContent">
          <div class="text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Approval Modal -->
  <div class="modal fade" id="approvalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-paper-plane me-2"></i>Send Approval Request</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="approvalInvoiceNo">
          <div class="mb-3">
            <label for="assignedUser" class="form-label">
              <i class="fas fa-user me-2"></i>Assign To User
            </label>
            <select class="form-select" id="assignedUser" required>
              <option value="">-- Select User --</option>
              <?php foreach ($users as $u): ?>
                <option value="<?= htmlspecialchars($u['user_id']) ?>">
                  <?= htmlspecialchars($u['email']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="taskMessage" class="form-label">
              <i class="fas fa-comment me-2"></i>Message (Optional)
            </label>
            <textarea class="form-control" id="taskMessage" rows="4" placeholder="Add a message for the assigned user..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i>Cancel
          </button>
          <button type="button" id="saveApprovalBtn" class="btn btn-primary">
            <i class="fas fa-paper-plane me-1"></i>Send Approval
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Invoice details
    document.querySelectorAll('.invoice-link').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        const invNo = this.dataset.invoice;
        document.getElementById('invoiceDetailContent').innerHTML = `
          <div class="text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading invoice details...</p>
          </div>
        `;
        
        fetch('get_invoice_detail_admin.php?invoice_number=' + encodeURIComponent(invNo))
          .then(res => res.text())
          .then(html => {
            document.getElementById('invoiceDetailContent').innerHTML = html;
            new bootstrap.Modal(document.getElementById('invoiceDetailModal')).show();
          })
          .catch(() => {
            document.getElementById('invoiceDetailContent').innerHTML = `
              <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Failed to load invoice details. Please try again.
              </div>
            `;
          });
      });
    });

    // Document completeness
    document.querySelectorAll('.doc-link').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        const invNo = this.dataset.invoice;
        document.getElementById('docContent').innerHTML = `
          <div class="text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading documents...</p>
          </div>
        `;
        
        fetch('get_invoice_documents.php?invoice_number=' + encodeURIComponent(invNo))
          .then(res => res.text())
          .then(html => {
            document.getElementById('docContent').innerHTML = html;
            new bootstrap.Modal(document.getElementById('docModal')).show();
          })
          .catch(() => {
            document.getElementById('docContent').innerHTML = `
              <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Failed to load documents. Please try again.
              </div>
            `;
          });
      });
    });

    // Approval modal
    document.querySelectorAll('.approval-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.getElementById('approvalInvoiceNo').value = this.dataset.invoice;
        document.getElementById('assignedUser').value = '';
        document.getElementById('taskMessage').value = '';
        new bootstrap.Modal(document.getElementById('approvalModal')).show();
      });
    });

    // AJAX submit approval
    document.getElementById('saveApprovalBtn').addEventListener('click', function() {
      const invoiceNo = document.getElementById('approvalInvoiceNo').value;
      const assignedUser = document.getElementById('assignedUser').value;
      const message = document.getElementById('taskMessage').value;

      if (!invoiceNo || !assignedUser) {
        alert('Please select a user to assign this invoice to.');
        return;
      }

      // Disable button to prevent double submission
      const btn = this;
      btn.disabled = true;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Sending...';

      fetch('save_approval.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          invoice_number: invoiceNo,
          assigned_user: assignedUser,
          message: message
        })
      })
      .then(res => res.json())
      .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Send Approval';
        
        if (data.status === 'success') {
          alert('✅ Approval request sent successfully!');
          bootstrap.Modal.getInstance(document.getElementById('approvalModal')).hide();
          // Reload page to show updated status
          window.location.reload();
        } else {
          alert('❌ Error: ' + (data.message || 'Failed to save approval'));
        }
      })
      .catch(err => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Send Approval';
        alert('❌ Failed to save approval: ' + err.message);
        console.error(err);
      });
    });

    // Export to Excel functionality
    document.querySelectorAll('.export-excel-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const invoiceNo = this.dataset.invoice;
        
        // Show loading state
        const originalContent = this.innerHTML;
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Exporting...';
        
        fetch('export_invoice.php?invoice_number=' + encodeURIComponent(invoiceNo) + '&format=excel')
          .then(res => {
            if (!res.ok) throw new Error('Export failed');
            return res.blob();
          })
          .then(blob => {
            // Create download link
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `invoice_${invoiceNo}.xls`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
            
            // Reset button
            this.disabled = false;
            this.innerHTML = originalContent;
          })
          .catch(err => {
            alert('❌ Failed to export to Excel: ' + err.message);
            this.disabled = false;
            this.innerHTML = originalContent;
          });
      });
    });

    // Export to JSON functionality
    document.querySelectorAll('.export-json-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const invoiceNo = this.dataset.invoice;
        
        // Show loading state
        const originalContent = this.innerHTML;
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Exporting...';
        
        fetch('export_invoice.php?invoice_number=' + encodeURIComponent(invoiceNo) + '&format=json')
          .then(res => {
            if (!res.ok) throw new Error('Export failed');
            return res.json();
          })
          .then(data => {
            // Create JSON file and download
            const jsonStr = JSON.stringify(data, null, 2);
            const blob = new Blob([jsonStr], { type: 'application/json' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `invoice_${invoiceNo}.json`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
            
            // Reset button
            this.disabled = false;
            this.innerHTML = originalContent;
          })
          .catch(err => {
            alert('❌ Failed to export to JSON: ' + err.message);
            this.disabled = false;
            this.innerHTML = originalContent;
          });
      });
    });

    // Search and filter functionality
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const docFilter = document.getElementById('docFilter');
    const resetBtn = document.getElementById('resetFilter');
    const tableRows = document.querySelectorAll('#invoiceTable tbody tr');

    function filterTable() {
      const searchTerm = searchInput.value.toLowerCase();
      const statusValue = statusFilter.value;
      const docValue = docFilter.value;

      tableRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowStatus = row.dataset.status;
        const rowDocStatus = row.dataset.docStatus;

        const matchesSearch = text.includes(searchTerm);
        const matchesStatus = !statusValue || rowStatus === statusValue;
        const matchesDoc = !docValue || rowDocStatus === docValue;

        if (matchesSearch && matchesStatus && matchesDoc) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
    docFilter.addEventListener('change', filterTable);

    resetBtn.addEventListener('click', function() {
      searchInput.value = '';
      statusFilter.value = '';
      docFilter.value = '';
      filterTable();
    });
  </script>
</body>
</html>