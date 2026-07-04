<?php


$userId = 'jhon12';
$userLevel = strtolower(trim($_SESSION['user_level'] ?? ''));

// Redirect admins to their own page
if ($userLevel === 'administrator') {
  header('Location: dashboard.php');
  exit;
}

require 'connect.php';

// Fetch tasks assigned to this user
$sql = "
  SELECT 
    tut.task_id,
    tut.invoice_number,
    tut.message,
    tut.status,
    tut.created_at,
    ti.invoice_date,
    ti.due_date,
    ti.total_amount,
    ti.vendor_name,
    mv.company_name,
    mu_admin.email as assigned_by
  FROM tr_user_tasks tut
  INNER JOIN tr_invoices ti ON ti.invoice_number = tut.invoice_number
  LEFT JOIN ms_vendor mv ON mv.company_id = ti.company_id
  LEFT JOIN ms_user mu_admin ON mu_admin.user_id = ti.user_id
  WHERE tut.assigned_user_id = ?
  ORDER BY 
    CASE tut.status 
      WHEN 'Pending' THEN 1 
      WHEN 'Approved' THEN 2 
      WHEN 'Rejected' THEN 3 
    END,
    tut.created_at DESC
";

$stmt = $con->prepare($sql);
$stmt->bind_param('s', $userId);
$stmt->execute();
$result = $stmt->get_result();

$tasks = [];
$pendingCount = 0;
$approvedCount = 0;
$rejectedCount = 0;

while ($row = $result->fetch_assoc()) {
  $tasks[] = $row;
  if ($row['status'] === 'Pending') $pendingCount++;
  elseif ($row['status'] === 'Approved') $approvedCount++;
  elseif ($row['status'] === 'Rejected') $rejectedCount++;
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
  <title>My Approval Tasks - Intelligent Document Platform</title>
  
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

    .summary-card.border-warning::before { background: var(--warning-gradient); }
    .summary-card.border-success::before { background: var(--success-gradient); }
    .summary-card.border-danger::before { background: var(--danger-gradient); }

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

    .task-card {
      border: none;
      border-radius: 20px;
      box-shadow: var(--shadow-sm);
      overflow: hidden;
      margin-bottom: 1.5rem;
      transition: all 0.3s ease;
      animation: fadeInUp 0.6s ease both;
      background: white;
    }

    .task-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-md);
    }

    .task-card.pending {
      border-left: 5px solid #f093fb;
    }

    .task-card.approved {
      border-left: 5px solid #11998e;
    }

    .task-card.rejected {
      border-left: 5px solid #eb3349;
    }

    .task-card .card-body {
      padding: 1.5rem;
    }

    .badge {
      padding: 0.6rem 1.2rem;
      font-weight: 600;
      border-radius: 50px;
      font-size: 0.85rem;
      transition: all 0.3s ease;
      border: none;
    }

    .badge.bg-warning {
      background: var(--warning-gradient) !important;
      color: white !important;
    }

    .badge.bg-success {
      background: var(--success-gradient) !important;
    }

    .badge.bg-danger {
      background: var(--danger-gradient) !important;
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

    .btn-primary {
      background: var(--primary-gradient);
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-sm {
      padding: 0.5rem 1.2rem;
      font-size: 0.8rem;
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

    .invoice-info {
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
      border-radius: 15px;
      padding: 1rem;
      margin-bottom: 1rem;
    }

    .info-label {
      font-weight: 600;
      color: #667eea;
      font-size: 0.9rem;
    }

    .info-value {
      color: #495057;
      font-weight: 500;
    }

    @media (max-width: 768px) {
      .page-title {
        font-size: 1.8rem;
      }

      .summary-card .fs-4 {
        font-size: 2rem !important;
      }
    }
  </style>
</head>

<body>
  <header>
    <div class="container d-flex justify-content-between align-items-center py-3">
      <div class="logo fs-5">
        <i class="fas fa-tasks me-2"></i>INTELLIGENT DOCUMENT PLATFORM
      </div>
      <nav class="d-flex align-items-center gap-3">
        <a href="invoices.php" class="nav-link text-white p-0">
          <i class="fas fa-upload me-1"></i>Upload Invoices
        </a>
        <a href="list-invoices.php" class="nav-link text-white p-0">
          <i class="fas fa-list me-1"></i>My Invoices
        </a>
        <a href="logout.php" class="btn btn-danger btn-sm">
          <i class="fas fa-sign-out-alt me-1"></i>Logout
        </a>
      </nav>
    </div>
  </header>

  <div class="container py-5">
    <h2 class="text-center page-title">My Approval Tasks</h2>

    <!-- Summary Cards -->
    <div class="row mb-5 g-4">
      <div class="col-md-4">
        <div class="card shadow-sm summary-card border-warning">
          <div class="card-body text-center">
            <i class="fa-solid fa-clock fa-3x mb-3" style="color: #f093fb;"></i>
            <h5>Pending Tasks</h5>
            <p class="fs-4 mb-0" style="color: #f093fb;"><?= $pendingCount ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm summary-card border-success">
          <div class="card-body text-center">
            <i class="fa-solid fa-check-circle fa-3x mb-3" style="color: #11998e;"></i>
            <h5>Approved</h5>
            <p class="fs-4 mb-0" style="color: #11998e;"><?= $approvedCount ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm summary-card border-danger">
          <div class="card-body text-center">
            <i class="fa-solid fa-times-circle fa-3x mb-3" style="color: #eb3349;"></i>
            <h5>Rejected</h5>
            <p class="fs-4 mb-0" style="color: #eb3349;"><?= $rejectedCount ?></p>
          </div>
        </div>
      </div>
    </div>

    <?php if (empty($tasks)): ?>
      <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        <strong>No tasks assigned yet.</strong> You will see approval requests here when an administrator assigns invoices to you.
      </div>
    <?php else: ?>
      <div class="row">
        <?php foreach ($tasks as $task): 
          $statusClass = strtolower($task['status']);
          $statusBadge = '';
          
          if ($task['status'] === 'Pending') {
            $statusBadge = '<span class="badge bg-warning"><i class="fas fa-clock me-1"></i>Pending Review</span>';
          } elseif ($task['status'] === 'Approved') {
            $statusBadge = '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Approved</span>';
          } elseif ($task['status'] === 'Rejected') {
            $statusBadge = '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Rejected</span>';
          }
        ?>
          <div class="col-12">
            <div class="task-card <?= $statusClass ?>">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                  <div>
                    <h5 class="mb-2">
                      <i class="fas fa-file-invoice text-primary me-2"></i>
                      Invoice #<?= htmlspecialchars($task['invoice_number']) ?>
                    </h5>
                    <?= $statusBadge ?>
                  </div>
                  <small class="text-muted">
                    <i class="fas fa-calendar-alt me-1"></i>
                    Assigned: <?= fmt_date($task['created_at']) ?>
                  </small>
                </div>

                <div class="invoice-info">
                  <div class="row g-3">
                    <div class="col-md-3">
                      <div class="info-label">Vendor</div>
                      <div class="info-value"><?= htmlspecialchars($task['vendor_name'] ?? $task['company_name'] ?? 'N/A') ?></div>
                    </div>
                    <div class="col-md-3">
                      <div class="info-label">Invoice Date</div>
                      <div class="info-value"><?= fmt_date($task['invoice_date']) ?></div>
                    </div>
                    <div class="col-md-3">
                      <div class="info-label">Due Date</div>
                      <div class="info-value"><?= fmt_date($task['due_date']) ?></div>
                    </div>
                    <div class="col-md-3">
                      <div class="info-label">Total Amount</div>
                      <div class="info-value">Rp <?= number_format($task['total_amount'], 2) ?></div>
                    </div>
                  </div>
                </div>

                <?php if (!empty($task['message'])): ?>
                  <div class="mt-3">
                    <strong><i class="fas fa-comment me-2"></i>Admin Message:</strong>
                    <p class="mb-0 mt-2 ps-4"><?= htmlspecialchars($task['message']) ?></p>
                  </div>
                <?php endif; ?>

                <div class="mt-3 d-flex gap-2">
                  <button class="btn btn-sm btn-primary view-details-btn" 
                          data-invoice="<?= htmlspecialchars($task['invoice_number']) ?>">
                    <i class="fas fa-eye me-1"></i>View Details
                  </button>

                  <?php if ($task['status'] === 'Pending'): ?>
                    <button class="btn btn-sm btn-success approve-btn" 
                            data-task-id="<?= $task['task_id'] ?>"
                            data-invoice="<?= htmlspecialchars($task['invoice_number']) ?>">
                      <i class="fas fa-check me-1"></i>Approve
                    </button>
                    <button class="btn btn-sm btn-danger reject-btn" 
                            data-task-id="<?= $task['task_id'] ?>"
                            data-invoice="<?= htmlspecialchars($task['invoice_number']) ?>">
                      <i class="fas fa-times me-1"></i>Reject
                    </button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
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

  <!-- Reject Modal -->
  <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-danger">
          <h5 class="modal-title text-white"><i class="fas fa-exclamation-triangle me-2"></i>Reject Invoice</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="rejectTaskId">
          <input type="hidden" id="rejectInvoiceNo">
          <div class="mb-3">
            <label for="rejectReason" class="form-label">
              <i class="fas fa-comment me-2"></i>Reason for Rejection (Optional)
            </label>
            <textarea class="form-control" id="rejectReason" rows="4" placeholder="Enter the reason for rejecting this invoice..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i>Cancel
          </button>
          <button type="button" id="confirmRejectBtn" class="btn btn-danger">
            <i class="fas fa-times-circle me-1"></i>Confirm Reject
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // View invoice details
    document.querySelectorAll('.view-details-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const invoiceNo = this.dataset.invoice;
        document.getElementById('invoiceDetailContent').innerHTML = `
          <div class="text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading invoice details...</p>
          </div>
        `;
        
        fetch('get_invoice_detail_admin.php?invoice_number=' + encodeURIComponent(invoiceNo))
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

    // Approve task
    document.querySelectorAll('.approve-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const taskId = this.dataset.taskId;
        const invoiceNo = this.dataset.invoice;
        
        if (!confirm('Are you sure you want to approve this invoice?')) {
          return;
        }

        const originalContent = this.innerHTML;
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Processing...';

        fetch('process_approval.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({
            task_id: taskId,
            action: 'approve',
            invoice_number: invoiceNo
          })
        })
        .then(res => res.json())
        .then(data => {
          if (data.status === 'success') {
            alert('✅ Invoice approved successfully!');
            window.location.reload();
          } else {
            alert('❌ Error: ' + (data.message || 'Failed to approve'));
            this.disabled = false;
            this.innerHTML = originalContent;
          }
        })
        .catch(err => {
          alert('❌ Failed to approve: ' + err.message);
          this.disabled = false;
          this.innerHTML = originalContent;
        });
      });
    });

    // Reject task - open modal
    document.querySelectorAll('.reject-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.getElementById('rejectTaskId').value = this.dataset.taskId;
        document.getElementById('rejectInvoiceNo').value = this.dataset.invoice;
        document.getElementById('rejectReason').value = '';
        new bootstrap.Modal(document.getElementById('rejectModal')).show();
      });
    });

    // Confirm reject
    document.getElementById('confirmRejectBtn').addEventListener('click', function() {
      const taskId = document.getElementById('rejectTaskId').value;
      const invoiceNo = document.getElementById('rejectInvoiceNo').value;
      const reason = document.getElementById('rejectReason').value;

      const btn = this;
      btn.disabled = true;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Processing...';

      fetch('process_approval.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          task_id: taskId,
          action: 'reject',
          invoice_number: invoiceNo,
          reason: reason
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          alert('✅ Invoice rejected successfully!');
          window.location.reload();
        } else {
          alert('❌ Error: ' + (data.message || 'Failed to reject'));
          btn.disabled = false;
          btn.innerHTML = '<i class="fas fa-times-circle me-1"></i>Confirm Reject';
        }
      })
      .catch(err => {
        alert('❌ Failed to reject: ' + err.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-times-circle me-1"></i>Confirm Reject';
      });
    });
  </script>
</body>
</html>