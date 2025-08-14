<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clean Room</title>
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
              <li><a class="dropdown-item fw-bold" href="smartbuliding.php"> Smart Building system</a></li>
              <li><a class="dropdown-item fw-bold" href="electrical.php"> Electrical Systems</a></li>
              <li><a class="dropdown-item fw-bold" href="industrial.php"> Industrial Equipment Solutions</a></li>
              <li><a class="dropdown-item ink fw-bold" href="cleanroom.php"> Clean Room</a></li>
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

  <section class="clean-banner">
    <h1>Clean Room</h1>
  </section>

  <div class="container mt-5">
    <div class="row text-center">
      <h2 style="color: #071952;font-weight: 600;" > Precision-Engineered Cleanroom Solutions for Critical Environments</h2>
      <p style="font-size: 19px;margin-top: 2rem;"> At Arkion Tech, we specialize in designing and building cleanrooms that meet the most stringent industry <br>standards for air purity, contamination control, and environmental regulation. Whether for pharmaceuticals, <br>electronics, biotech, food processing, or healthcare — we deliver turnkey cleanroom solutions tailored to <br>your specific operational and regulatory requirements.</p>
    </div>
  </div>


   <section class="section-padding container-fluid mt-5" style="background-image: url('images/cleanone.jpeg');">
    <div class="container">
      <div class="row">
        <!-- Repeat this column for each card -->
        <!-- Card 1 -->
        <div class="col-md-6 col-lg-4">
          <div class="service-box" data-aos="flip-right">
            <div class="img-wrapper">
              <img src="images/cleantwo.png" alt="Cleanroom Design" />
              <div class="hex-outer">
              <div class="hex-inner">01</div>
            </div>
            </div>

            <h4 style="color: white;">Cleanroom Design & <br> Classification</h4>
            <p style="font-size: 17px;text-align: center;margin-top: 2rem;" >Design of ISO-classified <br> cleanrooms (ISO Class 5–9) <br> tailored to pharmaceutical, <br> electronic, lab, and food safety <br> standards.</p>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-6 col-lg-4">
          <div class="service-box" data-aos="flip-right">
            <div class="img-wrapper">
              <img src="images/cleanthree.png" alt="Construction" />
                <div class="hex-outer">
              <div class="hex-inner">02</div>
            </div>
            </div>
            <h4 style="color: white;">Modular Cleanroom <br> Construction</h4>
            <p style="font-size: 17px;text-align: center;margin-top: 2rem;">Installation of PUF/HPL panel <br> systems for fast, hygienic, and <br> scalable cleanroom <br> infrastructure.</p>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-6 col-lg-4">
          <div class="service-box" data-aos="flip-right">
            <div class="img-wrapper">
              <img src="images/cleanfour.png" alt="Lighting" />
                <div class="hex-outer">
              <div class="hex-inner">03</div>
            </div>
            </div>
            <h4 style="color: white;">Cleanroom Lighting & <br> Anti-Static Electricals</h4>
            <p style="font-size: 17px;text-align: center;margin-top: 2rem;">Bright, low-heat, <br> contamination-free lighting and <br> static-safe electrical systems <br> for electronics and pharma <br> applications.</p>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="col-md-6 col-lg-4">
          <div class="service-box" data-aos="flip-right">
            <div class="img-wrapper">
              <img src="images/cleanfive.png" alt="Lighting" />
                <div class="hex-outer">
              <div class="hex-inner">04</div>
            </div>
            </div>
            <h4 style="color: white;">Pass Boxes & <br> Air Showers</h4>
            <p style="font-size: 17px;text-align: center;margin-top: 2rem;"> Interlocked pass-through <br> chambers and air showers to <br> prevent contamination between <br> sterile and non-sterile areas.</p>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="col-md-6 col-lg-4">
          <div class="service-box" data-aos="flip-right">
            <div class="img-wrapper">
              <img src="images/cleansix.png" alt="Lighting" />
                <div class="hex-outer">
              <div class="hex-inner">05</div>
            </div>
            </div>
            <h4 style="color: white;"> Cleanroom Flooring & <br> Wall Finishes</h4>
            <p style="font-size: 17px;text-align: center;margin-top: 2rem;"> Seamless, antimicrobial vinyl <br> flooring, epoxy-coated surfaces, <br> and flush walls for easy cleaning <br> and hygiene.</p>
          </div>
        </div>

        <!-- Card 6 -->
        <div class="col-md-6 col-lg-4">
          <div class="service-box" data-aos="flip-right">
            <div class="img-wrapper">
              <img src="images/cleanseven.png" alt="Validation" />
                <div class="hex-outer">
              <div class="hex-inner">06</div>
            </div>
            </div>
            <h4 style="color: white;">Validation & <br> Documentation</h4>
            <p style="font-size: 17px;text-align: center;margin-top: 2rem;">Cleanroom validation (DQ/IQ/OQ/PQ), <br> airflow testing, particle <br> count monitoring, and support <br> for regulatory audits.</p>
          </div>
        </div>

        <!-- Card 7 -->
        <div class="col-md-6 col-lg-4">
          <div class="service-box" data-aos="flip-right">
            <div class="img-wrapper">
              <img src="images/cleaneight.png" alt="Filtration" />
                            <div class="hex-outer">
              <div class="hex-inner">07</div>
            </div>
            </div>
            <h4 style="color: white;">HEPA/ULPA Filtration <br> Systems</h4>
            <p style="font-size: 17px;text-align: center;margin-top: 2rem;">Air filtration systems to remove <br> airborne particles — essential <br> for drug production, chip  <br>manufacturing, and sensitive lab work.</p>
          </div>
        </div>

        <!-- Card 8 -->
        <div class="col-md-6 col-lg-4">
          <div class="service-box" data-aos="flip-right">
            <div class="img-wrapper">
              <img src="images/cleannine.png" alt="GMP" />
                <div class="hex-outer">
              <div class="hex-inner">08</div>
            </div>
            </div>
            <h4 style="color: white;">GMP & HACCP <br> Compliance Setup</h4>
            <p style="font-size: 17px;text-align: center;margin-top: 2rem;">Cleanroom construction aligned <br> with GMP (for pharma) and <br> HACCP (for food) to meet global <br> regulatory expectations.</p>
          </div>
        </div>

        <!-- Card 9 -->
        <div class="col-md-6 col-lg-4">
          <div class="service-box" data-aos="flip-right">
            <div class="img-wrapper">
              <img src="images/cleanten.png" alt="Maintenance" />
                <div class="hex-outer">
              <div class="hex-inner">09</div>
            </div>
            </div>
            <h4 style="color: white;">AMC & Maintenance <br> Services</h4>
            <p style="font-size: 17px;text-align: center;margin-top: 2rem;">Regular maintenance, filter <br> replacement, calibration, and <br> emergency support to keep the <br> cleanroom audit-ready and efficient.</p>
          </div>
        </div>
      </div>

      <div class="text-center mt-4">
        <a href="contact.php" style="font-size: 19px;" class="btn btn-orange">Design My Cleanroom</a>
      </div>
    </div>
  </section>


  <section class="industry-section container-fluid" style="background-color: #ebf4f6;padding-bottom: 100px;" data-aos="fade-down">
    <h2 class="industry-title">INDUSTRIES WE SERVE</h2>

    <div class="d-none d-md-block">
      <div class="circle-layout">
        <!-- Icons around -->
        <div class="icon-block pos1" >
          <div class="iconss-circle"><i class="fa fa-industry"></i></div>
          <div class="icon-label"> Industrial Facilities & 
Manufacturing Units</div>
        </div>
        <div class="icon-block pos2">
          <div class="iconss-circle"><i class="fa fa-dna"></i></div>
          <div class="icon-label"> Biotech & Life 
Sciences Facilities</div>
        </div>
        <div class="icon-block pos3">
          <div class="iconss-circle"><i class="fa fa-microchip"></i></div>
          <div class="icon-label"> Semiconductor & 
Electronics Production</div>
        </div>
        <div class="icon-block pos4" style="margin-top: 3rem;">
          <div class="iconss-circle"><i class="fa fa-hospital"></i></div>
          <div class="icon-label"> Hospitals & 
Healthcare Labs</div>
        </div>
        <div class="icon-block pos5" style="margin-top: 3rem;">
          <div class="iconss-circle"><i class="fa fa-utensils"></i></div>
          <div class="icon-label"> Food & Beverage 
Processing Plants</div>
        </div>
        <div class="icon-block pos6" style="margin-top: 3rem;">
          <div class="iconss-circle"><i class="fa fa-vials"></i></div>
          <div class="icon-label"> Research & Diagnostic 
Laboratories</div>
        </div>
        <div class="icon-block pos7">
          <div class="iconss-circle"><i class="fa fa-rocket"></i></div>
          <div class="icon-label"> Aerospace & 
Precision Engineering</div>
        </div>
        <div class="icon-block pos8">
          <div class="iconss-circle"><i class="fa fa-car-battery"></i></div>
          <div class="icon-label"> Automotive & EV Battery 
Manufacturing</div>
        </div>

        <!-- Center Circle -->
        <div class="central-circle">ARKION<span>TECH</span></div>
      </div>
    </div>

    <!-- Mobile / Tablet View -->
    <div class="d-md-none">
      <div class="central-circle">ARKION<span>TECH</span></div>
      <div class="icon-grid mt-4">
        <div class="icon-block">
          <div class="iconss-circle"><i class="fas fa-vial"></i></div>
          <div class="icon-label"> Industrial Facilities & 
Manufacturing Units</div>
        </div>
        <div class="icon-block">
          <div class="iconss-circle"><i class="fa fa-dna"></i></div>
          <div class="icon-label"> Biotech & Life 
Sciences Facilities</div>
        </div>
        <div class="icon-block">
          <div class="iconss-circle"><i class="fa fa-microchip"></i></div>
          <div class="icon-label"> Semiconductor & 
Electronics Production</div>
        </div>
        <div class="icon-block">
          <div class="iconss-circle"><i class="fa fa-hospital"></i></div>
          <div class="icon-label"> Hospitals & 
Healthcare Labs</div>
        </div>
        <div class="icon-block">
          <div class="iconss-circle"><i class="fa fa-utensils"></i></div>
          <div class="icon-label"> Food & Beverage 
Processing Plants</div>
        </div>
        <div class="icon-block">
          <div class="iconss-circle"><i class="fas fa-glass-whiskey"></i></div>
          <div class="icon-label"> Research & Diagnostic 
Laboratories</div>
        </div>
        <div class="icon-block">
          <div class="iconss-circle"><i class="fa fa-rocket"></i></div>
          <div class="icon-label"> Aerospace & 
Precision Engineering</div>
        </div>
        <div class="icon-block">
          <div class="iconss-circle"><i class="fa fa-car-battery"></i></div>
          <div class="icon-label"> Automotive & EV Battery 
Manufacturing</div>
        </div>
      </div>
    </div>

  </section>

  <div class="container px-0 mt-5">
    <h2 class="text-center" style="color: #071952;font-weight: 600;">Why Choose Arkion Tech for Clean Rooms</h2>

    <!-- First Row -->
    <div class="row no-gutters mt-5">
      <div class="col-md-4 col-12">
        <div class="grid-card bg-blue">
          <h4 style="font-weight: 700;">Expertise Across <br> Regulated Industries</h4>
          <p style="font-size: 18px;margin-top:1rem;">Proven experience in <br> pharma, electronics, food, <br> and biotech cleanroom <br> environments.</p>
        </div>
      </div>
      <div class="col-md-4 col-12">
        <div class="grid-card bg-cyan">
          <h4 style="font-weight: 700;">Compliance-Driven <br> Design Approach</h4>
          <p  style="font-size: 18px;margin-top:1rem;">We integrate ISO 14644, <br> GMP, HACCP, and FDA <br> requirements from Day <br> One.</p>
        </div>
      </div>
      <div class="col-md-4 col-12">
        <div class="grid-card bg-blue">
          <h4 style="font-weight: 700;">Modular & Scalable <br> Build Systems</h4>
          <p  style="font-size: 18px;margin-top:1rem;">Efficient modular <br> construction that allows for <br> faster deployment and <br> easy expansion.</p>
        </div>
      </div>
    </div>

    <!-- Second Row -->
    <div class="row no-gutters">
      <div class="col-md-4 col-12">
        <div class="grid-card bg-cyan">
          <h4 style="font-weight: 700;">End-to-End Project <br> Execution</h4>
          <p  style="font-size: 18px;margin-top:1rem;">From concept to <br> commissioning and <br> validation — all under one <br> roof.</p>
        </div>
      </div>
      <div class="col-md-4 col-12">
        <div class="grid-card bg-blue">
          <h4 style="font-weight: 700;">Reliable After-Sales <br> Support</h4>
          <p  style="font-size: 18px;margin-top:1rem;">AMC plans, revalidation, <br> and 24x7 technical <br> assistance to keep your <br> cleanroom running <br> smoothly.</p>
        </div>
      </div>
      <div class="col-md-4 col-12">
        <div class="grid-card bg-cyan">
          <h4 style="font-weight: 700;">Air Handling & <br> Filtration Solutions</h4>
          <p  style="font-size: 18px;margin-top:1rem;">Advanced HEPA/ULPA <br> systems and HVAC <br> integration ensure optimal <br> air purity and climate <br> control for critical <br> operations.</p>
        </div>
      </div>
    </div>

    <!-- CTA Button -->
    <div class="ctas-button">
      <a href="contact.php" style="font-size: 19px;padding-left: 35px;padding-right: 35px;" class="btn">Build with Arkion</a>
    </div>
  </div>



  <footer class="footer">
    <button id="scrollTopBtn" title="Go to top">↑</button>
  <div class="container">
    <div class="row">
      <!-- Logo & Description -->
      <div class="col-md-3">
        <img src="images/logo.png" style="background-color: white;padding: 5px;" alt="ARKION TECH" class="footer-logo  mb-3"> <!-- Replace with your image -->
        <p><strong>Innovating Infrastructure for a Smarter Future — Efficient, Sustainable, Reliable, Integrated, Intelligent.</strong></p>
        <div class="social-icons mt-3">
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
        <p><i class="fas fa-envelope icons"></i><a href="mailto:info@arkiontech.com">info@arkiont.com</a></p>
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