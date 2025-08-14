<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>smart building</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
</head>
<body>

    <div class="top-bar">
    <div class="container d-flex justify-content-between align-items-center flex-wrap">
      <div class="d-flex align-items-center gap-3 tok">
        <i class="bi bi-phone"></i> <a href="tel:+919876543210">+91 98765 43210</a>
        <i class="bi bi-envelope ms-3"></i> <a href="mailto:info@arkiontech.com">info@arkiont.com</a>
      </div>
      <div class="social-icons ">
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-whatsapp"></i></a>
        <a href="https://www.instagram.com/arkion_tech/"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-youtube"></i></a>
      </div>
    </div>
  </div>

  <div id="preloader">
  <div class="loader"></div>
</div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="images/logo.png" alt="Logo" width="190px" class="me-2">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav mb-2 mb-lg-0 gap-3">
          <li class="nav-item"><a class="nav-link  fw-bold" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link  fw-bold" href="about.php">About Us</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle fw-bold" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown">Our Services</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item fw-bold" href="hvac.php">HVAC System</a></li>
              <li><a class="dropdown-item ink fw-bold" href="smartbuliding.php"> Smart Building system</a></li>
              <li><a class="dropdown-item fw-bold" href="electrical.php"> Electrical Systems</a></li>
              <li><a class="dropdown-item fw-bold" href="industrial.php"> Industrial Equipment Solutions</a></li>
              <li><a class="dropdown-item fw-bold" href="cleanroom.php"> Clean Room</a></li>
              <li><a class="dropdown-item fw-bold" href="windmillservice.php">Windmill Service</a></li>
              <li><a class="dropdown-item fw-bold" href="solarinstall.php">Solar Installation</a></li> 
              
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link fw-bold " href="whychoose.php">Why Choose</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="blog.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="contact.php">Contact Us</a></li>
          <li class="nav-item"><a href="contact.php" class="btn btn-quote nav-link ms-lg-3 mt-2 mt-lg-0">GET A QUOTE</a></li>
        </ul>
        
      </div>
    </div>
  </nav>

  <section class="smart-banner">
    <h1> Smart Building Systems</h1>
  </section>


  <div class="container mt-5">
    <div class="row text-center">
      <h2 style="color: #071952;font-weight: 600;"> Smart spaces today for a greener, sustainable tomorrow</h2>
      <p style="font-size: 19px;margin-top: 2rem;"> In an era driven by data, efficiency, and sustainability, smart buildings are the future of urban infrastructure. <br>At Arkion Tech, we offer integrated Smart Building Systems that unify HVAC, lighting, security, and <br>mechanical systems into a single intelligent automation platform — transforming traditional spaces into <br>smart, self-regulating environments.</p>
    </div>
  </div>


  <div class="container-fluid px-0 mt-5" data-aos="fade-down">
  
  <!-- Row 1 -->
  <div class="row no-gutters">
    <div class="col-12 col-md-3 col-no-padding img-card">
      <img src="images/smarttw.jpeg" alt="HVAC">
    </div>
    <div class="col-12 col-md-3 col-no-padding card-custom text-cyan text-center">
      <h4>Smart HVAC Integration</h4>
      <p style="font-size: 18px;margin-top: 1rem;">Automate HVAC systems <br> for ideal comfort with <br> low energy use.</p>
    </div>
    <div class="col-12 col-md-3 col-no-padding img-card">
      <img src="images/smartthre.jpeg" alt="Lighting">
    </div>
    <div class="col-12 col-md-3 col-no-padding card-custom text-cyan text-center">
      <h4>Lighting Automation</h4>
      <p style="font-size: 18px;margin-top: 1rem;">Control lighting based on <br> occupancy  and daylight <br> to save energy.</p>
    </div>
  </div>
  <div class="orange-divider"></div>

  <!-- Row 2 -->
  <div class="row no-gutters">
    <div class="col-12 col-md-3 col-no-padding card-custom text-navy text-center">
      <h4>IoT Sensor Deployment</h4>
      <p style="font-size: 18px;margin-top: 1rem;">Use smart sensors for <br> real-time monitoring and <br> automation.</p>
    </div>
    <div class="col-12 col-md-3 col-no-padding img-card">
      <img src="images/smartfou.jpeg" alt="IoT">
    </div>
    <div class="col-12 col-md-3 col-no-padding card-custom text-navy text-center">
      <h4>Energy Monitoring & <br> Optimization</h4>
      <p style="font-size: 18px;margin-top: 1rem;">Track and reduce energy <br> usage with intelligent <br> analytics.</p>
    </div>
    <div class="col-12 col-md-3 col-no-padding img-card">
      <img src="images/smartfiv.jpeg" alt="Energy">
    </div>
  </div>
  <div class="orange-divider"></div>

  <!-- Row 3 -->
  <div class="row no-gutters">
    <div class="col-12 col-md-3 col-no-padding img-card">
      <img src="images/smartsi.jpeg" alt="Access">
    </div>
    <div class="col-12 col-md-3 col-no-padding card-custom text-cyan text-center">
      <h4>Smart Access & Security <br> Systems</h4>
      <p style="font-size: 18px;margin-top: 1rem;">Automate doors, <br> surveillance, and  access <br> for enhanced safety.</p>
    </div>
    <div class="col-12 col-md-3 col-no-padding img-card">
      <img src="images/smartseven.png" alt="Fire">
    </div>
    <div class="col-12 col-md-3 col-no-padding card-custom text-cyan text-center">
      <h4>Fire & Safety Automation</h4>
      <p style="font-size: 18px;margin-top: 1rem;">Integrate alarms and <br> detectors for faster <br> emergency response.</p>
    </div>
  </div>
  <div class="orange-divider"></div>

  <!-- Row 4 -->
  <div class="row no-gutters">
    <div class="col-12 col-md-3 col-no-padding card-custom text-navy text-center">
      <h4>Custom Dashboard & <br> Mobile App Development</h4>
      <p style="font-size: 18px;margin-top: 1rem;">Monitor and manage <br> systems remotely via <br> web or app.</p>
    </div>
    <div class="col-12 col-md-3 col-no-padding img-card">
      <img src="images/smarteigh.jpeg" alt="Dashboard">
    </div>
    <div class="col-12 col-md-3 col-no-padding card-custom text-navy text-center">
      <h4>Retrofitting Existing <br> Buildings</h4>
      <p  style="font-size: 18px;margin-top: 1rem;">Upgrade old buildings <br> with smart tech without <br> major changes.</p>
    </div>
    <div class="col-12 col-md-3 col-no-padding img-card">
      <img src="images/smartnine.jpeg" alt="Retrofitting">
    </div>
  </div>

  
  </div>
</div>





<div class="container text-center my-5">
  <h3 class="mb-4" style="color: #001845; font-weight: bold;font-weight: 600;">APPLICATIONS</h3>
  
  <div class="row g-3">
    <div class="col-12 col-sm-6 col-lg-3" data-aos="flip-right">
      <div class="application-card" style="background-image: url('images/smartte.jpeg');">
        <div class="overlay"></div>
        <div class="application-content">
          <h4>Corporate Offices</h4>
          <p style="font-size: 18px;margin-top: 4rem;">Automate lighting, AC, and access control for higher energy savings and productivity.</p>
        </div>
      </div>
    </div>
    
    <div class="col-12 col-sm-6 col-lg-3" data-aos="flip-right">
      <div class="application-card" style="background-image: url('images/smarteleve.jpeg');">
        <div class="overlay"></div>
        <div class="application-content">
          <h4 style="margin-top: -20px;">Smart Homes</h4>
          <p style="font-size: 18px;margin-top: 4rem;">Control your appliances, lighting, and security from anywhere.</p>
        </div>
      </div>
    </div>
    
    <div class="col-12 col-sm-6 col-lg-3" data-aos="flip-right">
      <div class="application-card" style="background-image: url('images/smarttwelve.jpeg');">
        <div class="overlay"></div>
        <div class="application-content">
          <h4 style="margin-top: -30px;">Retail & <br> Commercial <br> Buildings</h4>
          <p style="font-size: 18px;margin-top: 1rem;">Maintain optimal environment while reducing operational costs.</p>
        </div>
      </div>
    </div>
    
    <div class="col-12 col-sm-6 col-lg-3" data-aos="flip-right">
      <div class="application-card" style="background-image: url('images/smartthirteen.jpeg');">
        <div class="overlay"></div>
        <div class="application-content">
          <h4 style="margin-top: -20px;">Industrial Units & <br> Tech Parks</h4>
          <p style="font-size: 18px;margin-top: 1.5rem;">Manage multiple systems across campuses with centralized control.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-4">
    <a href="contact.php" class="btn btn-orange">Upgrade Your Building</a>
  </div>
</div>


<div class="container-fluid" style="background-color: #071952;">
  <div class="container py-5">
  <h3 class="arkion-section-title">Why Choose Arkion Tech For Smart Buildings</h3>
  <div class="row text-white align-items-stretch justify-content-center">

    <!-- 1st Column -->
    <div class="col-12 col-md arkion-feature">
      <div class="arkion-feature-title">Complete <br> Solutions</div>
      <div class="arkion-feature-desc">From design to installation, we handle everything in-house.</div>
    </div>

    <!-- Divider -->
    <div class="d-none d-md-block col-md-auto arkion-divider-wrapper">
      <div class="arkion-divider"></div>
    </div>

    <!-- 2nd Column -->
    <div class="col-12 col-md arkion-feature">
      <div class="arkion-feature-title">Multi-System <br> Expertise</div>
      <div class="arkion-feature-desc">HVAC, electrical, lighting, security & more.</div>
    </div>

    <!-- Divider -->
    <div class="d-none d-md-block col-md-auto arkion-divider-wrapper">
      <div class="arkion-divider"></div>
    </div>

    <!-- 3rd Column -->
    <div class="col-12 col-md arkion-feature">
      <div class="arkion-feature-title">24/7 Support & <br> AMC</div>
      <div class="arkion-feature-desc">Reliable service with ongoing maintenance options.</div>
    </div>

    <!-- Divider -->
    <div class="d-none d-md-block col-md-auto arkion-divider-wrapper">
      <div class="arkion-divider"></div>
    </div>

    <!-- 4th Column -->
    <div class="col-12 col-md arkion-feature">
      <div class="arkion-feature-title">Smart Tech- <br>Driven</div>
      <div class="arkion-feature-desc">Powered by IoT, AI, and real-time data analytics.</div>
    </div>

    <!-- Divider -->
    <div class="d-none d-md-block col-md-auto arkion-divider-wrapper">
      <div class="arkion-divider"></div>
    </div>

    <!-- 5th Column -->
    <div class="col-12 col-md arkion-feature">
      <div class="arkion-feature-title">Scalable <br> Design</div>
      <div class="arkion-feature-desc">Easily expand systems as your needs grow.</div>
    </div>

  </div>

  <div class="text-center mt-4">
    <a style="font-size: 18px;" href="contact.php" class="btn arkion-button">Build Smart Now</a>
  </div>
</div>
</div>



  <footer class="footer mt-5">
    <button id="scrollTopBtn" title="Go to top">↑</button>
  <div class="container">
    <div class="row">
      <!-- Logo & Description -->
      <div class="col-md-3">
        <img src="images/logo.png" style="background-color: white;padding: 5px;" alt="ARKION TECH" class="footer-logo  mb-3"> <!-- Replace with your image -->
        <p><strong>Innovating Infrastructure for a Smarter Future — Efficient, Sustainable, Reliable, Integrated, Intelligent.</strong></p>
        <div class="socials-icons mt-3">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-whatsapp"></i></a>
          <a href="https://www.instagram.com/arkion_tech/"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-md-3">
        <div class="sections-title">QUICK LINKS</div>
        <p><a href="index.php">Home</a></p>
        <p><a href="about.php">About Us</a></p>
        <p><a href="hvac.php">Our Services</a></p>
        <p><a href="whychoose.php">Why Choose Us</a></p>
        <p><a href="blog.php">Blog</a></p>
        <p><a href="contact.php">Contact Us</a></p>
      </div>

      <!-- Services -->
      <div class="col-md-3">
        <div class="sections-title">SERVICES</div>
        <p><a href="hvac.php">HVAC Systems</a></p>
        <p><a href="smartbuliding.php">Smart Building Systems</a></p>
        <p><a href="electrical.php">Electrical Systems</a></p>
        <p><a href="industrial.php">Industrial Equipment Solutions</a></p>
        <p><a href="cleanroom.php">Clean Rooms</a></p>
        <p><a href="windmillservice.php">Windmill Project Consultancy</a></p>
        <p><a href="solarinstall.php">Solar Power Installation & Consulting</a></p>
      </div>

      <!-- Address -->
      <div class="col-md-3">
        <div class="sections-title">ADDRESS</div>
        <p><i class="fas fa-map-marker-alt icons"></i>Nagercoil TamilNadu</p>
        <p><i class="fas fa-envelope icons"></i><a class="mid" href="mailto:info@arkiontech.com">info@arkiont.com</a></p>
        <p><i class="fas fa-mobile-alt icons"></i><a href="tel:+919876543210">+91 98765 43210</a></p>
      </div>
    </div>
  </div>

  
</footer>
    <div class="container-fluid" style="background-color: #00838F;padding: 10px;">
        <div class="col-md-12">
            <p style="text-align: center;font-size: 18px;color: white;">Copyright © 2025 <strong>ARKION TECH.</strong> All Rights Reserved</p>
        </div>
    </div>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
    AOS.init();
    </script> 

     <script>
  // Show preloader for exactly 1 second, then reveal content
  window.addEventListener("load", function () {
    setTimeout(function () {
      document.getElementById("preloader").style.display = "none";
      document.getElementById("page-content").style.display = "block";
    }, 500); // 1000ms = 1 second
  });
</script>
<script>
  // Show button after scroll
  window.onscroll = function () {
    const btn = document.getElementById("scrollTopBtn");
    if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
      btn.style.display = "block";
    } else {
      btn.style.display = "none";
    }
  };

  // Scroll to top on click
  document.getElementById("scrollTopBtn").onclick = function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };
</script>
</body>
</html>