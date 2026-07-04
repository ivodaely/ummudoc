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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Intelligent Document Platform - Dashboard</title>
  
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
      --orange-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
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
      display: flex;
      flex-direction: column;
    }

    .content-wrapper {
      flex: 1;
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

    .page-subtitle {
      color: #6c757d;
      font-size: 1.1rem;
      font-weight: 500;
      margin-top: -1rem;
      margin-bottom: 2rem;
      animation: fadeInDown 0.6s ease 0.1s both;
    }

    /* Dashboard Cards */
    .dashboard-card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: var(--shadow-sm);
      position: relative;
      animation: fadeInUp 0.6s ease both;
      background: white;
    }

    .dashboard-card:nth-child(1) { animation-delay: 0.1s; }
    .dashboard-card:nth-child(2) { animation-delay: 0.2s; }
    .dashboard-card:nth-child(3) { animation-delay: 0.3s; }
    .dashboard-card:nth-child(4) { animation-delay: 0.4s; }

    .dashboard-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: var(--shadow-lg);
    }

    .dashboard-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
    }

    .dashboard-card.card-primary::before {
      background: var(--primary-gradient);
    }

    .dashboard-card.card-success::before {
      background: var(--success-gradient);
    }

    .dashboard-card.card-warning::before {
      background: var(--warning-gradient);
    }

    .dashboard-card.card-info::before {
      background: var(--info-gradient);
    }

    .dashboard-card .card-body {
      padding: 2rem;
    }

    .dashboard-card i {
      transition: transform 0.3s ease;
      display: inline-block;
    }

    .dashboard-card:hover i {
      transform: scale(1.2) rotate(5deg);
    }

    .dashboard-card .card-title {
      font-weight: 600;
      color: #495057;
      margin-bottom: 0.5rem;
      font-size: 1.1rem;
    }

    .dashboard-card .card-text {
      color: #6c757d;
      font-size: 0.95rem;
    }

    .dashboard-card .display-6 {
      font-size: 2.5rem;
      font-weight: 700;
      margin-top: 0.5rem;
    }

    .dashboard-card a.stretched-link {
      text-decoration: none;
    }

    /* Icon Colors */
    .icon-primary {
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .icon-success {
      background: var(--success-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .icon-warning {
      background: var(--warning-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .icon-info {
      background: var(--info-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* Chart Cards */
    .chart-card {
      border: none;
      border-radius: 20px;
      box-shadow: var(--shadow-md);
      overflow: hidden;
      animation: fadeInUp 0.6s ease 0.5s both;
      background: white;
    }

    .chart-card .card-header {
      border: none;
      padding: 1.5rem 2rem;
      font-weight: 600;
      font-size: 1.1rem;
      color: white;
    }

    .chart-card .card-header.bg-primary {
      background: var(--primary-gradient) !important;
    }

    .chart-card .card-header.bg-success {
      background: var(--success-gradient) !important;
    }

    .chart-card .card-body {
      padding: 2rem;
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

    .btn-danger {
      background: var(--danger-gradient);
      box-shadow: 0 4px 12px rgba(235, 51, 73, 0.3);
    }

    .btn-danger:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(235, 51, 73, 0.4);
    }

    /* Footer */
    footer {
      background: var(--primary-gradient);
      box-shadow: 0 -4px 16px rgba(0,0,0,0.1);
      margin-top: auto;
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

    /* Number Animation */
    .counter {
      animation: countUp 1s ease-out;
    }

    @keyframes countUp {
      from {
        opacity: 0;
        transform: scale(0.5);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    /* Welcome Banner */
    .welcome-banner {
      background: var(--primary-gradient);
      border-radius: 20px;
      padding: 2rem;
      color: white;
      box-shadow: var(--shadow-md);
      animation: fadeInUp 0.6s ease;
      margin-bottom: 2rem;
    }

    .welcome-banner h3 {
      font-weight: 700;
      margin-bottom: 0.5rem;
    }

    .welcome-banner p {
      margin-bottom: 0;
      opacity: 0.9;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .page-title {
        font-size: 1.8rem;
      }

      .dashboard-card .display-6 {
        font-size: 2rem;
      }

      .btn {
        padding: 0.5rem 1rem;
        font-size: 0.8rem;
      }
    }

    /* Chart Animations */
    canvas {
      animation: fadeIn 1s ease 0.6s both;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    /* Badge Style for Cards */
    .stat-badge {
      position: absolute;
      top: 15px;
      right: 15px;
      padding: 0.4rem 0.8rem;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .dashboard-card:hover .stat-badge {
      opacity: 1;
    }

    .badge-primary {
      background: var(--primary-gradient);
      color: white;
    }

    .badge-success {
      background: var(--success-gradient);
      color: white;
    }

    .badge-warning {
      background: var(--warning-gradient);
      color: white;
    }

    .badge-info {
      background: var(--info-gradient);
      color: white;
    }
  </style>
</head>

<body>
  <!-- Header -->
  <header>
    <div class="container d-flex justify-content-between align-items-center py-3">
      <div class="logo fs-5">
        <i class="fas fa-chart-line me-2"></i>INTELLIGENT DOCUMENT PLATFORM
      </div>
      <nav class="d-flex align-items-center gap-3">
        <a href="admin-page.php" class="nav-link text-white p-0">
          <i class="fas fa-user-shield me-1"></i>Admin Page
        </a>
        <a href="admin-upload-invoices.php" class="nav-link text-white p-0">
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
        <!-- Welcome Banner -->
        <div class="welcome-banner">
          <div class="row align-items-center">
            <div class="col-md-8">
              <h3><i class="fas fa-tachometer-alt me-2"></i>Welcome to Dashboard</h3>
              <p>Monitor your invoice operations and track key metrics in real-time</p>
            </div>
            <div class="col-md-4 text-md-end">
              <i class="fas fa-chart-pie fa-3x" style="opacity: 0.3;"></i>
            </div>
          </div>
        </div>

        <h2 class="text-center page-title">Invoice Analytics Dashboard</h2>
        <p class="text-center page-subtitle">
          <i class="fas fa-calendar-alt me-2"></i>Real-time overview of your document management system
        </p>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-5">
          <!-- Invoices Card -->
          <div class="col-md-6 col-lg-3">
            <div class="dashboard-card card-primary text-center h-100 position-relative">
              <div class="card-body">
                <span class="stat-badge badge-primary">
                  <i class="fas fa-arrow-up me-1"></i>Active
                </span>
                <i class="fas fa-file-invoice-dollar fa-4x icon-primary mb-3"></i>
                <h5 class="card-title">Total Invoices</h5>
                <p class="display-6 counter text-primary mb-2">105</p>
                <p class="card-text">Manage and review all invoices</p>
              </div>
              <a href="admin-invoices.php" class="stretched-link" aria-label="Open Invoices"></a>
            </div>
          </div>

          <!-- Total Vendors Card -->
          <div class="col-md-6 col-lg-3">
            <div class="dashboard-card card-success text-center h-100 position-relative">
              <div class="card-body">
                <span class="stat-badge badge-success">
                  <i class="fas fa-check me-1"></i>Verified
                </span>
                <i class="fas fa-users fa-4x icon-success mb-3"></i>
                <h5 class="card-title">Total Vendors</h5>
                <p class="display-6 counter text-success mb-2">120</p>
                <p class="card-text">Active registered vendors</p>
              </div>
              <a href="admin-vendors.php" class="stretched-link" aria-label="Open Vendors"></a>
            </div>
          </div>

          <!-- Pending Reviews Card -->
          <div class="col-md-6 col-lg-3">
            <div class="dashboard-card card-warning text-center h-100 position-relative">
              <div class="card-body">
                <span class="stat-badge badge-warning">
                  <i class="fas fa-exclamation me-1"></i>Urgent
                </span>
                <i class="fas fa-clock fa-4x icon-warning mb-3"></i>
                <h5 class="card-title">Pending Reviews</h5>
                <p class="display-6 counter text-warning mb-2">15</p>
                <p class="card-text">Awaiting approval</p>
              </div>
              <a href="admin-invoices.php?status=pending" class="stretched-link" aria-label="Pending Invoices"></a>
            </div>
          </div>

          <!-- Approved Invoices Card -->
          <div class="col-md-6 col-lg-3">
            <div class="dashboard-card card-info text-center h-100 position-relative">
              <div class="card-body">
                <span class="stat-badge badge-info">
                  <i class="fas fa-thumbs-up me-1"></i>Done
                </span>
                <i class="fas fa-check-circle fa-4x icon-info mb-3"></i>
                <h5 class="card-title">Approved Invoices</h5>
                <p class="display-6 counter text-info mb-2">85</p>
                <p class="card-text">Successfully processed</p>
              </div>
              <a href="admin-invoices.php?status=approved" class="stretched-link" aria-label="Approved Invoices"></a>
            </div>
          </div>
        </div>

        <!-- Charts Section -->
        <div class="row g-4">
          <!-- Line Chart -->
          <div class="col-lg-8">
            <div class="card chart-card h-100">
              <div class="card-header bg-primary">
                <i class="fas fa-chart-line me-2"></i>Invoices Over Time
              </div>
              <div class="card-body">
                <canvas id="invoicesChart" style="min-height: 300px;"></canvas>
              </div>
            </div>
          </div>

          <!-- Pie Chart -->
          <div class="col-lg-4">
            <div class="card chart-card h-100">
              <div class="card-header bg-success">
                <i class="fas fa-chart-pie me-2"></i>Status Breakdown
              </div>
              <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="statusChart" style="max-height: 300px;"></canvas>
              </div>
            </div>
          </div>
        </div>

        <!-- Additional Info Cards -->
        <div class="row g-4 mt-4">
          <div class="col-md-4">
            <div class="dashboard-card text-center h-100" style="animation-delay: 0.7s;">
              <div class="card-body">
                <i class="fas fa-dollar-sign fa-3x mb-3" style="color: #11998e;"></i>
                <h5 class="card-title">Total Value</h5>
                <p class="display-6 text-success mb-0">$2.4M</p>
                <small class="text-muted">Year to date</small>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="dashboard-card text-center h-100" style="animation-delay: 0.8s;">
              <div class="card-body">
                <i class="fas fa-calendar-day fa-3x mb-3" style="color: #667eea;"></i>
                <h5 class="card-title">This Month</h5>
                <p class="display-6 text-primary mb-0">42</p>
                <small class="text-muted">Invoices processed</small>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="dashboard-card text-center h-100" style="animation-delay: 0.9s;">
              <div class="card-body">
                <i class="fas fa-percentage fa-3x mb-3" style="color: #f093fb;"></i>
                <h5 class="card-title">Success Rate</h5>
                <p class="display-6" style="color: #f093fb;" class="mb-0">94%</p>
                <small class="text-muted">Approval rate</small>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>
  </div>

  <!-- Footer -->
  <footer class="text-light text-center py-3">
    <div class="container">
      <p class="mb-0">
        <i class="fas fa-copyright me-1"></i>2025 Intelligent Document Platform. All rights reserved.
      </p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // Line chart for invoices over time with enhanced styling
    const ctx1 = document.getElementById('invoicesChart').getContext('2d');
    const gradient1 = ctx1.createLinearGradient(0, 0, 0, 400);
    gradient1.addColorStop(0, 'rgba(102, 126, 234, 0.5)');
    gradient1.addColorStop(1, 'rgba(102, 126, 234, 0.05)');

    new Chart(ctx1, {
      type: 'line',
      data: {
        labels: ['January', 'February', 'March', 'April', 'May', 'June'],
        datasets: [{
          label: 'Invoices Processed',
          data: [12, 19, 15, 25, 22, 30],
          borderColor: '#667eea',
          backgroundColor: gradient1,
          borderWidth: 3,
          fill: true,
          tension: 0.4,
          pointRadius: 6,
          pointBackgroundColor: '#667eea',
          pointBorderColor: '#fff',
          pointBorderWidth: 3,
          pointHoverRadius: 8
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: true,
            position: 'top',
            labels: {
              font: {
                size: 14,
                family: 'Inter',
                weight: '600'
              },
              padding: 20,
              usePointStyle: true
            }
          },
          tooltip: {
            backgroundColor: 'rgba(0, 0, 0, 0.8)',
            padding: 12,
            titleFont: {
              size: 14,
              family: 'Inter',
              weight: '600'
            },
            bodyFont: {
              size: 13,
              family: 'Inter'
            },
            cornerRadius: 8
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: {
              color: 'rgba(0, 0, 0, 0.05)',
              drawBorder: false
            },
            ticks: {
              font: {
                family: 'Inter',
                size: 12
              }
            }
          },
          x: {
            grid: {
              display: false
            },
            ticks: {
              font: {
                family: 'Inter',
                size: 12
              }
            }
          }
        }
      }
    });

    // Doughnut chart for status breakdown with enhanced styling
    new Chart(document.getElementById('statusChart'), {
      type: 'doughnut',
      data: {
        labels: ['Pending', 'Approved', 'Rejected'],
        datasets: [{
          data: [15, 85, 5],
          backgroundColor: [
            'rgba(240, 147, 251, 0.8)',
            'rgba(17, 153, 142, 0.8)',
            'rgba(235, 51, 73, 0.8)'
          ],
          borderColor: [
            '#f093fb',
            '#11998e',
            '#eb3349'
          ],
          borderWidth: 3,
          hoverOffset: 10
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: {
            display: true,
            position: 'bottom',
            labels: {
              font: {
                size: 13,
                family: 'Inter',
                weight: '600'
              },
              padding: 20,
              usePointStyle: true,
              pointStyle: 'circle'
            }
          },
          tooltip: {
            backgroundColor: 'rgba(0, 0, 0, 0.8)',
            padding: 12,
            titleFont: {
              size: 14,
              family: 'Inter',
              weight: '600'
            },
            bodyFont: {
              size: 13,
              family: 'Inter'
            },
            cornerRadius: 8,
            callbacks: {
              label: function(context) {
                let label = context.label || '';
                let value = context.parsed || 0;
                let total = context.dataset.data.reduce((a, b) => a + b, 0);
                let percentage = ((value / total) * 100).toFixed(1);
                return `${label}: ${value} (${percentage}%)`;
              }
            }
          }
        },
        cutout: '65%'
      }
    });

    // Animate numbers on page load
    document.addEventListener('DOMContentLoaded', function() {
      const counters = document.querySelectorAll('.counter');
      counters.forEach(counter => {
        const target = parseInt(counter.innerText);
        let count = 0;
        const speed = 2000 / target;
        
        const updateCount = () => {
          if (count < target) {
            count++;
            counter.innerText = count;
            setTimeout(updateCount, speed);
          } else {
            counter.innerText = target;
          }
        };
        
        setTimeout(updateCount, 600);
      });
    });
  </script>
</body>
</html>