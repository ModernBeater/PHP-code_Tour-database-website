<?php
include_once("db.php");


// Enable error reporting (for debugging, remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);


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
  

  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>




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
          
            



<?php
include_once("db.php");

// Fetch tour package data based on ID from URL
$tour_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$tour_data = null;

if ($tour_id > 0) {
    $sql = "SELECT * FROM `International_packagesfront` WHERE id = $tour_id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $tour_data = $result->fetch_assoc();
        // Decode JSON fields
        $tour_data['images'] = json_decode($tour_data['images'], true) ?: [];
        $tour_data['overview'] = json_decode($tour_data['overview'], true) ?: [];
        $tour_data['itinerary'] = json_decode($tour_data['itinerary'], true) ?: [];
    } else {
        echo "<p>Tour package not found.</p>";
        exit;
    }
} else {
    echo "<p>No tour ID provided.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Tour Package Details - <?php echo htmlspecialchars($tour_data['title']); ?></title>
    <!-- Bootstrap CDN -->
   
    <style>
        body {
            font-family: "Roboto Flex", sans-serif;
            padding-top: px;
            overflow-x: hidden;
            
        }

        
        .carousel-item img {
            height: 400px;
            object-fit: cover;
        }
        .package-highlights {
    padding: 20px 0;
    display: flex;
    flex-wrap: wrap;
    gap: 15px 25px;
    margin: 20px 0;
}

.highlight-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 12px;
    border-radius: 12px;
}

.checkmark {
    width: 22px;
    height: 22px;
    border: 2px solid #28a745;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #28a745;
    font-size: 13px;
    flex-shrink: 0;
    background: transparent;
}

.highlight-text {
    font-size: 15px;
    color: #333;
}

/* Mobile center align */
@media (max-width: 768px) {
    .package-highlights {
        justify-content: center !important;
        text-align: center;
    }
}


        .nav-tabs {
            background-color: rgb(228, 207, 18);
            justify-content: center;
            margin-bottom: 20px;
            z-index: 999;
        }

        .sticky-tabs {
    position: sticky;
    top: 60px;
}


        .nav-tabs .nav-link {
            color: #fff;
            border: none;
            border-radius: 0;
            padding: 10px 20px;
            text-transform: uppercase;
        }
        .nav-tabs .nav-link.active {
            background-color: #fff;
            color: #000;
        }
        .section {
            padding: 40px 0;
        }
        .section h2 {
            border-bottom: 2px solidrgb(224, 228, 12);
            padding-bottom: 5px;
            margin-bottom: 20px;
        }
        .accordion-button {
            background-color: #e9ecef;
            color: #000;
        }
        .accordion-button:not(.collapsed) {
            background-color: #e9ecef;
            color: #000;
        }
        .table thead {
            background-color:rgb(228, 207, 18);
            color: #fff;
        }
        .inclusion-exclusion {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .inclusion-exclusion ul {
            list-style: none;
            padding: 0;
        }
        .inclusion-exclusion ul li {
            margin-bottom: 10px;
        }
  
      
       
    
    
       
   
   
   
   
.package-title-high {
    position: relative;
    text-align: center;
}

.package-title-high::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background-color: #108040;
    border-radius: 2px;
}

@media (min-width: 768px) {
    .package-title-high {
        text-align: left;
    }

    .package-title-high::after {
        left: 0;
        transform: none;
    }
}
  
   
   
   
   
   
   
   
   
   
   
   
   </style>
<!------tophead name ------>



<!---share-icons -->
<style>


@media (max-width: 767px) {
  #nav-tabs {
    display: none;
  }
}



@media (max-width: 768px) {
        .inclusion-exclusion {
            display: flex;
            flex-direction: column;
        }

        .inclusions, .exclusions {
            margin: 10px 0; /* Adding space between sections */
        }
    }

    @media (max-width: 767.98px) {
    .sticky-tabs {
        position: static !important;
    }
}




.packages-content-custom {
  background-color: #f4f9f8;
  padding: 20px 25px;
  border-radius: 8px;
}

.package-title {
  font-size: 26px;
  color: #108040;
  font-weight: 700;
}

.package-sub-info {
  font-size: 14px;
  color: #333;
  margin-top: 4px;
}

.departure-label {
  font-weight: 600;
}

.package-price {
  font-size: 24px;
  color: #d82323;
}

.package-price-label {
  font-size: 13px;
  color: #666;
}

.book-button-custom,
.enquire-button-custom {
  padding: 6px 14px;
  font-size: 14px;
  border: none;
  border-radius: 3px;
  cursor: pointer;
}

.book-button-custom {
  background-color: #ccc;
  color: #000;
}

.enquire-button-custom {
  background-color: #108040;
  color: white;
}

.nights-info {
  font-size: 14px;
  color: #d82323;
}






</style>




<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>







<!----header name view--->
<?php
// Assuming you are getting the package ID from URL
if (isset($_GET['id'])) {
    $package_id = $_GET['id'];

    // Database connection
    include_once("db.php"); 

    // Fetch tour package details
    $query = "SELECT title, price, departure_dates FROM International_packagesfront WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $package_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
?>
        
        <div class="container">
  <div class="packages-content-custom ">
  <div class="row align-items-center mt-desktop">
  <style>
  @media (min-width: 992px) {
  .mt-desktop {
    margin-top: 120px;
  }

  .transparent-bg {
        background-color: rgba(128, 128, 128, 0.5) !important;

    
    }
}
</style>

<div class="container">
  <div class="packages-content-custom">
    <div class="row align-items-center">
      <div class="col-md-8 col-sm-12">
        <h5 class="text-uppercase fw-bold mb-1">Explore</h5>
        <h2 class="package-title"><?php echo htmlspecialchars($row['title']); ?></h2>
        <div class="package-sub-info">
          <span class="departure-label">Departures:</span>
          <?php echo htmlspecialchars($row['departure_dates']) ?: 'No Departure date available'; ?>
        </div>
      </div>
      <div class="col-md-4 col-sm-12 text-md-end mt-3 mt-md-0">
        <div class="package-price text-danger fw-bold fs-4">
          INR <?php echo number_format($row['price'], 2); ?>
        </div>
        <div class="package-price-label text-muted mb-2">Per Person</div>
        <div class="action-buttons d-flex justify-content-md-end gap-2">
        <button class="book-button-custom" onclick="window.location.href='https://www.classmateholidays.com/Bookingorder.php';">Book Online</button>
<button class="enquire-button-custom" onclick="window.location.href='https://www.classmateholidays.com/Contact.php';">Enquire</button>

        </div>


       
        <?php if (!empty($tour_data['duration'])): ?>
    <div class="nights-info mt-2" style="color: #e74c3c !important; font-weight: 600;">
        <?php echo $tour_data['duration']; ?> 
    </div>
<?php endif; ?>



      



      </div>
    </div>
  </div>
</div>


<?php



    } else {
        echo "<p>Package not found.</p>";
    }
} else {
    echo "<p>Invalid package ID.</p>";
}
?>
<!----header name view end --->











<style>
  .marquee-container {
    overflow: hidden;
    position: relative;
    width: 100%;
    height: 300px;
  }

  .marquee-track {
    display: flex;
    gap: 20px;
    transition: transform 0.5s ease;
  }

  .marquee-item {
    flex-shrink: 0;
    width: 100vw;
    height: 300px;
  }

  .marquee-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .dot-indicators {
    position: absolute;
    bottom: 10px;
    width: 100%;
    display: flex;
    justify-content: center;
    gap: 6px;
  }

  .dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: white;
    opacity: 0.4;
    transition: opacity 0.3s;
  }

  .dot.active {
    background-color: black;
    opacity: 1;
  }

  /* Desktop - Continuous Scroll */
  @media (min-width: 769px) {
    .marquee-track {
      animation: scrollDesktop 20s linear infinite;
    }

    .marquee-item {
      width: 400px;
    }
  }

  @keyframes scrollDesktop {
    0% {
      transform: translateX(0);
    }
    100% {
      transform: translateX(-100%);
    }
  }


/* General Styles */
body {
    font-family: "roboto flex", sans-serif;
}

/* Package Title */
.package-title-high {
    color: #333; /* Text color */
   

    font-size: 1.5rem; /* Font size */
  
    padding-bottom: 10px; /* Space below title */
}



/* Form Check */
.form-check {
    display: flex;
    align-items: center; /* Align items vertically */
}

/* Share Buttons */
.share-buttons {
    position: relative;
}

/* Button Styles */
.btn {
    padding: 0.5rem 1rem; /* Padding for buttons */
    border-radius: 5px; /* Rounded corners */
    text-align: center; /* Center text */
}

/* Specific Button Styles */
.btn-outline-danger {
    border: 1px solid red;  /* Red border for Share Tour button */
    color: red; /* Text color */
}

/* Button Hover Effects */
.btn-outline-danger:hover {
    background-color: red; /* Change background on hover */
    color: white; /* White text on hover */
}

.btn-success {
    background-color: green; /* Background for Download PDF button */
    border: none; /* No border */
    color: white; /* White text */
}

/* Sharing Icons */
.share-icons {
    display: flex; /* Flex for icon spacing */
    gap: 10px; /* Space between icons */
}

/* Icon Styles */
.icon {
    text-decoration: none; /* No underline */
}

.icon i {
    font-size: 1.2rem; /* Icon size */
}

.icon:hover {
    color: green; /* Color on hover */
}












</style>

<div class="marquee-container">
  <div class="marquee-track" id="marqueeTrack">
    <?php
    $images = !empty($tour_data['images']) ? $tour_data['images'] : [
      'https://via.placeholder.com/400x300?text=No+Image',
      'https://via.placeholder.com/400x300?text=No+Image',
      'https://via.placeholder.com/400x300?text=No+Image'
    ];
    foreach ($images as $img) {
      $imgSrc = strpos($img, 'http') === 0 ? $img : 'admin/img/' . htmlspecialchars($img);
      echo "<div class='marquee-item'><img src='$imgSrc' alt='Tour Image'></div>";
    }
    ?>
  </div>

  <div class="dot-indicators" id="dotIndicators">
    <?php for ($i = 0; $i < count($images); $i++) {
      echo "<div class='dot " . ($i === 0 ? "active" : "") . "'></div>";
    } ?>
  </div>
</div>

<script>
  const track = document.getElementById("marqueeTrack");
  const dots = document.querySelectorAll(".dot");
  const items = document.querySelectorAll(".marquee-item");

  let currentIndex = 0;
  let marqueeInterval;

  function updateDots(index) {
    dots.forEach(dot => dot.classList.remove("active"));
    if (dots[index]) dots[index].classList.add("active");
  }

  function startMobileMarquee() {
    clearInterval(marqueeInterval);
    marqueeInterval = setInterval(() => {
      currentIndex = (currentIndex + 1) % items.length;
      const scrollX = items[0].offsetWidth * currentIndex;
      track.style.transition = "transform 0.8s ease";
      track.style.transform = `translateX(-${scrollX}px)`;
      updateDots(currentIndex);
    }, 2500);
  }

  function handleResize() {
    const nowMobile = window.innerWidth <= 768;
    if (nowMobile) {
      startMobileMarquee();
    } else {
      clearInterval(marqueeInterval);
      track.style.transform = "translateX(0)";
      updateDots(0);
    }
  }

  window.addEventListener("load", handleResize);
  window.addEventListener("resize", handleResize);
</script>












<div class="container">
     <!-- Package Highlights -->
     <h5 class="package-title-high text-center text-md-start position-relative pb-2 mb-4 mt-5">
    Package Highlights
</h5>

<div class="package-highlights d-flex flex-wrap justify-content-center justify-content-md-start">
    <?php
    foreach ($tour_data['overview'] as $entry) {
        echo "<div class='highlight-item'>";
        echo "<span class='checkmark'><i class='fas fa-check'></i></span>";
        echo "<span class='highlight-text'>" . htmlspecialchars($entry['location']) . "</span>";
        echo "</div>";
    }
    ?>
</div>



<!-- Responsive Buttons Container -->
<div class="d-flex flex-wrap justify-content-center justify-content-md-end align-items-center gap-2 my-3">
<style>
.share-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.6);
}

.share-modal-content {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    width: 300px;
    text-align: center;
    animation: fadeIn 0.3s ease-in-out;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}



.close-btn {
    float: right;
    font-size: 22px;
    font-weight: bold;
    color: #333;
    cursor: pointer;
}

.close-btn:hover {
    color: red;
}
</style>


<!-- Share Button -->
<div class="share-buttons">
    <button onclick="toggleSharePopup()" class="btn btn-outline-danger btn-sm">Share Tour</button>
</div>

<!-- Share Popup Modal -->
<div id="shareModal" class="share-modal">
    <div class="share-modal-content">
        <span class="close-btn" onclick="toggleSharePopup()">&times;</span>
        <h5 class="mb-3">Share this Tour</h5>
        <div id="share"></div>
    </div>
</div>


<!-- html2pdf Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>



<!-- Download PDF Button -->
<!-- Download PDF Button -->
<div id="pdf-content">
    <button onclick="downloadPDF()" class="btn btn-success btn-sm">Download PDF</button>
</div>


<script>
    function downloadPDF() {
        const element = document.body; // entire page

        const opt = {
            margin:       0.2,
            filename:     'classmate-tour-details.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  {
                scale: 2,
                useCORS: true,        // Fix for images
                scrollY: 0            // Capture from top to bottom
            },
            jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().from(element).set(opt).save();
    }
</script>


</div>


<!-- download pdf Button end -->









        <!-- Navigation Tabs -->
        <nav class="nav nav-tabs sticky-tabs" id="nav-tabs">
            <a class="nav-link active" href="#overview" onclick="scrollToSection('overview')">Overview</a>
            <a class="nav-link" href="#itinerary" onclick="scrollToSection('itinerary')">Itinerary</a>
            <a class="nav-link" href="#hotelInfo" onclick="scrollToSection('hotelInfo')">Hotel Info</a>
            <a class="nav-link" href="#inclusionExclusion" onclick="scrollToSection('inclusionExclusion')">Inclusion/Exclusion</a>
            <a class="nav-link" href="#cancellation" onclick="scrollToSection('cancellation')">Cancellation</a>
            <a class="nav-link" href="#enquiry" onclick="scrollToSection('enquiry')">Enquiry</a>
            <a class="nav-link" href="#reviews" onclick="scrollToSection('reviews')">Reviews</a>
        </nav>

         <!-- Overview Section -->

<style>

.section_over h2 {
    font-weight: 600;
    position: relative;
    text-align: left;
}

.section_over h2::after {
    content: '';
    position: absolute;
    bottom: -3px;
    
    left: 0; /* align left */
    width: 60px;
    height: 3px;
    background-color: #108040;
    border-radius: 2px;
}

.section_over h5 {
    font-weight: 550;          /* Normal weight */
    position: relative;        /* Useful if you plan to add ::before/::after */
    text-align: left;          /* Aligns text to the left */
    margin-bottom: 10px;       /* Optional: adds spacing below */
    line-height: 1.6;          /* Optional: improves readability */
}



.section_over ul {
    line-height: 1.8; /* Adjust as needed: 1.6 to 2 is usually good for readability */
    padding-left: 1.2rem; /* Optional: adds indentation */
    margin: 0;
}

.section_over ul li {
    margin-bottom: 8px; /* Adds space between each list item */
}




    </style>

         
        <div id="overview" class="section section_over" data-aos="fade-up">
    <h2>Overview</h2>
    <?php
    foreach ($tour_data['overview'] as $entry) {
        echo "<h5>" . htmlspecialchars($entry['location']) . " (" . htmlspecialchars($entry['nights']) . " Nights)</h5>";
        echo "<ul>";

        // Replace escaped newlines (\\r\\n, \\n, and \\r) with actual newlines
        $normalized_activities = str_replace(['\\r\\n', '\\n', '\\r'], "\n", $entry['activities']);
        
        // Remove any stray backslashes (\) that could be left behind
        $normalized_activities = str_replace('\\', '', $normalized_activities);

        // Remove any trailing newlines or spaces
        $normalized_activities = rtrim($normalized_activities, "\r\n");

        // Split by newlines
        $activities = explode("\n", $normalized_activities);

        foreach ($activities as $activity) {
            if (trim($activity)) { // Only print non-empty activities
                echo "<li>" . htmlspecialchars(trim($activity)) . "</li>";
            }
        }

        echo "</ul>";
    }
    ?>
</div>

<style>

.itinerary-heading {
    position: relative;
    text-align: left;
    font-weight: 600; /* Semi-bold */
    margin-bottom: 20px;
}

.itinerary-heading::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0; /* Align left */
    width: 60px;
    height: 3px;
    background-color: #108040;
    border-radius: 2px;
}





.day-number-badge {
    background-color: #01B7F2; /* Background color */
    color: white;              /* Text color */
    font-size: 1.0em;          /* Font size */
    padding: 5px;             /* Padding */
    margin: 10px 0;           /* Margin */
    border-radius: 5px;       /* Rounded corners */
    white-space: nowrap;       /* Prevent line break */
}


.day-title-bold {
    font-weight: 700;    /* Bold */
    font-size: 18px;     /* Adjust size as needed */
    color: #333;         /* Optional: darker text for better contrast */
    margin-left: 10px;     /* Adds left spacing */
}

.itinerary-list li {
    font-weight: 600;     /* Semi-bold */
    margin-bottom: 10px;  /* Spacing between list items */
    line-height: 1.6;     /* Improves readability */
    color: #444;          /* Optional: Slightly darker text */
}

</style>


<!-- Itinerary Section -->
<div id="itinerary" class="section section_it" data-aos="fade-up">
<h2 class="itinerary-heading">Day Wise Itinerary</h2>
    <div class="accordion" id="itineraryAccordion">
        <?php
        foreach ($tour_data['itinerary'] as $index => $entry) {
            $day_number = $index + 1;
            $day_title = "Day $day_number";
            $title_content = $entry['main_title'] ?? '';
            $activities_raw = $entry['activities'] ?? '';

            // Normalize newline characters
            $normalized_activities = str_replace(['\\r\\n', '\\n', '\\r'], "\n", $activities_raw);
            $normalized_activities = str_replace('\\', '', $normalized_activities);
            $normalized_activities = rtrim($normalized_activities, "\r\n");

            // Split activities into list items
            $activities = explode("\n", $normalized_activities);
            echo "<div class='accordion-item'>";
            echo "  <h2 class='accordion-header' id='heading$day_number'>";
            echo "    <button class='accordion-button" . ($index === 0 ? '' : ' collapsed') . "' type='button' data-bs-toggle='collapse' data-bs-target='#collapse$day_number' aria-expanded='" . ($index === 0 ? 'true' : 'false') . "' aria-controls='collapse$day_number'>";
            echo "      <span class='day-number-badge'>Day $day_number</span>";
            echo "      <span class='day-title-bold'>" . htmlspecialchars($title_content) . "</span>";
            echo "    </button>";
            echo "  </h2>";
            


            echo "  <div id='collapse$day_number' class='accordion-collapse collapse" . ($index === 0 ? ' show' : '') . "' aria-labelledby='heading$day_number' data-bs-parent='#itineraryAccordion'>";
            echo "    <div class='accordion-body'>";
            echo "      <ul class='itinerary-list'>";
            foreach ($activities as $activity) {
                if (trim($activity)) {
                    echo "        <li>" . htmlspecialchars(trim($activity)) . "</li>";
                }
            }
            echo "      </ul>";
            
            echo "    </div>";
            echo "  </div>";
            echo "</div>";
        }
        ?>
    </div>
</div>

<style>

/* Table styles */
.table {
    width: 100%;
    border-collapse: collapse;
    font-family: Arial, sans-serif;
}

/* Header styles */
.table th {
    background-color: #4CAF50; /* Green background for header */
    color: white; /* White text for header */
    padding: 10px; /* Padding inside cells */
    text-align: left; /* Align text to the left */
}

/* Cell styles */
.table td {
    border: 1px solid #ddd; /* Light gray border for cells */
    padding: 10px; /* Padding inside cells */
}

/* Alternate row color for better readability */
.table tr:nth-child(even) {
    background-color: #f2f2f2; /* Light gray background for even rows */
}

/* Hover effect for rows */
.table tr:hover {
    background-color: #ddd; /* Darker gray for hovered row */
}




</style>

        <!-- Hotel Info Section -->
        <div data-aos="zoom-in">
        <div id="hotelInfo" class="section section_over">
            <h2>Hotel Information</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Destination</th>
                        <th>Nights</th>
                        <th>Hotels</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($tour_data['hotel_info'])) {
                        $hotels = explode("\n", $tour_data['hotel_info']); // Assuming CSV-like format per line
                        foreach ($hotels as $hotel) {
                            $parts = array_map('trim', explode(',', $hotel));
                            if (count($parts) >= 3) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($parts[0]) . "</td>";
                                echo "<td>(" . htmlspecialchars($parts[1]) . ")</td>";
                                echo "<td>" . htmlspecialchars($parts[2]) . "</td>";
                                echo "</tr>";
                            }
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div> </div>
        <style>
.inclusion-list li,
.exclusion-list li {
    list-style: none;
    margin-bottom: 10px;
    padding-left: 30px;
    position: relative;
    font-size: 16px;
    line-height: 1.5;
}

.icon {
    top: 0%;
    transform: translateY(5%); /* Center vertically */
    position: absolute;
    left: 0;
    top: 2px;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    border: 2px solid;
    font-size: 10px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Green tick for inclusions */
.icon.tick {
    color: #28a745;
    border-color: #28a745;
}

/* Red X for exclusions */
.icon.cross {
    color: #dc3545;
    border-color: #dc3545;
}




</style>                

 <!-- Inclusion/Exclusion Section -->
<div id="inclusionExclusion" class="section section_over">
    <div class="inclusion-exclusion" data-aos="fade-up">
        <div> <div data-aos="fade-up">
            <h2>Inclusions</h2>
            <ul class="inclusion-list" >
                <?php
                $inclusions = explode("\n", $tour_data['inclusions']);
                foreach ($inclusions as $item) {
                    if (trim($item)) {
                        echo "<li><span class='icon tick'>✔</span>" . htmlspecialchars(trim($item)) . "</li>";
                    }
                }
                ?>
            </ul>
        </div> </div>
        <div> <div data-aos="fade-up">
            <h2>Exclusions</h2>
            <ul class="exclusion-list">
                <?php
                $exclusions = explode("\n", $tour_data['exclusions']);
                foreach ($exclusions as $item) {
                    if (trim($item)) {
                        echo "<li><span class='icon cross'>✖</span>" . htmlspecialchars(trim($item)) . "</li>";
                    }
                }
                ?>
            </ul>
        </div> </div>
    </div>
</div>

<!-- Common bullet style for notes, important notes, and cancellations -->
<style>
.notes-list li,
.imp-note ul li,
#cancellation > ul li {
    list-style: none;
    margin-bottom: 10px;
    padding-left: 30px;
    position: relative;
    font-size: 16px;
    line-height: 1.5;
}

/* Tick icon for notes and cancellation */
.notes-list li::before,
.imp-note ul li::before,
#cancellation > ul li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 2px;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    border: 2px solid #28a745;
    color: #28a745;
    font-size: 10px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
        <!-- Cancellation Section -->

       
        <div id="cancellation" class="section section_over">
        <div data-aos="fade-up">
        <h2>Notes</h2>
<ul class="notes-list">
    <?php
    $notes = explode("\n", $tour_data['notes']);
    foreach ($notes as $note) {
        if (trim($note)) {
            echo "<li>" . htmlspecialchars(trim($note)) . "</li>";
        }
    }
    ?>
</ul></div>

<div data-aos="fade-up">
<h2 style="margin-top: 40px;">IMP NOTE:</h2>
<div class="imp-note">
    <ul>
        <?php
        $imp_notes = explode("\n", $tour_data['imp_note']);
        foreach ($imp_notes as $note) {
            if (trim($note)) {
                echo "<li>" . htmlspecialchars(trim($note)) . "</li>";
            }
        }
        ?>
    </ul>
</div></div>



 <!-- tOUR COST START-->
 <div data-aos="zoom-in">
 <div id="tourCost" class="section section_over">
    <h2>Tour Cost</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Category</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($tour_data['tour_cost'])) {
                $costs = explode("\n", $tour_data['tour_cost']); // Assuming CSV-like format per line
                foreach ($costs as $cost) {
                    $parts = array_map('trim', explode(',', $cost));
                    if (count($parts) >= 2) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($parts[0]) . "</td>";
                        echo "<td>" . htmlspecialchars($parts[1]) . "</td>";
                        echo "</tr>";
                    }
                }
            } else {
                echo "<tr><td colspan='2'>No tour cost information available.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div></div>
<style>


.inclusion-list li,
.exclusion-list li {
    list-style: none;
    margin-bottom: 10px;
    padding-left: 30px;
    position: relative;
    font-size: 16px;
    line-height: 1.5;
}

.icon {
    top: 0%;
    transform: translateY(5%); /* Center vertically */
    position: absolute;
    left: 0;
    top: 2px;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    border: 2px solid;
    font-size: 10px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Green tick for inclusions */
.icon.tick {
    color: #28a745;
    border-color: #28a745;
}

/* Red X for exclusions */
.icon.cross {
    color: #dc3545;
    border-color: #dc3545;
}




</style>  

<!-- tOUR COST END-->




<div data-aos="fade-up">
    
<h2 style="margin-top: 40px;">Easy Cancellation</h2>
<p>But we actually don’t want you to see this – We believe you deserve holidays..</p>
<ul>
    <?php
    $cancellations = explode("\n", $tour_data['cancellation']);
    foreach ($cancellations as $rule) {
        if (trim($rule)) {
            echo "<li>" . htmlspecialchars(trim($rule)) . "</li>";
        }
    }
    ?>
</ul>

        </div></div>

        <!-- Enquiry Section -->

        <div data-aos="zoom-out-up">
        <div id="enquiry" class="section section section_over">
            <h2>Enquiry</h2>
    
        </div>


        <style>
        .form-control,
.form-select {
  border-radius: 0.75rem;
  box-shadow: none !important;
}

.form-control:focus,
.form-select:focus {
  border-color: #108040;
  box-shadow: 0 0 0 0.2rem rgba(5, 192, 20, 0.25);
}

.bg-white {
  background-color: #fff !important;
}

.booking {
  background: linear-gradient(135deg,rgb(237, 241, 239),rgb(243, 247, 245));
  color: #fff;
}


.btn-success-custom {
    background-color: #28a745; /* Bootstrap green */
    border: none;
    color: #fff;
  }

  .btn-success-custom:hover {
    background-color: #218838; /* Darker green on hover */
  }

  .text-success-custom {
    color: #28a745 !important;
  }

  
</style>
<!-- Enquiry Section -->
<div id="tour-enquiry" class="tour-enquiry-section">
  <div class="container text-center">
    <h2 class="enquiry-title">Curious About Our Tours?</h2>
    <p class="enquiry-subtitle">Explore our exclusive packages and get in touch with us for more details and bookings.</p>
    <a href="https://www.classmateholidays.com/Contact.php" class="enquiry-btn">Inquire Now</a>
  </div>
</div></div>

<!-- Section Design -->
<style>
  /* Enquiry Section Styling */
  #tour-enquiry {
    background-color: #fff; /* White background */
    padding: 10px 0;
    color: #333;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  /* Title Styling */
  .enquiry-title {
    font-size: 36px;
    font-weight: 700;
    color: #008000; /* Green color */
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 2px;
  }

  /* Subtitle Styling */
  .enquiry-subtitle {
    font-size: 18px;
    color: #666;
    margin-bottom: 30px;
    line-height: 1.6;
  }

  /* Button Styling */
  .enquiry-btn {
    background-color: #008000; /* Green color */
    color: #fff;
    padding: 14px 30px;
    font-size: 18px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.3s ease, transform 0.3s ease;
  }

  /* Button Hover Effect */
  .enquiry-btn:hover {
    background-color: #006400; /* Darker green on hover */
    transform: translateY(-5px);
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    .enquiry-title {
      font-size: 28px;
    }

    .enquiry-subtitle {
      font-size: 16px;
    }

    .enquiry-btn {
      font-size: 16px;
      padding: 12px 25px;
    }
  }
</style>








        <!-- Reviews Section -->

        <div data-aos="zoom-out-up">
        <div id="reviews" class="section section section_over">
        <h2>Reviews</h2>
            </div>
<!-- Reviews Section Start -->
<div id="reviews" class="py-5" style="background-color: #e6f4ea;">
    <div class="container text-center">
        <h2 class="mb-4" style="font-size: 2.5rem; color: #2e7d32;">🌟 Customer Reviews</h2>
        <p class="mb-4" style="font-size: 1.2rem; color: #4caf50;">
            Loved your journey with us? Share your experience and read what others are saying!
        </p>

        <a href="https://www.google.com/search?sca_esv=66a6651f2c812799&rlz=1C1WHAR_enIN1080IN1080&sxsrf=AHTn8zpfb7l5mfr7-PM-qGRD_ScEzoxhHQ:1744620045315&si=APYL9bs7Hg2KMLB-4tSoTdxuOx8BdRvHbByC_AuVpNyh0x2KzUBiLAOy0pRd6UEB0Qz55Pz6IMfebM_tu9p4Mf0pK7Jeu6oqhdy4Fu6J-N9haIemyrayH0w_M-O2LgfsY4BqSTZi3kudkiVi64cKMmjJrdSmR13FIl070-JFdfJJt4L6W_PKrCY%3D&q=Classmate+holidays+%26+tour+planners+Reviews&sa=X&ved=2ahUKEwiEu8OQkNeMAxWHRmwGHbQSGp0Q0bkNegQILhAE&biw=1517&bih=712&dpr=0.9#lrd=0x3b045370f538a7f9:0xb1a586cd08db363f,1,,,," target="_blank" class="btn btn-lg px-5 py-3" style="background-color: #4caf50; color: white; font-weight: bold; font-size: 1.1rem; border-radius: 50px;">
            🌍 View & Write Google Reviews
        </a>

        <div class="mt-5">
            <img src="https://www.gstatic.com/images/icons/material/system/2x/star_rate_black_36dp.png" alt="Stars" style="width: 40px;">
            <img src="https://www.gstatic.com/images/icons/material/system/2x/star_rate_black_36dp.png" alt="Stars" style="width: 40px;">
            <img src="https://www.gstatic.com/images/icons/material/system/2x/star_rate_black_36dp.png" alt="Stars" style="width: 40px;">
            <img src="https://www.gstatic.com/images/icons/material/system/2x/star_rate_black_36dp.png" alt="Stars" style="width: 40px;">
            <img src="https://www.gstatic.com/images/icons/material/system/2x/star_rate_black_36dp.png" alt="Stars" style="width: 40px;">
        </div>
        <p class="mt-3 text-muted">Trusted by 5000+ Happy Travelers</p>
    </div>
</div></div>
<!-- Reviews Section End -->

</div></div></div>

<div id="enquiry" class="section section_over">
  <h2 class="section_other">Other Tours</h2>



           <!-- Customized Bootstrap Stylesheet -->
       

<!-- Template Stylesheet -->
<link href="css/style.css" rel="stylesheet">
<!-- Other Tours Section -->
<div class="container-fluid packages py-5">
    <div class="container py-5">
       

        <div class="row row-cols-1 row-cols-md-3 g-4">




            <?php
            // Fetch other 3 tour packages from the database (excluding current ID)
            $current_id = $_GET['id']; // assuming you're on a detail page with ?id=...

            $query = "SELECT * FROM International_packagesfront WHERE id != '$current_id' ORDER BY RAND() LIMIT 3";
            $result = $conn->query($query);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $start_date = date('M d', strtotime($row['availability_start']));
                    $end_date = date('M d', strtotime($row['availability_end']));
                    ?>
                    <div class="col">
                        <div class="packages-item" data-aos="fade-up">
                            <div class="packages-img">
                                <img src="admin/img/<?php echo (json_decode($row['images'])[0] ?? $row['image']); ?>" class="img-fluid w-100 rounded-top" alt="Image">

                                <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute" style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                                    <small class="flex-fill text-center border-end py-2"><?php echo strtoupper($start_date . " - " . $end_date); ?></small>
                                    <small class="flex-fill text-center border-end py-2">
                                        <i class="fa fa-calendar-alt me-2"></i><?php echo $row['duration']; ?>
                                    </small>
                                    <small class="flex-fill text-center py-2">
                                        <i class="fa fa-user me-2"></i><?php echo $row['tour_type']; ?>
                                    </small>
                                </div>

                                <div class="packages-price py-2 px-4">₹<?php echo number_format($row['price'], 2); ?> / person</div>
                            </div>

                            <div class="packages-content bg-light">
                                <div class="p-4 pb-0">
                                    <h5 class="mb-0"><?php echo $row['title']; ?></h5>
                                    <small class="text-uppercase" style="font-size: 12px;">All inclusive</small>
                                    <h6 class="mb-4" style="font-size: 12px;"><?php echo $row['inclusions']; ?></h6>

                                    <div class="mb-3">
                                        <?php for ($i = 0; $i < 5; $i++) {
                                            echo '<small class="fa fa-star text-primary"></small>';
                                        } ?>
                                    </div>

                                    <h6 class="mb-0">Visiting Places :</h6>
                                    <p class="mb-4" style="font-size: 13px;"><?php echo $row['visiting_places']; ?></p>

                                    <h6 class="mb-0">Departures :</h6>
                                    <p style="font-size: 13px;"><?php echo $row['departure_dates']; ?></p>
                                </div>

                                <div class="row bg-primary rounded-bottom mx-0">
                                    <div class="col-6 text-start px-0">
                                        <a href="Bookingorder.php" class="btn-hover btn text-white py-2 px-4">Enquiry</a>
                                    </div>
                                    <div class="col-6 text-end px-0">
                                        <a href="viewInternationaltourfront.php?id=<?php echo $row['id']; ?>" class="btn-hover btn text-white py-2 px-4">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="text-center">No other tours found.</p>';
            }
            ?>
        </div>
    </div>
</div>

</div>
          


































       
    </div>
            </div>
    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function scrollToSection(sectionId) {
            document.querySelector(`#${sectionId}`).scrollIntoView({ behavior: 'smooth' });
            document.querySelectorAll('#nav-tabs .nav-link').forEach(link => link.classList.remove('active'));
            document.querySelector(`#nav-tabs a[href="#${sectionId}"]`).classList.add('active');
        }
    </script>



</div></div>


 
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
        





        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.jssocials/1.4.0/jssocials.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/jquery.jssocials/1.4.0/jssocials.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/jquery.jssocials/1.4.0/jssocials-theme-flat.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">



<script>
    function toggleSharePopup() {
        const modal = document.getElementById('shareModal');
        modal.style.display = (modal.style.display === 'block') ? 'none' : 'block';
    }

    $(document).ready(function () {
        $("#share").jsSocials({
            showLabel: false,
            showCount: false,
            shareIn: "popup",
            text: "Classmate Holidays Tours & Travels",
            shares: ["email", "twitter", "facebook", "linkedin", "pinterest", "whatsapp", "telegram"]
        });
    });
</script>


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

<script>
  AOS.init({
    once: true,
    duration: 1000,
    easing: 'ease-in-out',
    offset: 120, // offset (in px) from the original trigger point
  });
</script>
  

</body>
</html>

<?php $conn->close(); ?>