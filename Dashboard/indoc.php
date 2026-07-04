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
	  color:black;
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
				<a class="collapse-item" href="create.php">Add Documents</a>
				<a class="collapse-item active" href="runsdoc.php">In Progress</a>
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
            <h1 class="h3 mb-0 text-gray-800">Document Creation and Approval</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
          </div>

          <!-- Content Row -->
         
			  <div class="container-fluid">
			    <div class="row justify-content-center">
			      <div class="col-lg-12">
			        <div class="card shadow mb-4">
			          <div class="card-header py-3">
			            <h6 class="m-0 font-weight-bold text-primary">Received Docs</h6>
			          </div>
			          <div class="card-body">
			            <table class="table table-bordered table-hover table-striped">
							<?php
							include 'connect.php';

							$query = "
							  SELECT 
							    v.id AS voucher_id,
							    v.user_id,
							    v.doc_type,
							    v.tanggal,
							    v.bbk_no,
							    va.vc_approval_id,
							    va.reviewer_id,
							    va.approve_status
							  FROM vouchers v
							  LEFT JOIN voucher_approval va ON v.id = va.voucherid
							  ORDER BY v.tanggal DESC
							";
							$result = $con->query($query);
							$no = 1;
							?>

							<thead class="thead-light">
							    <tr>
							      <th>No</th>
							      <th>Date</th>
							      <th>User</th>
							      <th>Document Type</th>
							      <th>B.B.K No</th>
							      <th>Voucher</th>
							      <th>Other Docs</th>
							      <th>Status</th>
							      <th>Action</th>
							    </tr>
							  </thead>
							  <tbody>
							    <?php $no = 1; while($row = $result->fetch_assoc()): ?>
							    <tr>
							      <td><?= $no++ ?></td>
							      <td><?= htmlspecialchars($row['tanggal']) ?></td>
							      <td><?= htmlspecialchars($row['user_id']) ?></td>
							      <td><?= htmlspecialchars($row['doc_type']) ?></td>
							      <td><?= htmlspecialchars($row['bbk_no']) ?></td>
							      <td>
							        <a href="showvoucher.php?id=<?= $row['voucher_id'] ?>" target="_blank" class="btn btn-sm btn-info">View</a>
							      </td>
							      <td>
							        <?php
							        $vid = $row['voucher_id'];
							        $docs = $con->query("SELECT filepath FROM voucher_files vf JOIN voucher_details vd ON vf.detail_id = vd.id WHERE vd.voucher_id = $vid");
							        while ($doc = $docs->fetch_assoc()) {
							          echo '<a href="' . htmlspecialchars($doc['filepath']) . '" target="_blank" style="margin-right:5px;">
							                  <i class="fas fa-file-alt fa-lg text-primary"></i>
							                </a>';
							        }
							        ?>
							      </td>
							      <td><?= htmlspecialchars($row['approve_status'] ?? 'Pending') ?></td>
							      <td>
							        <button class="btn btn-sm btn-primary approve-btn" data-id="<?= $row['voucher_id'] ?>">Approve</button> |
							        <a href="#" class="btn btn-sm btn-secondary">Disapprove</a>
							      </td>
							    </tr>
							    <?php endwhile; ?>
							  </tbody>
						</table>	
			          </div>
			        </div>
			      </div>
			    </div>
			 
			  
		  </div>

        </div>
        <!-- /.container-fluid -->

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
	    document.querySelectorAll('.run-btn').forEach(button => {
	      button.addEventListener('click', () => {
	        document.getElementById('voucherIdInput').value = button.dataset.id;
	        document.getElementById('requestorIdInput').value = button.dataset.user;
	      });
	    });
	  });
  </script>
	  
 <script>
	 document.addEventListener('DOMContentLoaded', function () {
	     document.querySelectorAll('.check-btn').forEach(button => {
	         button.addEventListener('click', () => {
	             const voucherId = button.dataset.id;

	             fetch(`get_status.php?id=${voucherId}`)
	                 .then(response => response.json())
	                 .then(data => {
	                     document.getElementById('docStatusText').textContent = data.status || 'Unknown';
	                     document.getElementById('reviewerName').textContent = data.reviewer || 'N/A';
	                 })
	                 .catch(err => {
	                     document.getElementById('docStatusText').textContent = 'Error';
	                     document.getElementById('reviewerName').textContent = 'Unable to load reviewer';
	                 });
	         });
	     });
	 });
 </script>	  
<script>	 
	 document.addEventListener('DOMContentLoaded', function () {
	   const approveButtons = document.querySelectorAll('.approve-btn');
	   const voucherPreview = document.getElementById('voucherPreview');
	   const proceedBtn = document.getElementById('proceedBtn');
	   let currentVoucherId = null;

	   approveButtons.forEach(button => {
	     button.addEventListener('click', function () {
	       currentVoucherId = this.getAttribute('data-id');
	       voucherPreview.src = `showvoucher.php?id=${currentVoucherId}`;
	       $('#approvalModal').modal('show');
	     });
	   });

	   proceedBtn.addEventListener('click', function () {
	     if (currentVoucherId) {
	       fetch('generate_pdf.php', {
	         method: 'POST',
	         headers: { 'Content-Type': 'application/json' },
	         body: JSON.stringify({ voucher_id: currentVoucherId })
	       })
	       .then(response => response.json())
	       .then(data => {
	         if (data.success) {
	           alert('PDF generated and approval status updated.');
	           $('#approvalModal').modal('hide');
	           location.reload(); // Refresh the page to reflect changes
	         } else {
	           alert('An error occurred: ' + data.message);
	         }
	       })
	       .catch(error => {
	         console.error('Error:', error);
	         alert('An unexpected error occurred.');
	       });
	     }
	   });
	 });
</script>

<!-- Modal -->
<div class="modal fade" id="submitModal" tabindex="-1" role="dialog" aria-labelledby="submitModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="approvalForm" method="post" action="submit_voucher.php">
      <input type="hidden" name="voucher_id" id="voucherIdInput">
      <input type="hidden" name="requestor_id" id="requestorIdInput" value="12345"> <!-- Replace with dynamic session/user ID -->
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Submit To:</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <label for="reviewer">Reviewer Name</label>
          <input list="reviewerList" name="reviewer_id" id="reviewer" class="form-control" placeholder="Type to search..." required>
          <datalist id="reviewerList">
            <?php
            $pekerja = $con->query("SELECT nama, nomor FROM db_pekerja");
            while ($p = $pekerja->fetch_assoc()) {
              echo '<option value="' . htmlspecialchars($p['nomor']) . '">' . htmlspecialchars($p['nama']) . '</option>';
            }
            ?>
          </datalist>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Submit</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- Check Status Modal -->
<div class="modal fade" id="checkModal" tabindex="-1" role="dialog" aria-labelledby="checkModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">DOCUMENT STATUS: <span id="docStatusText"></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <p><strong>REVIEWER:</strong> <span id="reviewerName"></span></p>
      </div>
    </div>
  </div>
</div>

<!-- Modal Voucher -->
<div class="modal fade" id="approvalModal" tabindex="-1" role="dialog" aria-labelledby="approvalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Voucher Preview</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <iframe id="voucherPreview" src="" width="100%" height="600px" frameborder="0"></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="proceedBtn">Proceed</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>
</body>

</html>
