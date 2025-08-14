<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
              <li><a class="dropdown-item fw-bold" href="industrial.php"> Industrial EquipmentSolutions</a></li>
              <li><a class="dropdown-item fw-bold" href="cleanroom.php"> Clean Room</a></li>
              <li><a class="dropdown-item fw-bold" href="windmillservice.php">Windmill Service</a></li>
              <li><a class="dropdown-item fw-bold" href="solarinstall.php">Solar Installation</a></li> 
              
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link fw-bold " href="whychoose.php">Why Choose</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="blog.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link fw-bold ink" href="contact.php">Contact Us</a></li>
          <li class="nav-item"><a href="contact.php" class="btn btn-quote nav-link ms-lg-3 mt-2 mt-lg-0">GET A QUOTE</a></li>
        </ul>
        
      </div>
    </div>
  </nav>

  <section class="contact-banner">
    <h1>Contact us</h1>
  </section>

  

<div class="container my-5">
  <div class="row contact-section">
    <!-- Left Image -->
    <div class="col-md-6 p-0">
      <img src="images/solopannel.jpg" alt="Contact Us" class="contact-img h-100">
    </div>

    <!-- Right Form -->
    <div class="col-md-6 contact-form">
      <h3 class="fw-bold text-white mb-3">Send Us a Message</h3>
      <p class="text-muted">Have a project in mind or need expert advice? Fill out the form below and we’ll get back to you within 24 hours.</p>

      <form action="https://formsubmit.co/info@arkiont.com" method="post" >
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" placeholder="Full Name" name="fullname"  required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" placeholder="Email" name="email" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input type="tel" class="form-control" placeholder="Phone Number" name="phone" required>
        </div>

        <div class="mb-3">
        <label class="form-label">Subject / Service Type</label>
        <select class="form-select" name="servicetype" required>
          <option value="" disabled selected>Select Subject / Service Type</option>
          <option value="mep">HVAC Solutions</option>
          <option value="hvac"> Smart Building Systems</option>
          <option value="solar"> Electrical Systems</option>
          <option value="retrofit"> Industrial Equipment Solutions</option>
          <option value="automation"> Clean Rooms</option>
          <option value="consulting"> Windmill Project Consultancy</option>
          <option value=" Solar Power Installation & Consulting"> Solar Power Installation & Consulting</option>
        </select>
      </div>

        <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea class="form-control" rows="4" placeholder="Message" name="messsage" required></textarea>
        </div>
        <div class="text-center mt-5">
        <button type="submit" class="btn submit-btn" onclick="alert('Form submitted successfully!')" style="background-color: #088295; color: white;">Submit</button>
        </div>
        
      </form>
    </div>
  </div>
</div>

<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4 fw-bold">Business Hours</h2>
    <div class="table-responsive mt-5">
      <table class="table table-hover text-center align-middle business-hours-table">
        <thead class="table-dark">
          <tr>
            <th scope="col">Day</th>
            <th scope="col">Time</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Monday</td>
            <td>9:00 AM – 6:00 PM</td>
          </tr>
          <tr>
            <td>Tuesday</td>
            <td>9:00 AM – 6:00 PM</td>
          </tr>
          <tr>
            <td>Wednesday</td>
            <td>9:00 AM – 6:00 PM</td>
          </tr>
          <tr>
            <td>Thursday</td>
            <td>9:00 AM – 6:00 PM</td>
          </tr>
          <tr>
            <td>Friday</td>
            <td>9:00 AM – 6:00 PM</td>
          </tr>
          <tr>
            <td>Saturday</td>
            <td>10:00 AM – 2:00 PM</td>
          </tr>
          <tr class="table-danger">
            <td>Sunday</td>
            <td>Closed</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<div class="container-fluid">
    <div class="col-12">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d124393.45943514626!2d80.0520786972656!3d13.016838000000009!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a52673eaaf87071%3A0x666a070d309b8911!2sA%20R%20K%20Technologies!5e0!3m2!1sen!2sin!4v1748669077309!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</div>



<!-- Help Banner Section -->


<section class="industry-banners">
  <div class="content">
    <h1 style="font-size: 45px;"> Need Immediate Help?</h1>
    <p style="font-size: 19px;"> Call us directly at <a style="text-decoration: none;" href="tel:+919876543210" class="text-white fw-bold">+91 98765 43210</a><br>
      or drop an email to <a style="text-decoration: none;"  href="mailto:support@arkiontech.com" class="text-white fw-bold">support@arkiontech.com</a></p>
    <p style="font-size: 19px;">Our technical and service team is ready to assist you with any urgent queries.</p>
    
  </div>
</section>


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
</body>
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
</html>