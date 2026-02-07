<?php
include_once("db.php");


// Enable error reporting (for debugging, remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fetch all tour packages
$sql = "SELECT * FROM tour_packages";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Classmates Holidays - Explore, Travel & Enjoy</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="holiday packages, travel agency, vacation deals, group tours, classmates trips, adventure travel, budget travel, best travel destinations" name="keywords">
        <meta content="Classmates Holidays offers unforgettable travel experiences with customized holiday packages, group tours, adventure trips, and budget-friendly vacation deals. Explore top destinations and plan your next trip with us!" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
        
        <link rel="icon" type="image/png" href="img/favicon.png">

        <!-- Libraries Stylesheet -->
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
        <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
       
  <!-- Owl Carousel JS -->
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

   
       
       <style>
            .whatsapp-float {
                position: fixed;
                bottom: 80px;
                right: 26px;
                width: 50px;
                height: 50px;
                z-index: 1000;
            }




            @media (max-width: 991.98px) {
  .mobile-menu-modal {
    display: none;
    position: fixed;
    top: 0;
    right: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(6px);
    z-index: 1050;
    transition: opacity 0.3s ease;
  }

  .mobile-menu-modal.show {
    display: block;
    opacity: 1;
  }

  .mobile-menu-content {
    position: absolute;
    top: 0;
    right: -320px;
    width: 300px;
    height: 100%;
    background: #fff;
    color: #000;
    padding: 40px 20px;
    display: flex;
    flex-direction: column;
    box-shadow: -2px 0 10px rgba(0, 0, 0, 0.3);
    transition: right 0.4s ease;
  }

  .mobile-menu-modal.show .mobile-menu-content {
    right: 0;
  }

  .mobile-menu-content .nav-link {
    font-size: 18px;
    color: #000;
    margin: 12px 0;
    text-decoration: none;
  }

  .mobile-menu-content .close-btn {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 32px;
    background: none;
    border: none;
    cursor: pointer;
  }

  /* Hide default collapse menu */
  .navbar-collapse {
    display: none !important;
  }
}
/* Always hide by default */
.mobile-menu-modal {
  display: none;
}

/* Show only on screens smaller than 992px (Bootstrap's md breakpoint) */
@media (max-width: 991.98px) {
  .mobile-menu-modal.show {
    display: block;
  }
}

        </style>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let lastScrollTop = 0;
        const navbar = document.querySelector(".navbar");
    
        window.addEventListener("scroll", function () {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
            if (scrollTop < lastScrollTop) {
                // Scrolling Up -> Make Navbar More Visible
                navbar.classList.add("sticky");
            } else {
                // Scrolling Down -> Keep Navbar As Is
                navbar.classList.remove("sticky");
            }
    
            lastScrollTop = scrollTop;
        });
    });
    </script>
    
    

    </head>

    <body>

        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Topbar Start -->
        <div class="container-fluid bg-primary px-5 d-none d-lg-block">
            <div class="row gx-0">
                <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">

                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.facebook.com/classmateholiday/"><i class="fab fa-facebook-f fw-normal"></i></a>
                        
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.instagram.com/classmate_holidays"><i class="fab fa-instagram fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href="https://www.youtube.com/@classmateholidays3295"><i class="fab fa-youtube fw-normal"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <a href="tel:+919578039874">
                            <small class="me-3 text-light">
                                <i class="fa fa-phone me-2"></i> +91 83 00 55 74 33
                            </small>
                        </a>
                    </a>
                    <a href="mailto:classmateholidays@gmail.com">
                        <small class="me-3 text-light">
                            <i class="fa fa-envelope me-2"></i> classmateholidays@gmail.com
                        </small>
                    </a>
                    
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar & Hero Start -->
        <div class="container-fluid position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
                <a href="https://www.classmateholidays.com/" class="navbar-brand p-0">
                    
                    <h3 class="m-0"><i class=""></i><img src="img/logo.png" alt="Classmate Holidays logo">
                    </h3>
                    <!-- <img src="img/logo.png" alt="Classmate Holidays logo"> -->
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>

 <!-- Mobile Modal Menu (Only for Mobile) -->
 <div class="mobile-menu-modal" id="mobileMenu">
  <div class="mobile-menu-content">
    <button class="close-btn" id="closeMenu">&times;</button>
    <a href="Collegetour.php" class="nav-link">Student Group Tours</a>
    <a href="Coupletour.php" class="nav-link">Honeymoon Special</a>
    <a href="Familytour.php" class="nav-link">Family Tours</a>
    <a href="Specialtour.php" class="nav-link">Special Group Tours</a>
    <a href="Pilgrimagetour.php" class="nav-link">Pilgrimage Travel</a>
    <a href="Corporatetour.php" class="nav-link">Corporate Tours</a>
    <a href="Bookingorder.php" class="btn btn-primary mt-3">Order Now</a>
  </div>
</div>


                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="Collegetour.php" class="nav-item nav-link active">Student Group Tours</a>

                        <a href="Coupletour.php" class="nav-item nav-link">Honeymoon Special</a>
                        <a href="Familytour.php" class="nav-item nav-link">Family Tours</a>
                        <a href="Specialtour.php" class="nav-item nav-link">Special Group Tours</a>


                        <a href="Pilgrimagetour.php" class="nav-item nav-link">Pilgrimage Travel</a>

                        <a href="Corporatetour.php" class="nav-item nav-link">Corporate Tours</a>
                    </div>
                    <a href="Bookingorder.php" class="btn btn-primary rounded-pill py-2 px-4 ms-lg-4">Order Now</a>
                </div>
            </nav>

        
        


<!-- Services Start -->
<div class="container-fluid bg-light service py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">All inclusive tours, Chalo Bag Bharo Nikal Pado!</h5>
            <h1 class="mb-0">Our Facilities</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
                            <div class="service-content">
                                <h5 class="mb-4">Accommodation</h5>
                                <p class="mb-0">Enjoy a comfortable and relaxing stay with our curated lodging options for every destination.</p>
                            </div>
                            <div class="service-icon p-4">
                                <!-- Bed Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#0d6efd" viewBox="0 0 24 24"><path d="M2 7v11h2v-2h16v2h2V7H2zm2 2h6v4H4V9zm8 0h8v4h-8V9z"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
                            <div class="service-content">
                                <h5 class="mb-4">Hotel Reservation</h5>
                                <p class="mb-0">Seamless hotel booking with the best deals to enhance your travel experience.</p>
                            </div>
                            <div class="service-icon p-4">
                                <!-- Hotel Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#0d6efd" viewBox="0 0 24 24"><path d="M3 4h18v16H3V4zm2 2v12h14V6H5zm2 2h2v2H7V8zm0 4h2v2H7v-2zm4-4h2v2h-2V8zm0 4h2v2h-2v-2zm4-4h2v2h-2V8zm0 4h2v2h-2v-2z"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
                            <div class="service-content">
                                <h5 class="mb-4">All meals</h5>
                                <p class="mb-0">Delicious and hygienic meals throughout the journey to keep you energized.</p>
                            </div>
                            <div class="service-icon p-4">
                                <!-- Meal Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#0d6efd" viewBox="0 0 24 24"><path d="M11 2h2v20h-2V2zm6 0h2v9a3 3 0 0 1-3 3h-1v-2h1a1 1 0 0 0 1-1V2zM5 2h2v20H5V2z"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
                            <div class="service-content">
                                <h5 class="mb-4">Event Management</h5>
                                <p class="mb-0">Expertly organized events for an unforgettable travel journey.</p>
                            </div>
                            <div class="service-icon p-4">
                                <!-- Event Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#0d6efd" viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm0 17H5V8h14v12z"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 ps-0">
                            <div class="service-icon p-4">
                                <!-- Manager Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#0d6efd" viewBox="0 0 24 24"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/></svg>
                            </div>
                            <div class="service-content">
                                <h5 class="mb-4">Tour managers</h5>
                                <p class="mb-0">Professional tour managers ensure smooth and hassle-free journeys.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 ps-0">
                            <div class="service-icon p-4">
                                <!-- Transport Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#0d6efd" viewBox="0 0 24 24"><path d="M3 13h18V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v7zm18 2H3v2h1a2 2 0 1 0 4 0h8a2 2 0 1 0 4 0h1v-2z"/></svg>
                            </div>
                            <div class="service-content">
                                <h5 class="mb-4">On-tour transport</h5>
                                <p class="mb-0">Travel in comfort with our reliable and well-maintained transport vehicles.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 ps-0">
                            <div class="service-icon p-4">
                                <!-- Airplane Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#0d6efd" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9L2 14v2l8-2.5V19l-2 1.5V22l3-1 3 1v-1.5L13 19v-7.5l8 2.5z"/></svg>
                            </div>
                            <div class="service-content">
                                <h5 class="mb-4">To and fro airfare</h5>
                                <p class="mb-0">Inclusive airfare ensures you’re covered from departure to return.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 ps-0">
                            <div class="service-icon p-4">
                                <!-- Checklist Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#0d6efd" viewBox="0 0 24 24"><path d="M9 11h6v2H9v-2zm0 4h6v2H9v-2zm11-9v14H4V6h2V4h2v2h8V4h2v2h2zm-2 0H6v12h12V6z"/></svg>
                            </div>
                            <div class="service-content">
                                <h5 class="mb-4">Best value itinerary</h5>
                                <p class="mb-0">Crafted itineraries offering the best value for an enriching travel experience.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Services End -->


<!-- Achievements Section -->
<div class="container-fluid bg-dark text-light py-5">
    <div class="container text-center">
        <p class="mb-2">We're curating experiences that</p>
        <h2 class="fw-bold text-warning">Create and make you Celebrate Life!</h2>
        <div class="row mt-4">
            <div class="col-md-2 col-6 mb-3">
                <i class="fa fa-smile fa-3x text-warning"></i>
                <h3 class="mt-2">749</h3>
                <p>Happy guests</p>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <i class="fa fa-trophy fa-3x text-warning"></i>
                <h3 class="mt-2">804</h3>
                <p>Tours completed</p>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <i class="fa fa-user-tie fa-3x text-warning"></i>
                <h3 class="mt-2">25+</h3>
                <p>Tour Experts</p>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <i class="fa fa-map-marker-alt fa-3x text-warning"></i>
                <h3 class="mt-2">500+</h3>
                <p>Tour destinations</p>
            </div>

            <div class="col-md-2 col-6 mb-3">
                <i class="fa fa-rocket fa-3x text-warning"></i>
                <h3 class="mt-2">Our Lakshya</h3>
                <p>Travel Company</p>
            </div>


            
        </div>
    </div>
</div>

<!-- Achievements Section  End-->


      

<!-- Youtube Video Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Youtube Video</h5>
            <h1 class="mb-0">Watch Our Client's Experience</h1>
        </div>
        <div class="youtube_row">
            <div class="col-md-4 d-flex justify-content-center">
                <iframe width="100%" height="250" src="https://www.youtube.com/embed/iG0tGbhf3sw?si=Mms4P8hgyawKoilA" frameborder="0" allowfullscreen></iframe>
            </div>
            <div class="col-md-4 d-flex justify-content-center">
                <iframe width="100%" height="250" src="https://www.youtube.com/embed/AdJ_XlGpY84?si=RO-dvTwW3O5RpVGq" frameborder="0" allowfullscreen></iframe>
            </div>
            <div class="col-md-4 d-flex justify-content-center">
                <iframe width="100%" height="250" src="https://www.youtube.com/embed/4DV_rhLEMz4?si=Ea1XNZjv14cqzWDP" frameborder="0" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>
<!-- Youtube Video End -->





  <!-- marquee client logo -->

        <div class="marquee-container">
            <div class="marquee-content">
                <img src="img/cli1.png" alt="Client 1">
                <img src="img/cli2.png" alt="Client 2">
                <img src="img/cli3.png" alt="Client 3">
                <img src="img/cli4.png" alt="Client 4">
                <!-- Duplicate for smooth infinite scrolling -->
                <img src="img/cli1.png" alt="Client 1">
                <img src="img/cli2.png" alt="Client 2">
                <img src="img/cli3.png" alt="Client 3">
                <img src="img/cli4.png" alt="Client 4">
                <img src="img/cli1.png" alt="Client 1">
                <img src="img/cli2.png" alt="Client 2">
                <img src="img/cli3.png" alt="Client 3">
                <img src="img/cli4.png" alt="Client 4">
            </div>
        </div>

  <!-- marquee client logo end-->


 <!-- subscribe start-->

 
<!-- Subscribe Button -->
<div class="text-center mt-5">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subscribeModal">
        Subscribe to Newsletter
    </button>
</div>

<!-- Modal HTML -->
<div class="modal fade" id="subscribeModal" tabindex="-1" aria-labelledby="subscribeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="subscribeModalLabel">Join Our Newsletter</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <p>Get exclusive deals and travel tips straight to your inbox.</p>
        <input id="popup-email" type="email" class="form-control mb-3" placeholder="Enter your email" required>
        <button id="popup-subscribe-btn" class="btn btn-success w-100">Subscribe</button>
        <p id="popup-message" class="mt-3"></p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById("popup-subscribe-btn").addEventListener("click", function () {
    const email = document.getElementById("popup-email").value.trim();
    const message = document.getElementById("popup-message");

    if (!email) {
        message.textContent = "Please enter an email!";
        message.style.color = "red";
        return;
    }

    fetch("subscribe.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email: email })
    })
    .then(res => res.json())
    .then(data => {
        message.textContent = data.message;
        message.style.color = data.success ? "green" : "red";
        if (data.success) document.getElementById("popup-email").value = "";
    })
    .catch(() => {
        message.textContent = "Something went wrong!";
        message.style.color = "red";
    });
});
</script>

        <!-- Footer Start -->
        <div class="container-fluid footer py-5">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="mb-4 text-white">Get In Touch</h4>
                            <a href=""><i class="fas fa-home me-2"></i> Arumanai, KK Dist<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tamil Nadu, India</a>
                            <a href=""><i class="fas fa-envelope me-2"></i>avajin0@gmail.com</a>
                            <a href=""><i class="fas fa-phone me-2"></i> +91 83 00 55 74 33</a>
                            <a href=""><i class=""></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; +91 95 78 03 98 74</a>
                            
                            <div class="d-flex align-items-center">
                                <i class="fas fa-share fa-2x text-white me-2"></i>
                                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.facebook.com/classmateholiday/"><i class="fab fa-facebook-f fw-normal"></i></a>
                        
                                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.instagram.com/classmate_holidays"><i class="fab fa-instagram fw-normal"></i></a>
                                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href="https://www.youtube.com/@classmateholidays3295"><i class="fab fa-youtube fw-normal"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="mb-4 text-white">Tour Packages</h4>
                            <a href="Collegetour.php"><i class="fas fa-angle-right me-2"></i> School / College</a>
                            <a href="Corporatetour.php"><i class="fas fa-angle-right me-2"></i> Corporate / Office</a>
                            <a href="Familytour.php"><i class="fas fa-angle-right me-2"></i> Family / Friends</a>
                            <a href="Coupletour.php"><i class="fas fa-angle-right me-2"></i> Honeymoon / Couple</a>
                            <a href="Pilgrimagetour.php"><i class="fas fa-angle-right me-2"></i> Pilgrimage Travel</a>
                            <a href="Specialtour.php"><i class="fas fa-angle-right me-2"></i> Special Group Tours</a>
                            
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="mb-4 text-white">Support</h4>
                            
                            <?php
$sql = "SELECT id, title, image FROM blogs ORDER BY created_at DESC LIMIT 1";
$result = $conn->query($sql);
while($blog = $result->fetch_assoc()):
?>
    <div class="blog-box">
                            <a href="view_blog.php?id=<?= $blog['id'] ?>"><i class="fas fa-angle-right me-2"></i> Blogs</a>
                           
                            </div>
<?php endwhile; ?>
                            <a href="Contact.php"><i class="fas fa-angle-right me-2"></i> Contact</a>
                            <a href="Facilities.php"><i class="fas fa-angle-right me-2"></i> Our Facilities</a>
                            <a href="Privacy_Policy.php"><i class="fas fa-angle-right me-2"></i> Privacy Policy</a>
                            <a href="terms_condition.php"><i class="fas fa-angle-right me-2"></i> Terms and Conditions</a>
                            <a href="admin.php"><i class="fas fa-angle-right me-2"></i> Employer Login</a>

                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item">
                            <div class="row gy-3 gx-2 mb-4">
                               
                                 
                                
                            
                                  
                                    <div class="col-xl-6">
                                        <h5 class="text-white">Just Memories</h5>
                                        <p class="text-light">Capture Moments, Cherish Forever.</p>
                                    </div>
  
                                
                           
                           
                         
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->
        
        <!-- Copyright Start -->
        <div class="container-fluid copyright text-body py-4">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6 text-center text-md-end mb-md-0">
                        <i class="fas fa-copyright me-2"></i><a class="text-white" href="#">Classmate Holidays</a>, All right reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-start">

                        
                        Designed By <a class="text-white" href="https://dstart.in/">Dot Start</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->
        
        
<!-- Floating WhatsApp Icon -->
<a href="https://api.whatsapp.com/send?phone=919578039874&text=Hello,%20I%20am%20interested%20in%20Classmate%20Holidays." target="_blank">
    <img class="whatsapp-float" src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp Chat">
</a>


        <!-- Back to Top -->
        <a href="#" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top"><i class="fa fa-arrow-up"></i></a>   

        
        <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="lib/waypoints/waypoints.min.js"></script>
        <script src="lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="lib/lightbox/js/lightbox.min.js"></script>
        

        <!-- Template Javascript -->
        <script src="js/main.js"></script>




        

<script>
  const toggler = document.querySelector('.navbar-toggler');
  const modal = document.getElementById('mobileMenu');
  const closeBtn = document.getElementById('closeMenu');
  const modalLinks = document.querySelectorAll('.mobile-menu-content .nav-link');

  toggler.addEventListener('click', () => {
    modal.classList.add('show');
  });

  closeBtn.addEventListener('click', () => {
    modal.classList.remove('show');
  });

  modalLinks.forEach(link => {
    link.addEventListener('click', () => {
      modal.classList.remove('show');
    });
  });

  // Optional: close on outside click
  window.addEventListener('click', e => {
    if (e.target === modal) {
      modal.classList.remove('show');
    }
  });
</script>



    </body>

</html>

<?php
$conn->close();
?>