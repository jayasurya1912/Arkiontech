<?php

include('config/connect.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>blogs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
       <style>
        figure.image img {
            width: 700px;
            height: auto;
            max-width: 100%;

        }

        .blogimg {
            width: 600px;
            height: auto;
            max-width: 100%;

        }
    </style>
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
              <li><a class="dropdown-item" href="hvac.php">HVAC System</a></li>
              <li><a class="dropdown-item" href="smartbuliding.php"> Smart Building system</a></li>
              <li><a class="dropdown-item" href="electrical.php"> Electrical Systems</a></li>
              <li><a class="dropdown-item" href="industrial.php"> Industrial EquipmentSolutions</a></li>
              <li><a class="dropdown-item" href="cleanroom.php"> Clean Room</a></li>
              <li><a class="dropdown-item" href="windmillservice.php">Windmill Service</a></li>
              <li><a class="dropdown-item" href="solarinstall.php">Solar Installation</a></li> 
              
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



    <div class="container mb-5" style="margin-top: 70px;">
            <div class="row justify-content-center">

                <div class="col-lg-8 ">
                    <h4 class="text-center ">Blogs</h4>
                    <div class="form-group mt-5">
                        <input type="text" class="form-control w-30" id="searcinput" placeholder="blogs">

                    </div>
                    <?php
                    $query = "SELECT * from blogs ORDER BY ID DESC";
                    $query_run = mysqli_query($con, $query);
                    if (mysqli_num_rows($query_run) > 0) {
                        while ($row = mysqli_fetch_assoc($query_run)) {


                    ?>

                            <div class="card card-blog mt-5">

                                <div class="card-body p-3 text-start">
                                    <div class="text-center">
                                        <img src="uploadsblogs/<?= $row['blogimg'] ?>" alt="" width="100%" height="auto" class="blogimg">
                                    </div>
                                  <div class="mt-5">
                                      <h3><?php echo $row['title'] ?></h3>
                                    <p><?php echo $row['blogcontent'] ?></p>
                                    <p><a href="viewblog.php?id=<?php echo $row['ID']; ?>">Read more</a></p>
                                  </div>
                                    <div class="d-flex justify-content-between">
                                        <h6 class="text-muted">Arkion Tech</h6>

                                        <h6><?php echo date('d-m-Y ', strtotime($row['created_at'])); ?></h6>
                                    </div>
                                </div>
                            </div>

                        <?php     }
                    } else { ?>

                        <h4 class="text-center">Not posted</h4>
                    <?php } ?>

                </div>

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
</body>

</html>