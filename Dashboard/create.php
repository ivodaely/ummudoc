<?php
session_start();
include "connect.php";
$userid = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>PAPYRUSH</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<style>
	body {
	  font-family: Arial, sans-serif;
	  margin: 0;
	  padding: 0;
	}
	.form-container {
	  
	}
	.sidebar {
	  background-color: #7FAACD !important;
	  width: 170px !important;
	  min-width: 170px !important;
	}
	.sidebar .nav-item,
	.sidebar .nav-link,
	.sidebar .collapse-inner,
	.sidebar .sidebar-heading,
	.sidebar .sidebar-brand {
	  max-width: 100%;
	  overflow: hidden;
	  text-overflow: ellipsis;
	  white-space: nowrap;
	}
	.header {
	  text-align: left;
	  font-weight: bold;
	  color: red;
	  font-size:18px;
	}
    .row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
    }
    .row label {
      width: 120px;
      display: inline-block;
	  color:red;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    table, th, td {
      border: 1px solid black;
	  color:red;
    }
    th, td {
      padding: 6px;
      text-align: center;
    }
    .signatures {
      margin-top: 30px;
      display: flex;
      justify-content: space-between;
      text-align: center;
    }
    .signature-box {
      width: 18%;
    }
    .footer-note {
      text-align: center;
      margin-top: 15px;
      font-style: italic;
    }
	.card .icon-bg {
	  position: absolute;
	  top: 50%;
	  left: -10px;
	  transform: translateY(-50%);
	  opacity: 0.1;
	  font-size: 5rem;
	}
	.card {
	  position: relative;
	  overflow: hidden;
	  padding-left: 30px;
	}
	.card a.btn:hover {
	  background-color: #7FAACD !important;
	  border-color: #7FAACD !important;
	  color: white !important;
	}
	
	.steps {
	  display: flex;
	  justify-content: space-between;
	  align-items: center;
	  margin-bottom: 40px;
	  position: relative;
	}

	.step {
	  flex: 1;
	  text-align: center;
	  position: relative;
	}

	.step span {
	  display: block;
	  margin-bottom: 8px;
	  font-weight: 600;
	  color: #4e73df;
	  position: relative;
	  z-index: 2;
	}

	/* Line connecting the dots */
	.steps::before {
	  content: "";
	  position: absolute;
	  top: 28px;
	  left: 0;
	  right: 0;
	  height: 2px;
	  background-color: #ccc;
	  z-index: 0;
	}

	/* Circle/Dot */
	.step::after {
	  content: "";
	  width: 20px;
	  height: 20px;
	  border-radius: 50%;
	  background-color: #ccc;
	  margin: 0 auto;
	  position: relative;
	  z-index: 2;
	  display: block;
	}

	.step.active::after {
	  background-color: #4e73df;
	}
	.step-content {
	  display: none;
	}

	.step-content.active {
	  display: block;
	}
  </style>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav  sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        
        <div class="sidebar-brand-text mx-3">PAPYRUSH</div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <div class="sidebar-heading">
        MY TASK
      </div>
      <li class="nav-item">
        <a class="nav-link" href="workspace.php">
          <i class="fas fa-desktop"></i>
          <span>Workspace</span>
        </a>
	</li>
      <!-- Nav Item - Pages Collapse Menu -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
          <i class="fas fa-fw fa-cog"></i>
          <span>Create</span>
        </a>
		<div class="collapse show" id="collapseTwo" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
			<div class="bg-white py-2 collapse-inner rounded">
				<h6 class="collapse-header">Document Creation</h6>
				<a class="collapse-item active" href="create.php">Add Documents</a>
				<a class="collapse-item" href="runsdoc.php">In Progress</a>
			</div>	
		</div>	
      </li>

      <!-- Nav Item - Utilities Collapse Menu -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities" aria-expanded="true" aria-controls="collapseUtilities">
          <i class="fas fa-fw fa-wrench"></i>
          <span>Approval Status</span>
        </a>
		<div class="collapse" id="collapseUtilities" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
			<div class="bg-white py-2 collapse-inner rounded">
				<h6 class="collapse-header">Document Approval</h6>
				<a class="collapse-item" href="indoc.php">Received Documents</a>
				<a class="collapse-item" href="donedoc.php">Done Documents</a>
			</div>	
		</div>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

            <!-- Nav Item - Search Dropdown (Visible Only XS) -->
            <li class="nav-item dropdown no-arrow d-sm-none">
              <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
              </a>
              <!-- Dropdown - Messages -->
              <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                <form class="form-inline mr-auto w-100 navbar-search">
                  <div class="input-group">
                    <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                    <div class="input-group-append">
                      <button class="btn btn-primary" type="button">
                        <i class="fas fa-search fa-sm"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </li>

            <!-- Nav Item - Messages -->
            <li class="nav-item dropdown no-arrow mx-1">
              <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-envelope fa-fw"></i>
                <!-- Counter - Messages -->
                <span class="badge badge-danger badge-counter">7</span>
              </a>
              <!-- Dropdown - Messages -->
              <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="messagesDropdown">
                <h6 class="dropdown-header">
                  Message Center
                </h6>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="dropdown-list-image mr-3">
                    <img class="rounded-circle" src="https://source.unsplash.com/fn_BT9fwg_E/60x60" alt="">
                    <div class="status-indicator bg-success"></div>
                  </div>
                  <div class="font-weight-bold">
                    <div class="text-truncate">Hi there! I am wondering if you can help me with a problem I've been having.</div>
                    <div class="small text-gray-500">Emily Fowler · 58m</div>
                  </div>
                </a>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="dropdown-list-image mr-3">
                    <img class="rounded-circle" src="https://source.unsplash.com/AU4VPcFN4LE/60x60" alt="">
                    <div class="status-indicator"></div>
                  </div>
                  <div>
                    <div class="text-truncate">I have the photos that you ordered last month, how would you like them sent to you?</div>
                    <div class="small text-gray-500">Jae Chun · 1d</div>
                  </div>
                </a>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="dropdown-list-image mr-3">
                    <img class="rounded-circle" src="https://source.unsplash.com/CS2uCrpNzJY/60x60" alt="">
                    <div class="status-indicator bg-warning"></div>
                  </div>
                  <div>
                    <div class="text-truncate">Last month's report looks great, I am very happy with the progress so far, keep up the good work!</div>
                    <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                  </div>
                </a>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="dropdown-list-image mr-3">
                    <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60" alt="">
                    <div class="status-indicator bg-success"></div>
                  </div>
                  <div>
                    <div class="text-truncate">Am I a good boy? The reason I ask is because someone told me that people say this to all dogs, even if they aren't good...</div>
                    <div class="small text-gray-500">Chicken the Dog · 2w</div>
                  </div>
                </a>
                <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
              </div>
            </li>

            <div class="topbar-divider d-none d-sm-block"></div>

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Valerie Luna</span>
               
              </a>
              <!-- Dropdown - User Information -->
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="#">
                  <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                  Profile
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                  Logout
                </a>
              </div>
            </li>

          </ul>

        </nav>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">CREATE DOCUMENTS</h1>
          </div>
		  <!-- Content Row -->
		  <!-- Content Row -->
		  <div class="form-container">
		    <div class="card-body">
		      <div class="form-wrapper">

		        <!-- Step Indicator -->
		        <div class="steps">
		          <div class="step step1 active"><span>Type</span></div>
		          <div class="step step2"><span>Info</span></div>
		          <div class="step step3"><span>Detail</span></div>
		          <div class="step step4"><span>Preview</span></div>
		        </div>

		        <!-- Multi-step Form -->
				<form id="multiStepForm" action="save_voucher.php" method="post" enctype="multipart/form-data">
		          <!-- Step 1: Type -->
		          <div class="step-content active" data-step="1">
					<div class="card px-0">  
		            <div class="form-group">
		              <div class="card-header">
					  	<label for="doc_type"><strong>Document Type</strong></label>
				  	  </div>
					  <div class="card-body">
		              	<select class="form-control" name="doc_type" id="doc_type" required>
		                	<option value="">Select type</option>
		               	 <option value="voucher">Voucher</option>
		              	</select>
						</div>
		            </div>
					</div>
		          </div>

		          <!-- Step 2: Info -->
		          <div class="step-content" data-step="2">
				  <div class="card px-0">  
					<div class="form-group">
	              <div class="card-header">
				  	<label for="doc_type"><strong>Main Information</strong></label>
			  	  </div>	
				  <div class="card-body">
		              <label for="tanggal">Tanggal</label>
		              <input type="date" name="tanggal" id="tanggal" class="form-control" style="width:70%;" required><br>
		              <input type="text" name="bbk_no" id="bbk_no" class="form-control" placeholder="B.B.K No."required>
		            </div>
				</div>
		            </div>
		          </div>

				  
				  <!-- Step 3: Detail -->
				  <div class="step-content" data-step="3">
				    <div class="card px-0">
				      <div class="card-header">
				        <label for="doc_type"><strong>Transaction Detail</strong></label>
				      </div>

				      <div class="card-body">
				        <!-- Row 1: Input Form -->
				        <div class="form-row align-items-end">
				          <div class="form-group col-md-2">
				            <input type="text" id="account_no" class="form-control" placeholder="Account No" required>
				          </div>
				          <div class="form-group col-md-2">
				            <input type="text" id="keterangan" class="form-control" placeholder="Keterangan" required>
				          </div>
				          <div class="form-group col-md-2">
				            <input type="text" id="bank_info" class="form-control" placeholder="Bank No.">
				          </div>
				          <div class="form-group col-md-2">
				            <input type="number" id="jumlah" class="form-control" placeholder="Jumlah" required>
				          </div>
				          <div class="form-group col-md-3">
				            <label style="font-size: 12px;">Supporting Docs</label>
				            <input type="file" id="supporting_docs" class="form-control-file" multiple>
				          </div>
				          <div class="form-group col-md-1 text-right">
				            <button type="button" class="btn btn-primary w-100" onclick="addTransaction()">Add</button>
				          </div>
				        </div>
				      </div>

				      <!-- Row 2: Transaction Table -->
				      <div class="card-body">
				        <div class="table-responsive">
				          <table class="table table-bordered" id="transactionTable">
				            <thead>
				              <tr>
				                <th>No. Account</th>
				                <th>Keterangan</th>
				                <th>Bank No.</th>
				                <th>Jumlah</th>
				                <th>File Name(s)</th>
				                <th>Action</th>
				              </tr>
				            </thead>
				            <tbody id="preview_table_body">
				              <!-- JavaScript will append transaction rows here -->
				            </tbody>
				          </table>
				        </div>
				      </div>
				    </div>
				  </div>

		          <!-- Step 4: Preview -->
		          <div class="step-content" data-step="4">
					<div class="form-template-wrapper" style="max-width: 900px; margin: 0 auto; border: 1px solid #333; padding: 30px; background-color: #f9f9f9;">
					            <div style="border: 1px solid red; display: inline-block; padding: 4px 12px; margin-bottom: 5px; color:red;">
					              FM.ACT.FIN-25
					            </div>
					            <div class="header">
					              PT NUSA TOYOTETSU<br>
					              <small>BUKTI PENGELUARAN BANK</small>
					            </div>

					            <div style="display: flex; flex-direction: column; align-items: flex-end; margin-top: -25px; margin-bottom: 10px;">
					              <div style="margin-bottom: 5px;"><strong>Tgl:</strong> <span id="preview_tanggal"></span></div>
					              <div><strong>B.B.K. No.:</strong> <span id="preview_bbk"></span></div>
					            </div>

					            <hr style="border: none; border-top: 2px solid red; margin: 2px 0;">
					            <hr style="border: none; border-top: 2px solid red; margin: 0 0 10px;">

					            <div style="margin-left: 20px;">
					              <div class="row" style="justify-content: flex-start;">
					                <label style="margin-right: 10px;">Dibayar kepada</label>
					                <input type="text" style="width: 300px;">
					              </div>

					              <div class="row" style="justify-content: flex-start;">
					                <label style="margin-right: 10px;">Jumlah uang</label>
					                <input type="text" style="width: 300px;">
					              </div>
					            </div>

								<table>
								  <thead>
								    <tr>
								      <th>NO. ACCOUNT</th>
								      <th>KETERANGAN</th>
								      <th>BANK NO. CQ/BG</th>
								      <th>JUMLAH</th>
								    </tr>
								  </thead>
								  <tbody id="voucherPreviewBody">
								    <!-- JavaScript will populate this -->
								  </tbody>
								  <tfoot>
								    <tr>
								      <td colspan="3"><strong>Total</strong></td>
								      <td id="voucherPreviewTotal"></td>
								    </tr>
								  </tfoot>
								</table>

					            <div class="signatures">
					              <div class="signature-box">Pembukuan</div>
					              <div class="signature-box">Bag. yg bersangkutan</div>
					              <div class="signature-box">Bag. Keuangan</div>
					              <div class="signature-box">Pimpinan</div>
					              <div class="signature-box">Penerima</div>
					            </div>

					            <div class="footer-note">Bukti harap dilampirkan</div>
					          </div>

		            <div class="text-center mt-3">
		              <button type="submit" class="btn btn-success" id="finalSubmit" onclick="submitForm()">Submit</button>
		            </div>
		          </div>

		          <!-- Navigation Buttons -->
		          <div class="buttons text-center mt-4">
		            <button type="button" class="btn btn-secondary" id="prevBtn" onclick="nextStep(-1)" disabled>Previous</button>
		            <button type="button" class="btn btn-primary" id="nextBtn" onclick="nextStep(1)">Next</button>
		          </div>
		        </form>

		      </div>
		    </div>
		  </div>
		  </div>
         
	  	
      </div>
      <!-- End of Main Content -->

      <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>Copyright &copy; PAPYRUSH 2025</span>
          </div>
        </div>
      </footer>
      <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <a class="btn btn-primary" href="login.html">Logout</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="vendor/chart.js/Chart.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="js/demo/chart-area-demo.js"></script>
  <script src="js/demo/chart-pie-demo.js"></script>
  
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      let currentStep = 1;
      const steps = document.querySelectorAll('.step-content');
      const indicators = document.querySelectorAll('.step');

      function showStep(n) {
        steps.forEach(s => s.classList.remove('active'));
        indicators.forEach(i => i.classList.remove('active'));
        steps[n - 1].classList.add('active');
        indicators[n - 1].classList.add('active');
        document.getElementById('prevBtn').disabled = n === 1;
        document.getElementById('nextBtn').style.display = n === steps.length ? 'none' : 'inline-block';
      }

      window.nextStep = function (n) {
        if (n === 1 && currentStep < steps.length) {
          currentStep++;
        } else if (n === -1 && currentStep > 1) {
          currentStep--;
        }
        showStep(currentStep);
      }

      showStep(currentStep);
    });
  </script>


<script>
function addTransaction() {
  const tableBody = document.getElementById('transactionTable').querySelector('tbody');

  // Grab values from the inputs in the current form row
  const account = document.getElementById('account_no').value;
  const ket = document.getElementById('keterangan').value;
  const bank = document.getElementById('bank_info').value;
  const jumlah = document.getElementById('jumlah').value;
  const files = document.getElementById('supporting_docs').files;

  if (!account || !ket || !jumlah) {
    alert('Please fill in at least Account No, Keterangan, and Jumlah.');
    return;
  }

  // Create a new table row
  const row = document.createElement('tr');

  // Prepare hidden inputs to be submitted
  let fileNames = '';
  for (let i = 0; i < files.length; i++) {
    fileNames += files[i].name + (i < files.length - 1 ? ', ' : '');
  }

  row.innerHTML = `
    <td>
      <input type="hidden" name="account_no[]" value="${account}">
      ${account}
    </td>
    <td>
      <input type="hidden" name="keterangan[]" value="${ket}">
      ${ket}
    </td>
    <td>
      <input type="hidden" name="bank_info[]" value="${bank}">
      ${bank}
    </td>
    <td>
      <input type="hidden" name="jumlah[]" value="${jumlah}">
      ${jumlah}
    </td>
    <td>${fileNames}</td>
    <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">Delete</button></td>
  `;

  tableBody.appendChild(row);

  // Clear inputs for next entry
  document.getElementById('account_no').value = '';
  document.getElementById('keterangan').value = '';
  document.getElementById('bank_info').value = '';
  document.getElementById('jumlah').value = '';
  document.getElementById('supporting_docs').value = "";
}
</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    let currentStep = 1;
    const steps = document.querySelectorAll('.step-content');
    const indicators = document.querySelectorAll('.step');

    function showStep(n) {
      steps.forEach(s => s.classList.remove('active'));
      indicators.forEach(i => i.classList.remove('active'));
      steps[n - 1].classList.add('active');
      indicators[n - 1].classList.add('active');
      document.getElementById('prevBtn').disabled = n === 1;
      document.getElementById('nextBtn').style.display = n === steps.length ? 'none' : 'inline-block';

      if (n === 4) {
        updatePreview(); // Trigger preview update when reaching Step 4
      }
    }

    window.nextStep = function (n) {
      if (n === 1 && currentStep < steps.length) {
        currentStep++;
      } else if (n === -1 && currentStep > 1) {
        currentStep--;
      }
      showStep(currentStep);
    }

    showStep(currentStep);
  });

  function addTransaction() {
    const tableBody = document.getElementById('transactionTable').querySelector('tbody');

    const account = document.getElementById('account_no').value;
    const ket = document.getElementById('keterangan').value;
    const bank = document.getElementById('bank_info').value;
    const jumlah = document.getElementById('jumlah').value;
    const files = document.getElementById('supporting_docs').files;

    if (!account || !ket || !jumlah) {
      alert('Please fill in at least Account No, Keterangan, and Jumlah.');
      return;
    }

    let fileNames = '';
    for (let i = 0; i < files.length; i++) {
      fileNames += files[i].name + (i < files.length - 1 ? ', ' : '');
    }

    const row = document.createElement('tr');
    row.innerHTML = `
      <td>
        <input type="hidden" name="account_no[]" value="${account}">
        ${account}
      </td>
      <td>
        <input type="hidden" name="keterangan[]" value="${ket}">
        ${ket}
      </td>
      <td>
        <input type="hidden" name="bank_info[]" value="${bank}">
        ${bank}
      </td>
      <td>
        <input type="hidden" name="jumlah[]" value="${jumlah}">
        ${jumlah}
      </td>
      <td>${fileNames}</td>
      <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">Delete</button></td>
    `;

    tableBody.appendChild(row);

    document.getElementById('account_no').value = '';
    document.getElementById('keterangan').value = '';
    document.getElementById('bank_info').value = '';
    document.getElementById('jumlah').value = '';
    document.getElementById('supporting_docs').value = "";
  }

  function updatePreview() {
    document.getElementById('preview_tanggal').textContent = document.getElementById('tanggal').value;
    document.getElementById('preview_bbk').textContent = document.getElementById('bbk_no').value;

    const previewBody = document.getElementById('voucherPreviewBody');
    const tableRows = document.querySelectorAll('#transactionTable tbody tr');

    let total = 0;
    previewBody.innerHTML = '';

    tableRows.forEach(row => {
      const cells = row.querySelectorAll('td');
      const account = cells[0].textContent;
      const ket = cells[1].textContent;
      const bank = cells[2].textContent;
      const jumlah = parseFloat(cells[3].textContent) || 0;
      total += jumlah;

      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${account}</td>
        <td>${ket}</td>
        <td>${bank}</td>
        <td>${jumlah.toLocaleString()}</td>
      `;
      previewBody.appendChild(tr);
    });

    document.getElementById('voucherPreviewTotal').textContent = total.toLocaleString();
  }
</script>

<script>
function submitForm() {
  const form = document.getElementById('multiStepForm');
  form.submit(); // manually triggers form submission
}
</script>
</body>


</html>
