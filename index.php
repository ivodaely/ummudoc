<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Intelligent Document Platform</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Your CSS -->
  <link rel="stylesheet" href="css/style.css?v=2.24">

  <style>
    /* Page-specific tweaks so the text hugs the login card */
    .hero .hero-copy h1 { max-width: 28ch; margin-left: auto; }
    .hero .hero-copy .lead { max-width: 45ch; margin-left: auto; }
    @media (min-width: 768px) {
      .hero .hero-copy { max-width: 560px; }
    }
  </style>
</head>

<body>
  <!-- Header -->
  <header style="background-color:#D8CFC3;">
    <div class="container d-flex justify-content-between align-items-center py-3">
      <div class="logo fs-5 fw-bold">INTELLIGENT DOCUMENT PLATFORM</div>
      <nav class="menu">
        <a href="#" class="text-white me-3 text-decoration-none">Guidance</a>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero text-black py-5">
    <div class="container">
      <div class="row align-items-center gx-3">
        <!-- Left: Welcome Text (right-aligned, closer to card) -->
        <div class="col-md-5 mb-4 mb-md-0 d-flex">
          <div class="hero-copy ms-auto text-md-end">
            <h1 class="display-5 fw-bold text-dark">Welcome to <span style="font-weight:bold; color:red;text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">Yanmar Diesel Indonesia</span></h1>
            <p class="lead text-secondary mt-3" style="">Automate document processing using our intelligent platform powered by AI.</p>
          </div>
        </div>

        <!-- Right: Login Form -->
        <div class="col-md-5">
          <div class="card p-4 shadow-lg" style="background-color:rgba(255,255,255,0.2); backdrop-filter:blur(8px); border-radius:16px;">
            <h4 class="text-center mb-3" style="color:black">Login to Your Account</h4>
            <form action="do_login.php" method="post">
              <div class="mb-3">
                <input type="email" class="form-control rounded-pill" id="email" name="email" placeholder="Enter email" required>
              </div>
              <div class="mb-3">
                <input type="password" class="form-control rounded-pill" id="password" name="password" placeholder="Enter password" required>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn rounded-pill" style="background:orange">Login</button>
              </div>
            </form>
            <p class="text-center text-muted mt-3" style="font-size:0.9rem;">
              Don't have an account? <a href="register.html" class="text-primary">Register here</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Info / News -->
 <!-- News & Updates (4 full-width squares) -->
 <section class="news-grid">
   <div class="container-fluid px-0">
     <div class="row g-0 row-cols-1 row-cols-md-2 row-cols-lg-4">

       <!-- Card 1 -->
       <div class="col">
         <a href="#" class="news-card tone-blue" style="background-image:url('img/news/news1.jpg');">
           <div class="news-overlay"></div>
           <div class="news-content">
             <h3 class="news-title">Platform v1.1 Launched</h3>
             <p class="news-summary">Faster OCR, better accuracy, and a smoother upload flow are now live for all users.</p>
             <span class="btn btn-sm btn-light px-3">Read more</span>
           </div>
         </a>
       </div>

       <!-- Card 2 -->
       <div class="col">
         <a href="#" class="news-card tone-green" style="background-image:url('img/news/news2.jpg');">
           <div class="news-overlay"></div>
           <div class="news-content">
             <h3 class="news-title">New Vendor Onboarding</h3>
             <p class="news-summary">Self-service registration with automated KYC and document checks.</p>
             <span class="btn btn-sm btn-light px-3">Read more</span>
           </div>
         </a>
       </div>

       <!-- Card 3 -->
       <div class="col">
         <a href="#" class="news-card tone-orange" style="background-image:url('img/news/news3.jpg');">
           <div class="news-overlay"></div>
           <div class="news-content">
             <h3 class="news-title">AP Automation Tips</h3>
             <p class="news-summary">Five quick wins to reduce manual touchpoints in accounts payable.</p>
             <span class="btn btn-sm btn-light px-3">Read more</span>
           </div>
         </a>
       </div>

       <!-- Card 4 -->
       <div class="col">
         <a href="#" class="news-card tone-purple" style="background-image:url('img/news/news4.jpg');">
           <div class="news-overlay"></div>
           <div class="news-content">
             <h3 class="news-title">Security Update</h3>
             <p class="news-summary">SOC 2 improvements and new audit logs available in your dashboard.</p>
             <span class="btn btn-sm btn-light px-3">Read more</span>
           </div>
         </a>
       </div>

     </div>
   </div>
 </section>

  <!-- Footer -->
  <footer class="bg-dark text-light text-center py-3">
    <div class="container">
      <p class="mb-0">&copy; 2025 Intelligent Document Platform. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>