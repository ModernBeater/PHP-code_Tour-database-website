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

  .transparent-bg {
        background-color: rgba(128, 128, 128, 0.5) !important;

    
    }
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
                        <a href="tel:+918300557433">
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
            <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0 transparent-bg">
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

        
        </div>
        

        <!-- Tour Booking Start -->
        <div class="container-fluid booking py-5">
            <div class="container py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <h5 class="section-booking-title pe-3">Booking</h5>
                        <h1 class="text-white mb-4">Online Booking</h1>
                        <p class="text-white mb-4">Experience the ease and convenience of booking your dream vacation online with Classmates Holidays. Our user-friendly platform is designed to make planning your next getaway smooth and hassle-free.
                        </p>
                        <p class="text-white mb-4">From finding the perfect destination to securing the best deals on flights, hotels, and tours, our online booking system has everything you need to kick-start your adventure. Enjoy real-time updates, secure payment options, and personalized recommendations tailored just for you. 
                        </p>

                        <p class="text-white mb-4"> Book your next journey today and discover why thousands of travelers trust Classmates Holidays to turn their travel dreams into reality.
                    </p>
                    
                    </div>
                    <div class="col-lg-6">
                        <h1 class="text-white mb-3">Book A Tour Deals</h1>
                        <p class="text-white mb-4">Get <span class="text-warning">20% Off</span> On Your First Adventure Trip With Classmates Holidays. Get More Deal Offers Here.</p>
                       

                        <form action="booking.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-white border-0" id="name" name="name" required>
                                        <label for="name">Your Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control bg-white border-0" id="email" name="email" required>
                                        <label for="email">Your Email</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control bg-white border-0" id="phone" name="phone" pattern="[0-9]{10}" required>
                                        <label for="phone">Phone Number</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select bg-white border-0" id="destination" name="destination">
                                            <option value="All India">All India</option>
                                            <option value="South India">South India</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        <label for="destination">Destination</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select bg-white border-0" id="persons" name="persons">
                                            <option value="1 to 10">1 to 10</option>
                                            <option value="11 to 50">11 to 50</option>
                                            <option value="51 to Above">51 to Above</option>
                                        </select>
                                        <label for="persons">Persons</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select bg-white border-0" id="category" name="category">
                                            <option value="School/College">School/College</option>
                                            <option value="Family">Family</option>
                                            <option value="Office">Office</option>
                                            <option value="Friends">Friends</option>
                                            <option value="Couple">Couple</option>
                                            <option value="Pilgrimage">Pilgrimage</option>
                                            <option value="Special">Special</option>
                                        </select>
                                        <label for="category">Categories</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control bg-white border-0" id="message" name="message" style="height: 100px"></textarea>
                                        <label for="message">Special Request</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary text-white w-100 py-3" type="submit">Book Now</button>
                                </div>
                            </div>
                        </form>
                        




                    </div>
                </div>
            </div>
        
        <!-- Tour Booking End -->





 
<!-- Subscribe Button -->
<div class="text-center mt-5">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subscribeModal">
        Subscribe to Newsletter
    </button>
</div></div>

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