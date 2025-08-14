<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">


      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
      
  
</head>
<body>

  <!-- Top Bar -->
  <div class="top-bar">
    <div class="container d-flex justify-content-between align-items-center flex-wrap">
      <div class="d-flex align-items-center gap-3 tok">
        <i class="bi bi-phone"></i> <a href="tel:+919876543210">+91 98765 43210</a>
        <i class="bi bi-envelope ms-3"></i> <a href="mailto:info@arkiontech.com">info@arkiont.com</a>
      </div>
      <div class="social-icons">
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
          <li class="nav-item"><a class="nav-link ink fw-bold" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="about.php">About Us</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle fw-bold" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown">Our Services</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item fw-bold" href="hvac.php">HVAC System</a></li>
              <li><a class="dropdown-item fw-bold" href="smartbuliding.php"> Smart Building system</a></li>
              <li><a class="dropdown-item fw-bold" href="electrical.php"> Electrical Systems</a></li>
              <li><a class="dropdown-item fw-bold" href="industrial.php"> Industrial Equipment Solutions</a></li>
              <li><a class="dropdown-item fw-bold" href="cleanroom.php"> Clean Room</a></li>
              <li><a class="dropdown-item fw-bold" href="windmillservice.php">Windmill Service</a></li>
              <li><a class="dropdown-item fw-bold" href="solarinstall.php">Solar Installation</a></li> 
              
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link fw-bold" href="whychoose.php">Why Choose</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="blog.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="contact.php">Contact Us</a></li>
          <li class="nav-item"><a href="contact.php" class="btn btn-quote nav-link ms-lg-3 mt-2 mt-lg-0">GET A QUOTE</a></li>
        </ul>
        
      </div>
    </div>
  </nav>

  <div id="hvacCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#hvacCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#hvacCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#hvacCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    <button type="button" data-bs-target="#hvacCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
  </div>

  <div class="carousel-inner">
    <!-- Slide 1 -->
    <div class="carousel-item active"data-bs-interval="2000">
      <img  src="images/banner.jpeg" class="d-block w-100 car" alt="HVAC system">
      <div class="carousel-caption text-center text-white">
        <h2>Next-Gen HVAC Solutions,<br>Engineered for Every Space</h2>
        <p class="mt-4">Residential complexes, office towers, industrial plants, or commercial<br>spaces — we engineer energy-efficient systems tailored for global comfort.</p>
        <a href="contact.php" class="btn btn-orange px-4 py-2 mt-3" style="font-size: 19px;">Request Your Custom HVAC Plan</a>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item" data-bs-interval="2000">
      <img src="images/bannerone.jpeg" class="d-block w-100 car" alt="Energy Efficient">
      <div class="carousel-caption text-center text-white">
        <h2>Complete Industrial & Commercial Solutions <br> Under One Roof</h2>
        <p>Pharmaceuticals, electronics, labs, manufacturing, logistics, and construction — custom cleanrooms, electrical systems, smart automation, and heavy equipment, all under one roof.</p>
        <a href="contact.php" class="btn btn-orange px-4 py-2 mt-3" style="font-size: 19px;">Explore End-to-End Solutions</a>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item" data-bs-interval="2000">
      <img src="images/bannertwo.jpeg" class="d-block w-100 car" alt="Industrial HVAC">
      <div class="carousel-caption text-center text-white">
        <h2 >Powering the Future with  Solar Excellence</h2>
        <p class="mt-4"> Homes, offices, factories, or warehouses — we specialize in high-performance rooftop and ground-mounted <br> solar systems, from design to maintenance.</p>
        <a href="contact.php" class="btn btn-orange px-4 py-2 mt-3" style="font-size: 19px;"> Generate Solar Blueprint</a>
      </div>
    </div>

    <!-- Slide 4 -->
    <div class="carousel-item" data-bs-interval="2000">
      <img src="images/bannerthree.jpg" class="d-block w-100 car" alt="Commercial Ventilation">
      <div class="carousel-caption text-center text-white">
        <h2>Your Partner in Sustainable Wind Energy</h2>
        <p class="mt-4">From feasibility to execution, we guide wind energy projects across industries, rural zones, and institutional setups for long-term impact.</p>
        <a href="contact.php" class="btn btn-orange px-4 py-2 mt-3" style="font-size: 19px;">Launch Wind Energy Roadmap</a>
      </div>
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#hvacCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#hvacCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<div class="container mt-5" data-aos="fade-down">
    <div class="row">
    <div class="col-lg-6" >
        <img src="images/mainabt.jpeg" width="100%" alt="">
    </div>
      <div class="col-lg-6 abtncont" style="padding: 15px;">
        <h2 style="color: #00164f; font-weight: 600;">ABOUT ARKION TECH</h2>
        <p style="font-size: 20px;margin-top: 2rem;text-align: justify;">
          Arkion Tech is a global leader in delivering innovative MEP works and sustainable energy solutions. From precision HVAC and cleanrooms to smart building systems and heavy industrial equipment—designed to elevate comfort, efficiency, and performance. Committed to sustainability, we also lead in solar power installation and wind energy consultancy, powering a smarter, greener tomorrow worldwide.
        </p>
        <div class="row g-2 about-list mt-3" style="font-size: 19px;">
          <div class="col-6"><i class="bi bi-check-circle-fill ti"></i> Global Impact</div>
          <div class="col-6"><i class="bi bi-check-circle-fill ti"></i> Precision Engineering</div>
          <div class="col-6 mt-4"><i class="bi bi-check-circle-fill ti"></i> Seamless Execution</div>
          <div class="col-6 mt-4"><i class="bi bi-check-circle-fill ti"></i> Sustainable Innovation</div>
        </div>
        <div style="margin-top: 4.8rem;">
        <a href="about.php" class="btn btn-readmore " style="font-size: 19px;">Read More</a>
        </div>
      </div>
      </div>
      </div>


      <div class="container " style="margin-top: 4rem;" >
        <div class="row">
          <div class="col-md-12 col-lg-12">
              <h2 style="text-align: center;color: #071952;font-weight: 900;">OUR SERVICES</h2>
          </div>
        </div>
      </div>


      <div class="container-fluid mt-3" data-aos="fade-down">
  <div class="slider-container">
    <button class="slider-btn left" onclick="moveLeft()">&#8249;</button>
    <div class="slider-track" id="sliderTrack">

      <div class="slider-card" style="background-image: url('images/serviceone.jpeg');">
        <div class="slider-card-content">
          <h5>01.</h5>
          <h3>HVAC Systems</h3>
          <p class="ap">Residential complexes, office towers, industrial plants, or commercial spaces – we deliver customized HVAC designs and installations for optimal comfort and energy efficiency.</p>
        </div>
      </div>

      <div class="slider-card" style="background-image: url('images/servicetwo.jpeg');">
        <div class="slider-card-content">
          <h5>02.</h5>
          <h3>Smart Building Systems</h3>
          <p class="ap">Modern offices, smart homes, commercial buildings, or tech parks – we integrate HVAC, lighting, and mechanical systems into one intelligent, energy-efficient automation platform.</p>
        </div>
      </div>

      <div class="slider-card" style="background-image: url('images/servicethree.jpeg');">
        <div class="slider-card-content">
          <h5>03.</h5>
          <h3>Electrical Systems</h3>
          <p class="ap">Whether it’s sub-stations for industrial units, power systems for offices, or special-purpose residential buildings – we handle end-to-end design and installation with reliability.</p>
        </div>
      </div>

      <!-- Additional 3 cards as placeholders -->
      <div class="slider-card" style="background-image: url('images/servicefiv.jpeg');">
        <div class="slider-card-content">
          <h5>04.</h5>
          <h3>Industrial Equipment Solutions</h3>
          <p style="margin-top: 3rem;font-size: 20px;"> Manufacturing plants, logistics hubs, warehouses, and construction sites – we provide full-service solutions for cranes, hoists, lifts, and other heavy industrial equipment.</p>
        </div>
      </div>

      <div class="slider-card" style="background-image: url('images/servicefour.jpeg');">
        <div class="slider-card-content">
          <h5>05.</h5>
          <h3>Clean Rooms</h3>
          <p class="ap"> Pharmaceutical units, electronic manufacturing, laboratories, and food processing – we create tailored cleanroom environments that meet stringent industry standards.</p>
        </div>
      </div>

      <div class="slider-card" style="background-image: url('images/servicesix.jpeg');">
        <div class="slider-card-content">
          <h5>06.</h5>
          <h3> Solar Power Installation & Consulting</h3>
          <p style="margin-top: 3rem;font-size: 20px;"> Manufacturing plants, logistics hubs, warehouses, and construction sites – we provide full-service solutions for cranes, hoists, lifts, and other heavy industrial equipment.</p>
        </div>
      </div>

      <div class="slider-card" style="background-image: url('images/serviceseven.jpeg');">
        <div class="slider-card-content">
          <h5>07.</h5>
          <h3>Windmill Project Consultancy</h3>
          <p style="margin-top: 3rem;font-size: 20px;"> From feasibility to execution, we offer expert guidance for wind energy projects across industries, rural sectors, and institutional setups.</p>
        </div>
      </div>

    </div>
    <button class="slider-btn right" onclick="moveRight()">&#8250;</button>
  </div>
</div>

<section class="chooses-us-section mt-5">
  <div class="container">
    <div class="row ">
      <!-- Left Column -->
      <div class="col-md-12 col-lg-5 mb-4 mb-md-0">
        <h2 class="chooses-us-title " style="font-weight: 600;">WHY CHOOSE US</h2>
        <p style="text-align: justify;font-size: 18px;margin-top: 2rem;" class="padin">
           At Arkion Tech, we blend innovation with engineering excellence to deliver reliable, future-ready solutions. Whether it's MEP works or sustainable energy systems, we ensure every project is executed with precision, quality, and client satisfaction at its core. We integrate smart technologies to optimize performance and energy efficiency. With a commitment to sustainability and innovation, we help shape infrastructure that stands the test of time. By leveraging cutting-edge technologies and sustainable practices.
          
        </p>
        <a href="whychoose.php" class="btn chooses-us-btn " style="font-size: 19px;margin-top: 1.5rem;margin-bottom: 2rem">Explore Why We’re Different</a>
      </div>

      <!-- Right Column with Carousel -->
      <div class="col-md-12 col-lg-7">
        <div id="chooseCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
          <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item  active">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="choosess-cardmm">
                    <img src="images/whyreprise.jpeg" style="padding: 10px;" class="w-100" alt="">
                    <div class="p-3">
                      <h5 class="cardm-title">End-to-End Expertise</h5>
                    </div>
                    <div class="choosess-cardmm-footer">
                      <i class="bi bi-gear-fill"></i>
                      <a href="whychoose.php">Read More</a>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="choosess-cardmm">
                    <img src="images/whytwo.jpeg" style="padding: 10px;" class="w-100" alt="">
                    <div class="p-3">
                      <h5 class="cardm-title">Industry-Wide Experience</h5>
                    </div>
                    <div class="choosess-cardmm-footer">
                      <i class="bi bi-person-vcard-fill"></i>
                      <a href="whychoose.php">Read More</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="choosess-cardmm">
                    <img src="images/whythre.jpeg" style="padding: 10px;" class="w-100" alt="">
                    <div class="p-3">
                      <h5 class="cardm-title">Smart Integration</h5>
                    </div>
                    <div class="choosess-cardmm-footer">
                      <i class="bi bi-cpu-fill"></i>
                      <a href="whychoose.php">Read More</a>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="choosess-cardmm">
                    <img src="images/whyfour.jpeg" style="padding: 10px;" class="w-100" alt="">
                    <div class="p-3">
                      <h5 class="cardm-title">Proactive Monitoring</h5>
                    </div>
                    <div class="choosess-cardmm-footer">
                      <i class="bi bi-eye-fill"></i>
                      <a href="whychoose.php">Read More</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="choosess-cardmm">
                    <img src="images/whthree.jpeg" style="padding: 10px;" class="w-100" alt="">
                    <div class="p-3">
                      <h5 class="cardm-title">Energy Efficiency</h5>
                    </div>
                    <div class="choosess-cardmm-footer">
                      <i class="bi bi-lightning-fill"></i>
                      <a href="whychoose.php">Read More</a>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="choosess-cardmm">
                    <img src="images/whtwo.jpeg" style="padding: 10px;" class="w-100" alt="">
                    <div class="p-3">
                      <h5 class="cardm-title">Client-Centric</h5>
                    </div>
                    <div class="choosess-cardmm-footer">
                      <i class="bi bi-people-fill"></i>
                      <a href="whychoose.php">Read More</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Dots Indicators -->
          <div class="carousel-indicators on">
            <button type="button" data-bs-target="#chooseCarousel" data-bs-slide-to="0" class="active"
              aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#chooseCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#chooseCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<div class="container-fluid" style="background-color: #ebf4f6;padding: 10px;">
<div class="container py-5">
  <div class="text-center mb-4">
    <h2 style="text-align: center;color: #071952;font-weight: 600;">INDUSTRIES WE SERVE</h3>
    <p class="mt-5" style="font-size: 20px;">At Arkion Tech, our versatile MEP and sustainable energy solutions cater to a wide <br> range of industries, ensuring efficiency, reliability, and innovation across every sector</p>
  </div>

  <div class="row g-4 mt-5">
    <!-- Box 1 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="industry-box" data-aos="flip-right">
        <div class="industry-icon">
          <i class="fa-solid fa-house" style="font-size: 35px;"></i>
        </div>
        <div class="industry-text">Residential Complexes & Housing Developments</div>
      </div>
    </div>

    <!-- Box 2 -->
    <div class="col-12 col-md-6 col-lg-3" >
      <div class="industry-box" data-aos="flip-right">
        <div class="industry-icon">
          <i class="fa-solid fa-building" style="font-size: 35px;"></i>
        </div>
        <div class="industry-text">Commercial Buildings & <br> Office Towers</div>
      </div>
    </div>

    <!-- Box 3 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="industry-box" data-aos="flip-right">
        <div class="industry-icon">
          <i class="fa-solid fa-industry" style="font-size: 35px;"></i>
        </div>
        <div class="industry-text">Industrial Plants & Manufacturing Facilities</div>
      </div>
    </div>

    <!-- Box 4 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="industry-box" data-aos="flip-right">
        <div class="industry-icon">
          <i class="fa-solid fa-microscope" style="font-size: 35px;"></i>
        </div>
        <div class="industry-text">Pharmaceutical & <br> Laboratory Environments</div>
      </div>
    </div>

    <!-- Box 5 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="industry-box" data-aos="flip-right">
        <div class="industry-icon">
          <i class="fa-solid fa-warehouse" style="font-size: 35px;"></i>
        </div>
        <div class="industry-text">Warehouses, Distribution & Logistics Centers</div>
      </div>
    </div>

    <!-- Box 6 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="industry-box" data-aos="flip-right">
        <div class="industry-icon">
          <i class="fa-solid fa-recycle" style="font-size: 35px;"></i>
        </div>
        <div class="industry-text">Renewable Energy <br> Installations & Projects</div>
      </div>
    </div>

    <!-- Box 7 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="industry-box" data-aos="flip-right">
        <div class="industry-icon">
          <i class="fa-solid fa-school" style="font-size: 35px;"></i>
        </div>
        <div class="industry-text">Tech Parks, Institutional & Educational Facilities</div>
      </div>
    </div>

    <!-- Box 8 -->
    <div class="col-12 col-md-6 col-lg-3">
      <div class="industry-box" data-aos="flip-right">
        <div class="industry-icon">
          <i class="fa-solid fa-bell-concierge" style="font-size: 35px;"></i>
        </div>
        <div class="industry-text">Hospitality & Hotels</div>
      </div>
    </div>
  </div>

  <!-- CTA Button -->
  <div class="text-center">
    <a href="contact.php" class="btn cta-button " style="font-size: 19px;">Let’s build your future together!</a>
  </div>
</div>

</div>

<div class="container py-5">
  <h3 class="testimonial-title" style="font-weight: 600;">WHAT OUR CLIENT SAYS</h3>
  <div class="row g-4 justify-content-center">
    <!-- Testimonial 1 -->
    <div class="col-12 col-md-6 col-lg-4">
      <div class="testimonial-card" >
        <div class="testimonial-img"></div>
        <div class="testimonial-name">R. Kumar</div>
        <div class="testimonial-role">Industrial Client</div>
        <div class="testimonial-text">“Arkion Tech delivered beyond expectations — expert,<br> reliable, and timely.”</div>
        <div class="stars">
          <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
        </div>
      </div>
    </div>

    <!-- Testimonial 2 -->
    <div class="col-12 col-md-6 col-lg-4">
      <div class="testimonial-card" >
        <div class="testimonial-img"></div>
        <div class="testimonial-name">S. Mehta</div>
        <div class="testimonial-role">Commercial Developer</div>
        <div class="testimonial-text">“Professional team, innovative solutions, and excellent <br> support throughout.”</div>
        <div class="stars">
          <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
        </div>
      </div>
    </div>

    <!-- Testimonial 3 -->
    <div class="col-12 col-md-6 col-lg-4">
      <div class="testimonial-card" >
        <div class="testimonial-img"></div>
        <div class="testimonial-name">L. Sharma</div>
        <div class="testimonial-role">Facility Manager</div>
        <div class="testimonial-text">“Our go-to partner for sustainable energy and smart <br> building projects.”</div>
        <div class="stars">
          <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
        </div>
      </div>
    </div>
  </div>
</div>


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

      <form>
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" placeholder="Full Name"  required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" placeholder="Email"  required>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input type="tel" class="form-control" placeholder="Phone Number"  required>
        </div>

        <div class="mb-3">
        <label class="form-label">Subject / Service Type</label>
        <select class="form-select" required>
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
          <textarea class="form-control" rows="4" placeholder="Message"  required></textarea>
        </div>
        <div class="text-center mt-5">
        <button type="submit" class="btn submit-btn" onclick="alert('Form submitted successfully!')" style="background-color: #088295; color: white;">Submit</button>
        </div>
        
      </form>
    </div>
  </div>
</div>

<section class="industry-banner">
  <div class="content">
    <h1 style="font-size: 45px;">Partner with Industry Leaders</h1>
    <p style="font-size: 20px;">Delivering precise MEP and sustainable energy solutions tailored to your project’s success.</p>
    <a href="contact.php" class="btn btn-orange mt-3" style="font-size: 19px;">Request A Consultation</a>
  </div>
</section>

<footer class="footer">
  <button id="scrollTopBtn" title="Go to top">↑</button>
  <div class="container" style="padding: 10px;">
    <div class="row">
      <!-- Logo & Description -->
      <div class="col-md-3">
        <img src="images/logo.png" style="background-color: white;padding: 5px;" alt="ARKION TECH" class="footer-logo  mb-3"> <!-- Replace with your image -->
        <p><strong>Innovating Infrastructure for a Smarter Future — Efficient, Sustainable, Reliable, Integrated, Intelligent.</strong></p>
        <div class="socials-icons mt-5">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-whatsapp"></i></a>
          <a href="https://www.instagram.com/arkion_tech/"><i class="bi bi-instagram"></i></a>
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


<script>
  let currentIndex = 0;
  const track = document.getElementById("sliderTrack");
  const cardse = document.querySelectorAll(".slider-card");
  const maxVisibleSlides = 4; // reset after 4 slides

  function updateSliderPosition() {
    const cardWidth = cardse[0].offsetWidth;
    track.style.transition = "transform 0.5s ease-in-out";
    track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
  }

  function moveRight() {
    currentIndex++;
    if (currentIndex >= maxVisibleSlides) {
      currentIndex = 0;
    }
    updateSliderPosition();
  }

  function moveLeft() {
    currentIndex--;
    if (currentIndex < 0) {
      currentIndex = maxVisibleSlides - 1;
    }
    updateSliderPosition();
  }

  // Auto-slide every 4 seconds
  setInterval(moveRight, 2000);

  // On resize, adjust position
  window.addEventListener("resize", updateSliderPosition);
</script>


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
