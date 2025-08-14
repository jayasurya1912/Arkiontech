<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Windmill Service</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
              <li><a class="dropdown-item ink fw-bold" href="windmillservice.php">Windmill Service</a></li>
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

  <section class="wind-banner">
    <h1> Windmill Project <br>Consultancy</h1>
  </section>

  <div class="container mt-5">
    <div class="row text-center">
        <h2 style="color: #071952;font-weight: 600;"> Harnessing the Power of Wind with Precision and Expertise</h2>

        <p style="font-size: 20px;margin-top: 2rem;"> At Arkion Tech, we help industries, rural sectors, and institutions tap into the immense potential of wind <br>energy. With rising energy demands and a global shift toward sustainability, wind power has become a <br>dependable, cost-effective solution for clean electricity.</p>
        <p style="margin-top: 2rem;font-size: 20px;"> Our Windmill Project Consultancy service provides complete, end-to-end guidance—from early-stage <br>feasibility studies to on-ground execution and monitoring. Whether you're planning a standalone windmill <br>or a utility-scale wind farm, we bring the technical knowledge, industry insight, and execution support to <br>make your project successful.</p>
    </div>
  </div>


  <div class="container-fluid mt-5" style="background: url('images/windmillone.jpeg') center center/cover no-repeat;" data-aos="fade-down">
  <div class="container py-5">
  <h2 class="text-white text-center mb-4" style="font-weight: 600;">Our Comprehensive Services</h2>
  <div class="row align-items-center">
    <!-- Left: Content Panel -->
    <div class="col-md-6">
      <div class="services-section" id="serviceContent">
        <!-- Content will be loaded here -->
      </div>
    </div>

    <!-- Right: Image -->
    <div class="col-md-6 text-center order-md-2">
      
    </div>
  </div>
</div>
</div>

<script>
  const serviceSteps = [
    {
      title: "Feasibility Study & Site Analysis",
      number: "01",
      para:" We begin every wind energy project with a detailed site feasibility assessment, which includes",
      list: [
        "<strong>Wind Resource Assessment</strong> – We measure wind speed, direction, and consistency using advanced software and meteorological data.",
        "<strong>Topographical Evaluation</strong> – Land elevation, terrain, and accessibility are studied for optimal turbine placement.",
        "<strong>Environmental & Regulatory Check</strong> – We assess ecological impact, local laws, and government policies that could affect the project.",
        "<strong>Grid Connectivity Review</strong> – An analysis of how the project can connect to existing power infrastructure."
      ],
      buttonText: "Start Site Feasibility"
    },
    {
      title: "Turbine Design & Engineering",
      number: "02",
      para:"Once feasibility is established, we help structure your project with a clear roadmap. Our planning services include:",
      list: [
        "<strong>Project Timeline & Execution Strategy</strong> –  From land acquisition to commissioning.",
        "<strong>Detailed Cost Estimation</strong> –  Capital expenditure (CAPEX), operational expenditure (OPEX), and payback period calculations.",
        "<strong>ROI Projections & Break-even Analysis</strong> – Understand your long-term financial gains.",
        "<strong>Funding & Incentive Guidance</strong> – Information on loans, grants, and renewable energy subsidies."
      ],
      buttonText: "Request Financial Plan"
    },
    {
      title: "Technology Selection & System Design",
      number: "03",
      para:"Based on your site and power needs, we guide you in selecting the right:",
      list: [
        "<strong>Wind Turbine Technology</strong> – Horizontal-axis or vertical-axis turbines, depending on space and wind conditions.",
        "<strong>System Size & Scale </strong> – From micro-turbines for rural homes to multi-MW units for industrial plants.",
        "<strong>Hybrid Integration</strong> –  Combine wind power with solar or battery storage for round-the-clock energy availability.",
        "<strong>Layout & Infrastructure Design </strong> – Optimal positioning of turbines for maximum efficiency and minimal turbulence loss."
      ],
      buttonText: "Choose Your Wind System"
    },
    {
      title: "Vendor Coordination & Procurement Support",
      number: "04",
      para:"Procurement is a critical phase—cost, quality, and delivery time can impact your project’s success. We support you by:",
      list: [
        "<strong>Shortlisting Trusted Vendor</strong> For turbines, towers, controllers, foundations, and cables.",
        "<strong>Comparative Analysis</strong>  Price vs. performance evaluation of multiple suppliers.",
        "<strong>Bid Management & Negotiation Support</strong> – Ensuring all components function properly.",
        "<strong>Equipment Certification Verification</strong> – CE, IEC, or other international quality standards."
      ],
      buttonText: "Connect with Vendors"
    },
    {
      title: " Execution Support & Project Monitoring",
      number: "05",
      para:"Arkion Tech offers expert assistance during the construction, installation, and commissioning stages. Our execution support includes:",
      list: [
        "<strong>Project Management & Timeline Tracking</strong> –  Real-time monitoring of each project milestone.",
        "<strong>On-site Supervision</strong> – Quality checks, safety protocol enforcement, and contractor coordination.",
        "<strong>System Commissioning & Performance Testing</strong> – Verifying output against projected KPIs.",
        "<strong>Remote Monitoring Setup</strong> – Tools to track generation, downtime, and turbine health."
      ],
      buttonText: "Begin Project Execution"
    }
  ];

  let currentIndex = 0;

  function renderService(index) {
    const s = serviceSteps[index];
    document.getElementById("serviceContent").innerHTML = `
      <div class="d-flex justify-content-between align-items-start">
        <h4 class="highlight-title">${s.title}</h4>
        <div class="step-badge">${s.number}</div>
        
      </div>
      <p style="font-size:19px">${s.para}</p>
      <ul class="check-list">
        ${s.list.map(item => `<li>${item}</li>`).join('')}
      </ul>
      <a href="contact.php" class=" btn btn-orange">${s.buttonText}</a>
      <div class="d-flex justify-content-start mt-3">
        <button class="arrow-btn" onclick="prevService()">&lsaquo;</button>
        <button class="arrow-btn" onclick="nextService()">&rsaquo;</button>
      </div>
    `;
  }

  function prevService() {
    currentIndex = (currentIndex - 1 + serviceSteps.length) % serviceSteps.length;
    renderService(currentIndex);
  }

  function nextService() {
    currentIndex = (currentIndex + 1) % serviceSteps.length;
    renderService(currentIndex);
  }

  // Initialize
  renderService(currentIndex);
</script>

<div class="container-fluid" style="background-color: #ebf4f6;padding: 20px;">
<div class="container mt-5">
  <h2 class="text-center" style="color: #071952;font-weight: 600;">INDUSTRIES WE SERVE</h2>
  <div class="row" style="margin-top: 3rem;">
    <!-- Card 1 -->
    <div class="col-md-4 col-sm-6 mb-4">
      <div class="industry-card" data-aos="flip-right">
        <i class="bi bi-building-gear"></i>
        <h6 style="font-size: 19px;font-weight: 600;margin-top: 10px;">Industrial Facilities & <br> Manufacturing Units</h6>
      </div>
    </div>
    <!-- Card 2 -->
    <div class="col-md-4 col-sm-6 mb-4">
      <div class="industry-card" data-aos="flip-right">
         <i class="bi bi-lightning-fill"></i>
        <h6 style="font-size: 19px;font-weight: 600;margin-top: 10px;">Rural Electrification Projects</h6>
      </div>
    </div>
    <!-- Card 3 -->
    <div class="col-md-4 col-sm-6 mb-4">
      <div class="industry-card" data-aos="flip-right">
        <i class="bi bi-pencil-square"></i>
        <h6 style="font-size: 19px;font-weight: 600;margin-top: 10px;">Educational & Research Institutions</h6>
      </div>
    </div>
    </div>
    <div class="row">
    <!-- Card 4 -->
    <div class="col-md-4 col-sm-6 mb-4">
      <div class="industry-card" data-aos="flip-right">
        <i class="bi bi-buildings"></i>
        <h6 style="font-size: 19px;font-weight: 600;margin-top: 10px;">Commercial Complexes</h6>
      </div>
    </div>
    <!-- Card 5 (orange default) -->
    <div class="col-md-4 col-sm-6 mb-4">
      <div class="industry-card" data-aos="flip-right">
        <i class="bi bi-people-fill"></i>
        <h6 style="font-size: 19px;font-weight: 600;margin-top: 10px;">Co-operative models for shared energy use.</h6>
      </div>
    </div>
    <!-- Card 6 -->
    <div class="col-md-4 col-sm-6 mb-4">
      <div class="industry-card" data-aos="flip-right">
        <i class="bi bi-bank"></i>
        <h6 style="font-size: 19px;font-weight: 600;margin-top: 10px;">Government & Public Infrastructure</h6>
      </div>
    </div>
  </div>
</div>
</div>


<div class="container my-5" data-aos="fade-down">
  <h4 class="text-center fw-bold mb-4" style="color:#001F5B;font-weight: 600;">Our Core Solar Services</h4>

  <div id="solarCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner mt-5">

      <!-- Slide 1 -->
      <div class="carousel-item active">
        <div class="row g-4 justify-content-center">
          <!-- Card 1 -->
          <div class="col-md-4 d-flex">
            <div class="custom-card w-100" style="background-image: url('images/windmilltw.jpeg');">
              <div class="icons-circles" style="font-size: 25px;font-weight: 700;">
                01
              </div>
              <h4 class="text-white fw-bold text-center mt-3"> Wind Resource Assessment</h4>
              <p style="font-size: 19px;text-align: center;margin-top: 3.5rem;"> Accurate evaluation of wind patterns, velocity, and density using advanced tools and software to determine site viability and turbine performance expectations.</p>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="col-md-4 d-flex">
            <div class="custom-card w-100" style="background-image: url('images/windmillthre.jpeg');">
              <div class="icons-circles" style="font-size: 25px;font-weight: 700;">
                02
              </div>
              <h4 class="text-white fw-bold text-center mt-3">Wind Measurement Campaigns</h4>
              <p style="font-size: 19px;text-align: center;margin-top: 2rem;"> Deployment of met masts, LIDAR, or SODAR systems to conduct long-term wind data collection for energy yield prediction and bankable reports.</p>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="col-md-4 d-flex">
            <div class="custom-card w-100" style="background-image: url('images/windmillfou.jpeg');">
              <div class="icons-circles" style="font-size: 25px;font-weight: 700;">
                03
              </div>
              <h4 class="text-white fw-bold text-center"> Wind Farm Due Diligence</h4>
              <p style="font-size: 19px;text-align: center;margin-top: 4.5rem;"> Independent technical evaluation for project financing, acquisition, or development. Includes turbine selection analysis, yield assessment, grid integration, and contractual review.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="carousel-item">
        <div class="row g-4 justify-content-center">
          <!-- Card 4 -->
          <div class="col-md-4 d-flex">
            <div class="custom-card w-100" style="background-image: url('images/solarone.jpeg');">
              <div class="icons-circles" style="font-size: 25px;font-weight: 700;">
                04
              </div>
              <h4 class="text-white fw-bold text-center"> Wind Turbine Selection & Sizing</h4>
              <p style="font-size: 19px;text-align: center;margin-top: 2rem;"> Optimal turbine model selection based on site conditions, wind class, noise constraints, and grid requirements — ensuring maximum ROI and compliance.</p>
            </div>
          </div>

          <!-- Card 5 -->
          <div class="col-md-4 d-flex">
            <div class="custom-card w-100" style="background-image: url('images/solartwo.jpeg');">
              <div class="icons-circles" style="font-size: 25px;font-weight: 700;">
                05
              </div>
              <h4 class="text-white fw-bold text-center"> Turbine Testing & Power Curve Validation</h4>
              <p style="font-size: 19px;text-align: center;margin-top: 2rem;"> Performance testing of wind turbines including acoustic noise, mechanical loads, fault ride-through, and IEC power curve validation.</p>
            </div>
          </div>

          <!-- Card 6 -->
          <div class="col-md-4 d-flex">
            <div class="custom-card w-100" style="background-image: url('images/solarthree.jpeg');">
              <div class="icons-circles" style="font-size: 25px;font-weight: 700;">
                06
              </div>
              <h4 class="text-white fw-bold text-center">Wind Farm Layout & Micro-Siting</h4>
              <p style="font-size: 19px;text-align: center;margin-top: 2rem;"> Optimized turbine placement to reduce wake losses and increase overall energy production, while complying with land use and setback norms.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="carousel-item">
        <div class="row g-4 justify-content-center">
          <!-- Card 7 -->
          <div class="col-md-4 d-flex">
            <div class="custom-card w-100" style="background-image: url('images/smelev.jpg');">
              <div class="icons-circles" style="font-size: 25px;font-weight: 700;">
                07
              </div>
              <h4 class="text-white fw-bold text-center mt-3"> Grid Connection & Electrical Design</h4>
              <p style="font-size: 19px;text-align: center;margin-top: 2rem;"> Planning and installation of grid tie-in infrastructure, substations, switchgear, transformers, and SCADA integration for real-time monitoring.</p>
            </div>
          </div>

          <!-- Card 8 -->
          <div class="col-md-4 d-flex">
            <div class="custom-card w-100" style="background-image: url('images/smthirt.jpg');">
              <div class="icons-circles" style="font-size: 25px;font-weight: 700;">
                08
              </div>
              <h4 class="text-white fw-bold text-center mt-3"> Wind Farm Layout & Micro-Siting</h4>
              <p style="font-size: 19px;text-align: center;margin-top: 2rem;">Optimized turbine placement to reduce wake losses and increase overall energy production, while complying with land use and setback norms.</p>
            </div>
          </div>

          <!-- Card 9 -->
          <div class="col-md-4 d-flex">
            <div class="custom-card w-100" style="background-image: url('images/smone.jpg');">
              <div class="icons-circles" style="font-size: 25px;font-weight: 700;">
                09
              </div>
              <h4 class="text-white fw-bold text-center mt-3">Foundation & Civil Infrastructure</h4>
              <p style="font-size: 19px;text-align: center;margin-top: 2rem;"> Engineering and construction of wind turbine foundations, internal roads, and cable trenching — tailored to site soil conditions.</p>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Indicators -->
   <div class="d-flex justify-content-center mt-4">
  <div class="carousel-indicators custom-style position-relative" style="bottom: -20px;">
    <button type="button" data-bs-target="#solarCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#solarCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#solarCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
</div>

  </div>
</div>

<div class="container" style="margin-top: 5rem;">
  <div class="row text-center">
    <h2 style="color: #071952;font-weight: 600;" > Why Choose Arkion Tech for Windmill</h2>
    <p style="font-size: 19px;margin-top: 2rem;"> Choosing Arkion Tech means choosing a trusted partner with deep experience in wind <br>energy and a commitment to sustainability.</p>
  </div>
</div>


<div class="container py-5 mt-5">
  <div class="row g-4 justify-content-center">

    <!-- Card 1 -->
    <div class="col-md-4"  data-aos="flip-right">
      <div class="smart-card h-100  p-4 border rounded">
        <div class="smart-icon mb-3 text-orange">
          <i class="fas fa-dollar-sign fa-2x"></i>

        </div>
        <h4 class="fw-bold">Maximized ROI</h4>
        <p style="margin-top: 1.5rem;font-size: 18px;">Our systems are designed to lower lifetime costs and boost energy yield.</p>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-4" data-aos="flip-right">
      <div class="smart-card h-100  p-4 border rounded">
        <div class="smart-icon mb-3 text-orange">
          <i class="fas fa-laptop fa-2x"></i>
        </div>
        <h4 class="fw-bold">End-to-End Efficiency</h4>
        <p style="margin-top: 1.5rem;font-size: 18px;">We streamline planning to performance optimization, saving you time and money.</p>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="col-md-4" data-aos="flip-right">
      <div class="smart-card h-100  p-4 border rounded">
        <div class="smart-icon mb-3 text-orange">
          <i class="fas fa-cogs fa-2x"></i>
        </div>
        <h4 class="fw-bold">Unbiased Tech Guidance</h4>
        <p style="margin-top: 1.5rem;font-size: 18px;">We recommend the right solutions, not the most expensive ones.</p>
      </div>
    </div>

    <!-- Card 4 -->
    <div class="col-md-4" data-aos="flip-right">
      <div class="smart-card h-100  p-4 border rounded">
        <div class="smart-icon mb-3 text-orange">
          <i class="fas fa-arrow-up-right-from-square fa-2x"></i>
        </div>
        <h4 class="fw-bold">Scalable Smart Designs</h4>
        <p style="margin-top: 1.5rem;font-size: 18px;">Our systems are designed to lower lifetime costs and boost energy yield.</p>
      </div>
    </div>

    <!-- Card 5 -->
    <div class="col-md-4" data-aos="flip-right">
      <div class="smart-card h-100  p-4 border rounded">
        <div class="smart-icon mb-3 text-orange">
          <i class="fas fa-chart-line fa-2x"></i>
        </div>
        <h4 class="fw-bold">Less Downtime, More Uptime</h4>
        <p style="margin-top: 1.5rem;font-size: 18px;">Advanced analytics help prevent issues before costly disruptions.</p>
      </div>
    </div>

    <!-- Card 6 -->
    <div class="col-md-4" data-aos="flip-right">
      <div class="smart-card h-100  p-4 border rounded">
        <div class="smart-icon mb-3 text-orange">
          <i class="fas fa-arrow-down fa-2x"></i>
        </div>
        <h4 class="fw-bold">Lower Operational Costs</h4>
        <p style="margin-top: 1.5rem;font-size: 18px;">Optimized design and resource use reduce maintenance, energy costs.</p>
      </div>
    </div>
  </div>

  <!-- Button -->
  <div class="text-center mt-4">
    <a style="font-size: 19px;" href="contact.php" class="btn btn-orange px-4 py-2">Build Smarter with Us</a>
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
<script>
  const carousel = document.querySelector('#solarCarousel');
  const carouselInstance = new bootstrap.Carousel(carousel, {
    interval: 4000,
    ride: 'carousel'
  });
</script>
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