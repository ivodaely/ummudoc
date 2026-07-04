<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require 'connect.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$userId = (int)$_SESSION['user_id'];

// Main query (invoices + docs)
$sql = "
    SELECT 
        i.invoice_number,
        i.invoice_date,
        i.due_date,
        MAX(CASE WHEN d.doc_type = 'Invoice' THEN d.doc_path END) AS invoice_doc,
        MAX(CASE WHEN d.doc_type = 'PO' THEN d.doc_path END) AS po_doc,
        MAX(CASE WHEN d.doc_type = 'FakturPajak' THEN d.doc_path END) AS faktur_pajak_doc,
        MAX(CASE WHEN d.doc_type = 'POC' THEN d.doc_path END) AS poc_doc
    FROM tr_invoices i
    LEFT JOIN tr_invoice_documents d 
           ON d.invoice_number = i.invoice_number
    WHERE i.user_id = ?
    GROUP BY i.invoice_number, i.invoice_date, i.due_date
    ORDER BY COALESCE(i.invoice_date, '1970-01-01') DESC, i.invoice_number DESC
";

$stmt = $con->prepare($sql);
$stmt->bind_param('i', $userId);
$stmt->execute();
$res = $stmt->get_result();

$rows = [];
$completedCount = 0;
$incompleteCount = 0;

while ($row = $res->fetch_assoc()) {
    $invoiceDoc = $row['invoice_doc'];
    $poDoc = $row['po_doc'];
    $fakturDoc = $row['faktur_pajak_doc'];
    $pocDoc = $row['poc_doc'];

    $allDocsPresent = $invoiceDoc && $poDoc && $fakturDoc && $pocDoc;
    if ($allDocsPresent) {
        $completedCount++;
    } else {
        $incompleteCount++;
    }
    $rows[] = $row;
}
$stmt->close();

$totalInvoices = count($rows);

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
  <title>Intelligent Document Platform - Invoices</title>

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

    /* Page Title */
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

    /* Summary Cards */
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

    .summary-card.border-primary::before {
      background: var(--info-gradient);
    }

    .summary-card.border-success::before {
      background: var(--success-gradient);
    }

    .summary-card.border-danger::before {
      background: var(--danger-gradient);
    }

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

    /* Main Table Card */
    .main-card {
      border: none;
      border-radius: 20px;
      box-shadow: var(--shadow-md);
      overflow: hidden;
      animation: fadeInUp 0.6s ease 0.4s both;
      background: white;
    }

    .main-card .card-body {
      padding: 2rem;
    }

    /* Table Styles */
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

    /* Invoice Link */
    .invoice-detail-link {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
      position: relative;
      transition: all 0.3s ease;
    }

    .invoice-detail-link::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--primary-gradient);
      transition: width 0.3s ease;
    }

    .invoice-detail-link:hover {
      color: #764ba2;
    }

    .invoice-detail-link:hover::after {
      width: 100%;
    }

    /* Badges */
    .badge {
      padding: 0.6rem 1.2rem;
      font-weight: 600;
      border-radius: 50px;
      font-size: 0.85rem;
      transition: all 0.3s ease;
      border: none;
    }

    .badge-clickable {
      cursor: pointer;
    }

    .badge-clickable:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .badge.bg-success {
      background: var(--success-gradient) !important;
    }

    .badge.bg-danger {
      background: var(--danger-gradient) !important;
    }

    /* Buttons */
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

    /* Modal Styles */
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

    /* Alert */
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

    /* List Group in Modal */
    .list-group-item {
      border: none;
      border-bottom: 1px solid #f0f0f0;
      padding: 1rem 1.5rem;
      transition: all 0.3s ease;
    }

    .list-group-item:hover {
      background: #f8f9fa;
      padding-left: 2rem;
    }

    .list-group-item:last-child {
      border-bottom: none;
    }

    .list-group-item strong {
      color: #667eea;
      font-weight: 600;
    }

    .list-group-item a {
      color: #764ba2;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .list-group-item a:hover {
      color: #667eea;
      text-decoration: underline;
    }

    /* Animations */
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

    /* Responsive */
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

    /* Loading Spinner */
    .spinner-border-sm {
      width: 1rem;
      height: 1rem;
      border-width: 0.2em;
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
        <a href="invoices.php" class="nav-link text-white p-0">
          <i class="fas fa-upload me-1"></i>Upload Invoices
        </a>
        <a href="logout.php" class="btn btn-danger btn-sm">
          <i class="fas fa-sign-out-alt me-1"></i>Logout
        </a>
      </nav>
    </div>
  </header>

  <div class="content-wrapper">
    <section class="py-5">
      <div class="container">

        <h2 class="text-center page-title">Invoice Management</h2>

        <!-- Summary Cards -->
        <div class="row mb-4 g-4">
          <div class="col-md-4">
            <div class="card shadow-sm summary-card border-primary">
              <div class="card-body text-center">
                <i class="fa-solid fa-file-invoice fa-3x mb-3" style="color: #4facfe;"></i>
                <h5>Total Invoices</h5>
                <p class="fs-4 mb-0" style="color: #4facfe;"><?= $totalInvoices ?></p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card shadow-sm summary-card border-success">
              <div class="card-body text-center">
                <i class="fa-solid fa-circle-check fa-3x mb-3" style="color: #11998e;"></i>
                <h5>On Progress</h5>
                <p class="fs-4 mb-0" style="color: #11998e;"><?= $completedCount ?></p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card shadow-sm summary-card border-danger">
              <div class="card-body text-center">
                <i class="fa-solid fa-circle-xmark fa-3x mb-3" style="color: #eb3349;"></i>
                <h5>Incomplete Documents</h5>
                <p class="fs-4 mb-0" style="color: #eb3349;"><?= $incompleteCount ?></p>
              </div>
            </div>
          </div>
        </div>

        <?php if (empty($rows)): ?>
          <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>No invoices found yet.</strong> Upload one from the <a href="invoices.php" class="alert-link">Invoices</a> page to get started.
          </div>
        <?php else: ?>
          <div class="card shadow-sm main-card">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table align-middle mb-0">
                  <thead>
                    <tr>
                      <th><i class="fas fa-hashtag me-2"></i>Invoice Number</th>
                      <th><i class="fas fa-calendar-alt me-2"></i>Invoice Date</th>
                      <th><i class="fas fa-calendar-check me-2"></i>Due Date</th>
                      <th><i class="fas fa-tasks me-2"></i>Status</th>
                      <th><i class="fas fa-upload me-2"></i>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($rows as $row): 
                      $invNo   = htmlspecialchars($row['invoice_number'] ?? '-');
                      $invDate = fmt_date($row['invoice_date'] ?? null);
                      $dueDate = fmt_date($row['due_date'] ?? null);

                      $invoiceDoc = $row['invoice_doc'] ? htmlspecialchars($row['invoice_doc']) : '';
                      $poDoc      = $row['po_doc'] ? htmlspecialchars($row['po_doc']) : '';
                      $fakturDoc  = $row['faktur_pajak_doc'] ? htmlspecialchars($row['faktur_pajak_doc']) : '';
                      $pocDoc     = $row['poc_doc'] ? htmlspecialchars($row['poc_doc']) : '';

                      $allDocsPresent = $invoiceDoc && $poDoc && $fakturDoc && $pocDoc;
                      $status = $allDocsPresent ? 
                        '<span class="badge bg-success badge-clickable" 
                                data-bs-toggle="modal" 
                                data-bs-target="#docsModal" 
                                data-invoice-doc="'.$invoiceDoc.'" 
                                data-po-doc="'.$poDoc.'" 
                                data-faktur-doc="'.$fakturDoc.'" 
                                data-poc-doc="'.$pocDoc.'">
                           <i class="fa-solid fa-check-circle me-1"></i> On Progress
                         </span>' 
                      : 
                        '<span class="badge bg-danger badge-clickable" 
                                data-bs-toggle="modal" 
                                data-bs-target="#docsModal" 
                                data-invoice-doc="'.$invoiceDoc.'" 
                                data-po-doc="'.$poDoc.'" 
                                data-faktur-doc="'.$fakturDoc.'" 
                                data-poc-doc="'.$pocDoc.'">
                           <i class="fa-solid fa-exclamation-circle me-1"></i> Incomplete
                         </span>';
                    ?>
                      <tr>
                        <td>
                          <a href="#" class="invoice-detail-link" 
                             data-bs-toggle="modal" 
                             data-bs-target="#detailModal" 
                             data-invoice="<?= $invNo ?>">
                            <i class="fas fa-file-alt me-2"></i><?= $invNo ?>
                          </a>
                        </td>
                        <td><?= $invDate ?></td>
                        <td><?= $dueDate ?></td>
                        <td><?= $status ?></td>
                        <td>
                          <?php if (!$allDocsPresent): ?>
                            <button class="btn btn-primary btn-sm upload-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#uploadModal"
                                    data-invoice="<?= $invNo ?>">
                              <i class="fas fa-cloud-upload-alt me-1"></i>Upload
                            </button>
                          <?php else: ?>
                            <span class="text-success"><i class="fas fa-check-circle me-1"></i>Complete</span>
                          <?php endif; ?>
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
    </section>
  </div>

  <!-- Upload Modal -->
  <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="uploadForm" method="POST" enctype="multipart/form-data" action="upload_document.php">
          <div class="modal-header">
            <h5 class="modal-title"><i class="fas fa-cloud-upload-alt me-2"></i>Upload Document</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="invoice_number" id="modalInvoiceNumber">
            <div class="mb-3">
              <label for="docType" class="form-label"><i class="fas fa-file-alt me-2"></i>Document Type</label>
              <select class="form-select" name="doc_type" id="docType" required>
                <option value="">-- Select Document Type --</option>
                <option value="Invoice">📄 Invoice</option>
                <option value="PO">📋 Purchase Order (PO)</option>
                <option value="FakturPajak">🧾 Faktur Pajak</option>
                <option value="POC">✅ Proof of Concept</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="docFile" class="form-label"><i class="fas fa-paperclip me-2"></i>Choose File</label>
              <input class="form-control" type="file" name="doc_file" id="docFile" required>
              <small class="text-muted mt-2 d-block">Supported formats: PDF, JPG, PNG (Max 10MB)</small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              <i class="fas fa-times me-1"></i>Cancel
            </button>
            <button type="submit" class="btn btn-success">
              <i class="fas fa-check me-1"></i>Upload Document
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Docs Modal -->
  <div class="modal fade" id="docsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-folder-open me-2"></i>Uploaded Documents</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="docsList">
          <div class="text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Invoice Detail Modal -->
  <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Invoice Details</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead>
                <tr>
                  <th><i class="fas fa-hashtag me-2"></i>PO Number</th>
                  <th><i class="fas fa-align-left me-2"></i>Description</th>
                  <th><i class="fas fa-dollar-sign me-2"></i>Price</th>
                </tr>
              </thead>
              <tbody id="detailTableBody">
                <tr>
                  <td colspan="3" class="text-center text-muted">
                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                    Loading details...
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  document.querySelectorAll('.upload-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      document.getElementById('modalInvoiceNumber').value = this.dataset.invoice;
    });
  });

  document.querySelectorAll('.invoice-detail-link').forEach(link => {
    link.addEventListener('click', function () {
      const invoiceNo = this.dataset.invoice;
      const tbody = document.getElementById('detailTableBody');
      tbody.innerHTML = `<tr><td colspan="3" class="text-center text-muted">
        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
        Loading details...
      </td></tr>`;
      
      fetch(`get_invoice_detail.php?invoice_number=${encodeURIComponent(invoiceNo)}`)
        .then(res => res.json())
        .then(data => {
          if (data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="3" class="text-center text-muted">
              <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
              No details found
            </td></tr>`;
          } else {
            tbody.innerHTML = data.map(row => `
              <tr>
                <td><strong>${row.po_number || '-'}</strong></td>
                <td>${row.item_description || '-'}</td>
                <td><span class="badge bg-primary">${row.price || '-'}</span></td>
              </tr>
            `).join('');
          }
        })
        .catch(err => {
          console.error(err);
          tbody.innerHTML = `<tr><td colspan="3" class="text-danger text-center">
            <i class="fas fa-exclamation-triangle me-2"></i>Error loading details
          </td></tr>`;
        });
    });
  });

  document.querySelectorAll('.badge-clickable').forEach(badge => {
    badge.addEventListener('click', function () {
      const docs = {
        'Invoice': this.dataset.invoiceDoc,
        'Purchase Order': this.dataset.poDoc,
        'Faktur Pajak': this.dataset.fakturDoc,
        'Proof of Concept': this.dataset.pocDoc
      };

      let html = '<ul class="list-group list-group-flush">';
      Object.entries(docs).forEach(([label, path]) => {
        const icon = {
          'Invoice': 'fa-file-invoice',
          'Purchase Order': 'fa-file-alt',
          'Faktur Pajak': 'fa-receipt',
          'Proof of Concept': 'fa-file-check'
        }[label] || 'fa-file';

        html += path 
          ? `<li class="list-group-item">
               <i class="fas ${icon} me-2" style="color: #667eea;"></i>
               <strong>${label}:</strong> 
               <a href="${path}" target="_blank">
                 <i class="fas fa-external-link-alt me-1"></i>View Document
               </a>
             </li>`
          : `<li class="list-group-item">
               <i class="fas ${icon} me-2" style="color: #ccc;"></i>
               <strong>${label}:</strong> 
               <span class="text-muted">
                 <i class="fas fa-times-circle me-1"></i>No Document
               </span>
             </li>`;
      });
      html += '</ul>';

      document.getElementById('docsList').innerHTML = html;
    });
  });
  </script>
</body>
</html>