<?php
	include "connect.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>PAPYRUSH</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
	
	
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    	
	 <style>
        /* Styles for the popup container */
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 999;
            justify-content: center;
            align-items: center;
        }

        /* Styles for the popup content */
        .popup-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
        }

        /* Styles for the language list */
        ul {
            list-style-type: none;
            padding: 0;
        }

        ul li {
            margin: 10px 0;
        }

        /* Styles for the links */
        a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
		
		.customx {
  border: 1px solid #ccc;
  display: inline-block;
  padding: 6px 12px;
  cursor: pointer;
  background-color: #f2f2f2;
  color: #333;
  border-radius: 4px;
  transition: background-color 0.3s;
}

.customx:hover {
  background-color: #e0e0e0;
}

/* Hide the actual file input */
#fileInput {
  display: none;
}

.image-handling {
    max-width: 90%;
    max-height: 500px;
    overflow-y: auto;
    align-items: center;
    position:relative;
   margin-left:auto;
   margin-right:auto;
    
    z-index: 999; /* Set a higher z-index to ensure it's above other content */
}



.image-handling img {
    max-width: 100%; /* Ensure images don't exceed the container width */
    height: auto; /* Maintain aspect ratio */
}

.iconx{
	max-width:200px;
	height:5%;
	margin-bottom:0;
}

.iconx img{
    max-width:100%;
}

.fixed-navbar {
    background-color: #ffffff; /* Set your desired background color here */
    z-index:1000;
}

    </style>

</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
   
    <!-- Topbar End -->


    <!-- Navbar & Carousel Start -->
    <div class="container-fluid position-relative p-0">
         <nav class="navbar navbar-expand-lg navbar-white px-5 py-3 py-lg-0 fixed-navbar">
                <div class="iconx">
   				<a href="index.php" class="navbar-brand p-0">
   					PAPYRUSH
   				</a>
               </div>
               <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                   <span class="fa fa-bars"></span>
               </button>
               <div class="collapse navbar-collapse" id="navbarCollapse">
                   <div class="navbar-nav ms-auto py-0">
                       <a href="index.php" class="nav-item nav-link active">&nbsp;</a>
                       <a href="#komplainform" class="nav-item nav-link">&nbsp;</a>
                       <a href="#kontak" class="nav-item nav-link">&nbsp;</a>
                   </div>
                   <div class="d-flex align-items-center ms-3">
                       <a href="index.php" class="btn btn-secondary py-2 px-4">
                           <i class="fa fa-arrow me-2"></i>BACK
                       </a>
                   </div>
               </div>
           </nav>

		
 <div class="container-fluid bg-primary py-1 bg-header" style="margin-bottom: 90px;">
            <div class="row py-5">
                <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                    <h1 class="display-4 text-white animated zoomIn">INTERNAL ONLY</h1>
					<p class="display-8 text-white">NUSA TOYOTETSU CORP</p>
                </div>
            </div>
        </div>
</div>
   
     <!-- Quote Start -->
    <div class="container" data-wow-delay="0.1s" style="width:500px; position:relative; top:-30px;">
        
            <div class="row" >
                <div class="col">
                    
                        <form method="post" action="Dashboard/login_do.php">
                            <div class="row align-items-center"> 
                                    <input type="text" id="noker" name="noker" class="form-control bg-light border-2" placeholder="Nomor Pekerja" style="height:50px;">
                            </div>
							<div class="row align-items-center"> 
                                    <input type="password" id="pass" name="pass" class="form-control bg-light border-2" placeholder="Password" style="height:50px;">
                            </div>
							<div class="row align-items-center">
                                    <button class="btn btn-dark w-100 py-3" type="submit">Masuk</button>
									<?php
										if (isset($_GET['err'])) {
											$err = $_GET['err'];
											echo $err;
											
										} else {
											echo'';
										}

									?>
                            </div>
                           
                        </form>
                    </div>
                </div>
            </div>
        
    </div>
    <!-- Quote End -->

   <!-- Footer Start -->
   <div id="kontak" class="container-fluid bg-dark text-light mt-5 wow fadeInUp" data-wow-delay="0.1s">
       <div class="container">
           <div class="row gx-5">
               <div class="col-lg-4 col-md-6 footer-about">
                   <div class="d-flex flex-column align-items-center justify-content-center text-center h-100 p-4" style="background:#dadce8;">
                       <a href="#" class="navbar-brand">
                          PAPYRUSH
                       </a>
                       <p class="mt-3 mb-4">Media Approval Dokumen Digital.</p>
                       <form action="" hidden>
                           <div class="input-group">
                               <input type="text" class="form-control border-white p-3" placeholder="Your Email">
                               <button class="btn btn-dark">Sign Up</button>
                           </div>
                       </form>
                   </div>
               </div>
               <div class="col-lg-8 col-md-6">
                   <div class="row gx-5">
                   </div>
               </div>
           </div>
       </div>
   </div>
   <div class="container-fluid text-white" style="background: #061429;">
       
   </div>
   <!-- Footer End -->

	


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
	
	<script>
    // JavaScript to start the carousel
    $(document).ready(function () {
        $('#header-carousel').carousel('cycle');
    });
</script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

</body>
<script>
          $(document).ready(function() {
            $("#datepicker").datepicker();
        });
    </script>
</html>