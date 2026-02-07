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


body {
  overflow-x: hidden;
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
                        <a href="tel:+919578039874">
                            <small class="me-3 text-light">
                                <i class="fa fa-phone me-2"></i> +91 83 00 55 74 33
                            </small>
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

            <!-- Carousel Start -->
          
            <?php
include 'db.php';

// Fetch only active slides (status = 1)
$slides = $conn->query("SELECT * FROM slider WHERE status = 1 ORDER BY id ASC");
?>

<!-- Carousel Start -->
<div class="carousel-header">
    <div id="carouselId" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <ol class="carousel-indicators">
            <?php $i = 0; foreach ($slides as $slide): ?>
                <li data-bs-target="#carouselId" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>"></li>
            <?php $i++; endforeach; ?>
        </ol>
        <div class="carousel-inner">
            <?php
            $i = 0;
            $slides->data_seek(0); // Reset pointer
            while($row = $slides->fetch_assoc()):
            ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <img src="uploads/<?= $row['image'] ?>" class="img-fluid carousel-img zoom-in" alt="Slide Image">
                <div class="carousel-caption">
                    <div class="p-3 animated-content" style="max-width: 900px;">
                        <h4 class="text-white text-uppercase fw-bold mb-4 fade-in"><?= $row['title'] ?></h4>
                        <h1 class="display-2 text-capitalize text-white mb-4 slide-up"><?= $row['subtitle'] ?></h1>
                        <p class="mb-5 fs-5 fade-in"><?= $row['description'] ?></p>
                        <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5 fade-in" href="<?= $row['link'] ?>" target="_blank">Discover Now</a>
                    </div>
                </div>
            </div>
            <?php $i++; endwhile; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
            <span class="carousel-control-prev-icon btn bg-primary" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
            <span class="carousel-control-next-icon btn bg-primary" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
<!-- Carousel End -->

<!-- Animation CSS -->
<style>
.carousel-img {
    width: 100%;
    height: auto;
    max-height: 600px;
    object-fit: cover;
    transition: transform 1.5s ease;
}
.zoom-in {
    animation: zoomIn 8s ease infinite alternate;
}
@keyframes zoomIn {
    0% { transform: scale(1); }
    100% { transform: scale(1.1); }
}
.animated-content {
    animation: fadeInUp 1s ease;
}
.fade-in {
    animation: fadeIn 2s ease;
}
.slide-up {
    animation: slideUp 2s ease;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(50px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>


            <!-- Carousel End -->
        </div>
        


    



        <?php include 'db.php'; 
$result = $conn->query("SELECT * FROM banner WHERE id=1");
$row = $result->fetch_assoc();
?>

<!-- Banner Section Start -->
<div class="container-fluid banner-section text-white text-center">
    <div class="banner-image" data-aos="fade-down">
        <img src="<?= $row['image'] ?>" alt="Banner Image" class="img-fluid">
        
    </div>
</div>




<!-- Banner Styles -->
<style>
    .banner-section {
        position: relative;
        width: 100%;
        height: auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .banner-image {
        width: 100%;
        text-align: center;
        position: relative;
    }

    .banner-image img {
        width: 100%;
        height: auto;
        max-height: 500px;
    }

    .banner-image .container {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
    }

    .banner-image .container h1 {
        color: white;
        background: rgba(0,0,0,0.4);
        padding: 15px 25px;
        font-size: 36px;
        font-weight: bold;
        border-radius: 10px;
    }

    @media (max-width: 768px) {
        .banner-image img {
            max-height: 300px;
        }
        .banner-image .container h1 {
            font-size: 24px;
            padding: 10px 15px;
        }
    }

    @media (max-width: 480px) {
        .banner-image img {
            max-height: 200px;
        }
        .banner-image .container h1 {
            font-size: 18px;
            padding: 8px 12px;
        }
    }
</style>
<!-- Banner Section End -->



<div id="TwoDayTab" class="tab-pane fade show p-0">
<?php            
// Fetch all tour packages
$sql = "SELECT * FROM tour_packages";
$result = $conn->query($sql);
?>

    <!--Popular Tour start -->
    <div class="container-fluid packages py-5">
        <div class="container py-5">
            <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                <h5 class="section-title px-3">Packages</h5>
                <h1 class="mb-0">Popular Tour Packages</h1> 
            </div>
             
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Format dates
                        $start_date = date('M d', strtotime($row['availability_start']));
                        $end_date = date('M d', strtotime($row['availability_end']));
                        ?>
                        <div class="col">
                        
                            <div class="packages-item" data-aos="fade-up">
                                <div class="packages-img">
                                <img src="img/<?php echo (json_decode($row['images'])[0] ?? $row['image']); ?>" class="img-fluid w-100 rounded-top" alt="Image">


                                    <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute" style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                                        <small class="flex-fill text-center border-end py-2"><?php echo strtoupper($start_date . " - " . $end_date); ?></small>
                                        <small class="flex-fill text-center border-end py-2"><i class="fa fa-calendar-alt me-2"></i><?php echo $row['duration']; ?></small>
                                        <small class="flex-fill text-center py-2"><i class="fa fa-user me-2"></i><?php echo $row['tour_type']; ?></small>
                                    </div>
                                    <div class="packages-price py-2 px-4">₹<?php echo number_format($row['price'], 2); ?> / person</div>
                                </div>
                                
                                <div class="packages-content bg-light">
                                    <div class="p-4 pb-0">
                                        <h3 class="mb-0"><?php echo $row['title']; ?></h3>
                                        <small style="font-size: 12px;" class="text-uppercase">All inclusive</small>
                                        <h6 style="font-size: 12px;" class="mb-4"><?php echo $row['inclusions']; ?></h6>
                                        <div class="mb-3">
                                            <?php
                                            // Display 5 stars
                                            for ($i = 0; $i < 5; $i++) {
                                                echo '<small class="fa fa-star text-primary"></small>';
                                            }
                                            ?>
                                        </div>
                                        
                                        <h6 class="mb-0">Visiting Places :</h6>
                                        <p style="font-size: 13px;" class="mb-4"><?php echo $row['visiting_places']; ?></p>
                                        <h6 class="mb-0">Departures :</h6>
                                        <p style="font-size: 13px;"><?php echo $row['departure_dates']; ?></p>
                                    </div>
                                    <div class="row bg-primary rounded-bottom mx-0">
                                        <div class="col-6 text-start px-0">
                                            <a href="Bookingorder.php" class="btn-hover btn text-white py-2 px-4">Enquiry</a>
                                        </div>
                                        <div class="col-6 text-end px-0">          
                                            <a href="viewtour.php?id=<?php echo $row['id']; ?>" class="btn-hover btn text-white py-2 px-4">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        
                        <?php
                    }
                } else {
                    echo '<p>No tour packages available.</p>';
                }
                ?>
            </div> 
            
            <div class="text-end" style="max-width: 900px; margin: 0 auto;">
                <a href="Populartour.php" class="btn btn-primary btn-lg rounded-pill mt-4 px-4 py-2">
                    View All
                </a>
            </div>
        </div>
    </div>
    <!-- Popular Tour End -->

    <script>
    // Initialize Owl Carousel
    document.addEventListener('DOMContentLoaded', function() {
        $('.packages-carousel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        });
    });
    </script>
    



        <!-- About Start -->
        <div class="container-fluid about py-5">
            <div class="container py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <div class="h-100" style="border: 50px solid; border-color: transparent #13357B transparent #13357B;">
                            <img src="img/about-img.jpg" class="img-fluid w-100 h-100" alt="">
                        </div>
                    </div>
                    <div class="col-lg-7" style="background: linear-gradient(rgba(255, 255, 255, .8), rgba(255, 255, 255, .8)), url(img/about-img-1.png);">
                        <h5 class="section-about-title pe-3">About Us</h5>
                        <h1 class="mb-4">Trusted Travel Agency <span class="text-primary">in Coimbatore</span></h1>
                        <p class="mb-4"> At Classmates Holidays, we specialize in crafting unforgettable travel experiences. Whether you're seeking a relaxing getaway, an adventure-filled journey, or a cultural exploration, we ensure every trip is seamless and memorable.</p>
                        <p class="mb-4"> With a team of dedicated travel experts, we offer personalized itineraries, exclusive deals, and top-notch services to make your travel dreams a reality. From flight bookings and accommodations to guided tours and travel insurance, we handle it all, so you can focus on enjoying the journey.</p>
                        <div class="row gy-2 gx-4 mb-4">
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>First Class Flights</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Handpicked Hotels</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>5 Star Accommodations</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Latest Model Vehicles</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>150 Premium City Tours</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>24/7 Service</p>
                            </div>
                        </div>
                        <a class="" href=""></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->

        

        <!-- Destination Start -->
        
        <!-- Destination End -->

        <!-- Explore Tour Start -->
        <div class="container-fluid ExploreTour py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Explore Tour</h5>
                    <h1 class="mb-4">National Tours Packages</h1>
                    <p class="mb-0">Discover iconic destinations, immerse yourself in diverse cultures, and create memories that last a lifetime. With our expertly crafted itineraries and seamless travel services, your dream vacation is just a step away.
                    </p>
                </div>
                <div class="tab-class text-center">
                  
                    <div class="tab-content">
                        <div id="NationalTab-1" class="tab-pane fade show p-0 active">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-4">
                                    <div class="national-item" data-aos="fade-down">
                                        <img src="img/explore-tour-1.jpg" class="img-fluid w-100 rounded" alt="Image">
                                        <div class="national-content">
                                            <div class="national-info">
                                                <h5 class="text-white text-uppercase mb-2">Student Group Tours (School/College)</h5>
                                                <a href="Collegetour.php" class="btn-hover text-white">View Packages <i class="fa fa-arrow-right ms-2"></i></a>
                                            </div>
                                        </div>
                                        <div class="national-plus-icon">
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4">
                                    <div class="national-item" data-aos="fade-down">
                                        <img src="img/explore-tour-2.jpg" class="img-fluid w-100 rounded" alt="Image">
                                        <div class="national-content">
                                            <div class="national-info">
                                                <h5 class="text-white text-uppercase mb-2">Corporate Tours</h5>
                                                <a href="Corporatetour.php" class="btn-hover text-white">View Packages <i class="fa fa-arrow-right ms-2"></i></a>
                                            </div>
                                        </div>
                                        <div class="national-plus-icon">
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4">
                                    <div class="national-item" data-aos="fade-down">
                                        <img src="img/explore-tour-3.jpg" class="img-fluid w-100 rounded" alt="Image">
                                        <div class="national-content">
                                            <div class="national-info">
                                                <h5 class="text-white text-uppercase mb-2">Honeymoon Special</h5>
                                                <a href="Coupletour.php" class="btn-hover text-white">View Packages<i class="fa fa-arrow-right ms-2"></i></a>
                                            </div>
                                        </div>
                                        <div class="tour-offer bg-info">15% Off</div>
                                        <div class="national-plus-icon">
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4">
                                    <div class="national-item" data-aos="fade-down">
                                        <img src="img/explore-tour-4.jpg" class="img-fluid w-100 rounded" alt="Image">
                                        <div class="national-content">
                                            <div class="national-info">
                                                <h5 class="text-white text-uppercase mb-2">Pilgrimage Travel</h5>
                                                <a href="Pilgrimagetour.php" class="btn-hover text-white">View Packages <i class="fa fa-arrow-right ms-2"></i></a>
                                            </div>
                                        </div>
                                        <div class="national-plus-icon">
                                           
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4">
                                    <div class="national-item" data-aos="fade-down">
                                        <img src="img/explore-tour-5.jpg" class="img-fluid w-100 rounded" alt="Image">
                                        <div class="national-content">
                                            <div class="national-info">
                                                <h5 class="text-white text-uppercase mb-2">Family Tour</h5>
                                                <a href="Familytour.php" class="btn-hover text-white">View Packages<i class="fa fa-arrow-right ms-2"></i></a>
                                            </div>
                                        </div>
                                        <div class="tour-offer bg-warning">10% Off</div>
                                        <div class="national-plus-icon">
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4">
                                    <div class="national-item" data-aos="fade-down">
                                        <img src="img/explore-tour-6.jpg" class="img-fluid w-100 rounded" alt="Image">
                                        <div class="national-content">
                                            <div class="national-info">
                                                <h5 class="text-white text-uppercase mb-2">Special Group Tours</h5>
                                                <a href="Specialtour.php" class="btn-hover text-white">View Packages<i class="fa fa-arrow-right ms-2"></i></a>
                                            </div>
                                        </div>
                                        <div class="national-plus-icon">
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="InternationalTab-2" class="tab-pane fade show p-0">
                            <div class="InternationalTour-carousel owl-carousel">
                                <div class="international-item">
                                    <img src="img/explore-tour-1.jpg" class="img-fluid w-100 rounded" alt="Image">
                                    <div class="international-content">
                                        <div class="international-info">
                                            <h5 class="text-white text-uppercase mb-2">Australia</h5>
                                            <a href="#" class="btn-hover text-white me-4"><i class="fas fa-map-marker-alt me-1"></i> 8 Cities</a>
                                            <a href="#" class="btn-hover text-white"><i class="fa fa-eye ms-2"></i> <span>143+ Tour Places</span></a>
                                        </div>
                                    </div>
                                    <div class="tour-offer bg-success">30% Off</div>
                                    <div class="international-plus-icon">
                                        <a href="#" class="my-auto"><i class="fas fa-link fa-2x text-white"></i></a>
                                    </div>
                                </div>
                                <div class="international-item">
                                    <img src="img/explore-tour-2.jpg" class="img-fluid w-100 rounded" alt="Image">
                                    <div class="international-content">
                                        <div class="international-info">
                                            <h5 class="text-white text-uppercase mb-2">Germany</h5>
                                            <a href="#" class="btn-hover text-white me-4"><i class="fas fa-map-marker-alt me-1"></i> 12 Cities</a>
                                            <a href="#" class="btn-hover text-white"><i class="fa fa-eye ms-2"></i> <span>21+ Tour Places</span></a>
                                        </div>
                                    </div>
                                    <div class="international-plus-icon">
                                        <a href="#" class="my-auto"><i class="fas fa-link fa-2x text-white"></i></a>
                                    </div>
                                </div>
                                <div class="international-item">
                                    <img src="img/explore-tour-3.jpg" class="img-fluid w-100 rounded" alt="Image">
                                    <div class="international-content">
                                        <div class="tour-offer bg-warning">45% Off</div>
                                        <div class="international-info">
                                            <h5 class="text-white text-uppercase mb-2">Spain</h5>
                                            <a href="#" class="btn-hover text-white me-4"><i class="fas fa-map-marker-alt me-1"></i> 9 Cities</a>
                                            <a href="#" class="btn-hover text-white"><i class="fa fa-eye ms-2"></i> <span>133+ Tour Places</span></a>
                                        </div>
                                    </div>
                                    <div class="international-plus-icon">
                                        <a href="#" class="my-auto"><i class="fas fa-link fa-2x text-white"></i></a>
                                    </div>
                                </div>
                                <div class="international-item">
                                    <img src="img/explore-tour-4.jpg" class="img-fluid w-100 rounded" alt="Image">
                                    <div class="international-content">
                                        <div class="international-info">
                                            <h5 class="text-white text-uppercase mb-2">Japan</h5>
                                            <a href="#" class="btn-hover text-white me-4"><i class="fas fa-map-marker-alt me-1"></i> 8 Cities</a>
                                            <a href="#" class="btn-hover text-white"><i class="fa fa-eye ms-2"></i> <span>137+ Tour Places</span></a>
                                        </div>
                                    </div>
                                    <div class="international-plus-icon">
                                        <a href="#" class="my-auto"><i class="fas fa-link fa-2x text-white"></i></a>
                                    </div>
                                </div>
                                <div class="international-item">
                                    <img src="img/explore-tour-5.jpg" class="img-fluid w-100 rounded" alt="Image">
                                    <div class="international-content">
                                        <div class="tour-offer bg-info">70% Off</div>
                                        <div class="international-info">
                                            <h5 class="text-white text-uppercase mb-2">London</h5>
                                            <a href="#" class="btn-hover text-white me-4"><i class="fas fa-map-marker-alt me-1"></i> 17 Cities</a>
                                            <a href="#" class="btn-hover text-white"><i class="fa fa-eye ms-2"></i> <span>26+ Tour Places</span></a>
                                        </div>
                                    </div>
                                    <div class="international-plus-icon">
                                        <a href="#" class="my-auto"><i class="fas fa-link fa-2x text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Explore Tour Start -->



           



                </div>
            </div>
        </div>
    </div>
</div>
<!-- 1 2 Explore Tour End -->


   <!-- org intenational Tour start-->

<div id="TwoDayTab" class="tab-pane fade show p-0">
<?php            
// Fetch all tour packages
$sql = "SELECT * FROM International_packagesfront";
$result = $conn->query($sql);
?>

    <!--interrnation Tour start -->
    <div class="container-fluid packages py-5 ">
        <div class="container py-5">
            <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                <h5 class="section-title px-3">World Tours</h5>
                <h1 class="mb-0">internatonal Packages</h1> 
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Format dates
                        $start_date = date('M d', strtotime($row['availability_start']));
                        $end_date = date('M d', strtotime($row['availability_end']));
                        ?>
                        <div class="col">
                        
                            <div class="packages-item" data-aos="fade-up">
                                <div class="packages-img">
                                <img src="admin/img/<?php echo (json_decode($row['images'])[0] ?? $row['image']); ?>" class="img-fluid w-100 rounded-top" alt="Image">


                                    <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute" style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                                        <small class="flex-fill text-center border-end py-2"><?php echo strtoupper($start_date . " - " . $end_date); ?></small>
                                        <small class="flex-fill text-center border-end py-2"><i class="fa fa-calendar-alt me-2"></i><?php echo $row['duration']; ?></small>
                                        <small class="flex-fill text-center py-2"><i class="fa fa-user me-2"></i><?php echo $row['tour_type']; ?></small>
                                    </div>
                                    <div class="packages-price py-2 px-4">₹<?php echo number_format($row['price'], 2); ?> / person</div>
                                </div>
                                
                                <div class="packages-content bg-light">
                                    <div class="p-4 pb-0">
                                        <h3 class="mb-0"><?php echo $row['title']; ?></h3>
                                        <small style="font-size: 12px;" class="text-uppercase">All inclusive</small>
                                        <h6 style="font-size: 12px;" class="mb-4"><?php echo $row['inclusions']; ?></h6>
                                        <div class="mb-3">
                                            <?php
                                            // Display 5 stars
                                            for ($i = 0; $i < 5; $i++) {
                                                echo '<small class="fa fa-star text-primary"></small>';
                                            }
                                            ?>
                                        </div>
                                        
                                        <h6 class="mb-0">Visiting Places :</h6>
                                        <p style="font-size: 13px;" class="mb-4"><?php echo $row['visiting_places']; ?></p>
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
                    echo '<p>No tour packages available.</p>';
                }
                ?>
            </div> 
            
            <div class="text-end" style="max-width: 900px; margin: 0 auto;">
                <a href="Internationaltour.php" class="btn btn-primary btn-lg rounded-pill mt-4 px-4 py-2">
                    View All
                </a>
            </div>
        </div>
    </div>
    <!-- org internatonal Packages End -->

 


 




 

   <!-- Gallery start -->

   <?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">




    <title>Gallery Display</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    <style>
        .gallery-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .lightbox .lb-caption {
        text-align: center !important;
    }





/* Make sure the image scales correctly */
@media (max-width: 768px) {
    .lightbox .lb-image {
        max-width: 100%;
        max-height: 80vh;
        margin: auto;
    }
    .lightbox .lb-outerContainer {
        width: 100% !important;
        height: auto !important;
        display: flex;
        align-items: center;
        justify-content: center;
    }
}


    </style>


<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    once: true,
    duration: 1000,
    easing: 'ease-in-out',
    offset: 120, // offset (in px) from the original trigger point
  });
</script>




</head>
<body>
<div class="container mt-5">


    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Untouched Paradise Tour</h5>
            <h1 class="mb-0">Mystical Journey to Hidden Places</h1>

    <h2 class="mb-4 text-center"></h2>
    </div>

    <div class="row">
        <?php
        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
        $query = "SELECT * FROM gallery";
        if (!empty($search)) {
            $query .= " WHERE title LIKE '%$search%' OR tag LIKE '%$search%'";
        }
        $query .= " ORDER BY id DESC";
        $result = $conn->query($query);
        while($row = $result->fetch_assoc()): ?>
            <div class="col-md-4 mb-4" data-aos="zoom-in-down">
                <a href="admin/uploads/<?= $row['image_path'] ?>" data-lightbox="gallery" data-title="<?= $row['title'] ?> - <?= $row['tag'] ?>">
                    <img src="admin/uploads/<?= $row['image_path'] ?>" class="img-fluid gallery-img" alt="<?= $row['title'] ?>">
                </a>
                <h5 class="mt-2 text-center"><?= $row['title'] ?></h5>
                <p class="text-center text-muted"> <?= $row['tag'] ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

<!-- Services Start -->
<div class="container-fluid bg-light service py-5">
  <div class="container py-5">
    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
      <h5 class="section-title px-3">All inclusive tours, Chalo Bag Bharo Nikal Pado!</h5>
      <h1 class="mb-0">Our Facilities</h1>
    </div>
    <div class="row g-4">
      <!-- Left Content -->
      <div class="col-lg-6">
        <div class="row g-4">
          <!-- Accommodation -->
          <div class="col-12">
            <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
              <div class="service-content" data-aos="zoom-out">
                <h5 class="mb-4">Accommodation</h5>
                <p class="mb-0">Enjoy comfortable and cozy stays in handpicked hotels with all modern amenities for a relaxing journey.</p>
              </div>
              <div class="service-icon p-4">
                <!-- Bed Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-house-door text-warning" viewBox="0 0 16 16">
                  <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 2 7.5V14a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1V10h2v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1V7.5a.5.5 0 0 0-.146-.354l-6-6z"/>
                </svg>
              </div>
            </div>
          </div>

          <!-- Hotel Reservation -->
          <div class="col-12">
            <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
              <div class="service-content" data-aos="zoom-out">
                <h5 class="mb-4">Hotel Reservation</h5>
                <p class="mb-0">Leave the hassle to us! We reserve top-rated hotels for your comfort and convenience during the trip.</p>
              </div>
              <div class="service-icon p-4">
                <!-- Calendar Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-calendar-check text-warning" viewBox="0 0 16 16">
                  <path d="M10.854 7.146a.5.5 0 0 0-.708-.708L8.5 8.293 7.354 7.146a.5.5 0 1 0-.708.708L8.5 9.707l2.354-2.561z"/>
                  <path d="M3.5 0a.5.5 0 0 0 0 1H4v1h8V1h.5a.5.5 0 0 0 0-1h-9zM1 3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v1H1V3zm0 2v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V5H1z"/>
                </svg>
              </div>
            </div>
          </div>

          <!-- All meals -->
          <div class="col-12">
            <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
              <div class="service-content" data-aos="zoom-out">
                <h5 class="mb-4">All meals</h5>
                <p class="mb-0">Savor delicious, hygienic meals throughout the journey, tailored to suit your taste and dietary needs.</p>
              </div>
              <div class="service-icon p-4">
                <!-- Utensils Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-cup-straw text-warning" viewBox="0 0 16 16">
                  <path d="M8 0a.5.5 0 0 1 .5.5V1H11a.5.5 0 0 1 0 1H8.5v.5a.5.5 0 0 1-1 0V1A1 1 0 0 1 8 0z"/>
                  <path d="M3 3h10l-1.528 10.69A1 1 0 0 1 10.482 15H5.518a1 1 0 0 1-.99-.81L3 3z"/>
                </svg>
              </div>
            </div>
          </div>

          <!-- Event Management -->
          <div class="col-12">
            <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
              <div class="service-content" data-aos="zoom-out">
                <h5 class="mb-4">Event Management</h5>
                <p class="mb-0">From birthdays to anniversaries, we manage on-tour events to make your celebrations even more special.</p>
              </div>
              <div class="service-icon p-4">
                <!-- Gift Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-gift text-warning" viewBox="0 0 16 16">
                  <path d="M4 6H2v7a1 1 0 0 0 1 1h2V6zm6 0v8h2a1 1 0 0 0 1-1V6h-3zM9 6v8H7V6h2zM8 1.5A1.5 1.5 0 0 1 9.5 3H11a2 2 0 1 1-3 0H8a2 2 0 1 1-3 0h1.5A1.5 1.5 0 0 1 8 1.5z"/>
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>
<!-- Right Content -->
<div class="col-lg-6">
  <div class="row g-4">
    <!-- Tour Managers -->
    <div class="col-12">
      <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
        <div class="service-content" data-aos="zoom-out">
          <h5 class="mb-4">Tour Managers</h5>
          <p class="mb-0">Our experienced and friendly tour managers ensure your trip is smooth, safe, and enjoyable every step of the way.</p>
        </div>
        <div class="service-icon p-4">
          <!-- Person Badge Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-person-badge text-warning" viewBox="0 0 16 16">
            <path d="M6.5 2a3.5 3.5 0 1 0 0 7A3.5 3.5 0 0 0 6.5 2zM0 9a4 4 0 0 1 8 0v1H0V9zm9 0h7v1H9V9zM9 10v1h7v-1H9z"/>
          </svg>
        </div>
      </div>
    </div>

    <!-- Transport -->
    <div class="col-12">
      <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
        <div class="service-content" data-aos="zoom-out">
          <h5 class="mb-4">Transport</h5>
          <p class="mb-0">We provide comfortable and reliable transportation with well-maintained vehicles and expert drivers.</p>
        </div>
        <div class="service-icon p-4">
          <!-- Bus Front Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-bus-front text-warning" viewBox="0 0 16 16">
            <path d="M4 0a2 2 0 0 0-2 2v9c0 .73.402 1.372 1 1.723V14a1 1 0 0 0 2 0v-1h6v1a1 1 0 0 0 2 0v-1.277A2 2 0 0 0 14 11V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v2H3V2a1 1 0 0 1 1-1zm0 4h8v3H4V5zm0 4h8v2H4V9zm1.5 3a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0zm7 0a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0z"/>
          </svg>
        </div>
      </div>
    </div>

    <!-- Airfare -->
    <div class="col-12">
      <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
        <div class="service-content" data-aos="zoom-out">
          <h5 class="mb-4">Airfare</h5>
          <p class="mb-0">Our packages include airfare with trusted airlines for a seamless and budget-friendly travel experience.</p>
        </div>
        <div class="service-icon p-4">
          <!-- Airplane Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-airplane-engines text-warning" viewBox="0 0 16 16">
            <path d="M8 0C5.878 0 4.185 1.036 3.116 2.316l.742.742C4.97 2.189 6.345 1.25 8 1.25s3.03.939 4.142 1.808l.742-.742C11.815 1.036 10.122 0 8 0zM2 6h12v1H2V6zm0 3h12v1H2V9zm0 3h12v1H2v-1z"/>
          </svg>
        </div>
      </div>
    </div>

    <!-- Best Itinerary -->
    <div class="col-12">
      <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
        <div class="service-content" data-aos="zoom-out">
          <h5 class="mb-4">Best Itinerary</h5>
          <p class="mb-0">Our thoughtfully planned itineraries ensure you explore the best attractions and enjoy every moment of your trip.</p>
        </div>
        <div class="service-icon p-4">
          <!-- Map Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-map text-warning" viewBox="0 0 16 16">
            <path d="M15.817.113A.5.5 0 0 0 15.5 0h-3.667a.5.5 0 0 0-.265.07L8 2.2 4.432.07a.5.5 0 0 0-.265-.07H.5a.5.5 0 0 0-.317.887l7 6A.5.5 0 0 0 8 7a.5.5 0 0 0 .317-.113l7-6a.5.5 0 0 0 .5-.774z"/>
            <path d="M0 7v8.5A.5.5 0 0 0 .5 16h3.667a.5.5 0 0 0 .265-.07L8 13.8l3.568 2.13a.5.5 0 0 0 .265.07H15.5a.5.5 0 0 0 .5-.5V7L8 13 0 7z"/>
          </svg>
        </div>
      </div>
    </div>
  </div>
</div>

      <!-- Right Content -->
      <div class="col-lg-6" data-aos="fade-left">
        <!-- Similar structure with relevant icons -->



        
        <!-- Example: Tour managers, Transport, Airfare, Best itinerary -->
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
        </div>
        <!-- Tour Booking End -->

        <!-- Travel Guide Start -->
        <div class="container-fluid guide py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Travel Guide</h5>
                    <h1 class="mb-0">Meet Our Guide</h1>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3" data-aos="flip-up">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="img/guide-1.jpg" class="img-fluid w-100 rounded-top" alt="Image">
                                </div>
                             
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <h4 class="mt-3">Ajin AV</h4>
                                    <p class="mb-0">Director</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3" data-aos="flip-up">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="img/guide-2.jpg" class="img-fluid w-100 rounded-top" alt="Image">
                                </div>
                              
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <h4 class="mt-3">Abish</h4>
                                    <p class="mb-0">Co-Ordinator</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3" data-aos="flip-up">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="img/guide-3.jpg" class="img-fluid w-100 rounded-top" alt="Image">
                                </div>
                            
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <h4 class="mt-3">Vishnu</h4>
                                    <p class="mb-0">Planner</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3" data-aos="flip-up">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="img/guide-4.jpg" class="img-fluid w-100 rounded-top" alt="Image">
                                </div>
                            
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <h4 class="mt-3">Sujin</h4>
                                    <p class="mb-0">Captain of Travel Tales</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Travel Guide End -->

              <!-- Blog Start -->
              <div class="container-fluid blog py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Our Blog</h5>
                    <h1 class="mb-4">Popular Travel Blogs</h1>
                    <p class="mb-0">India, a land of diverse cultures, breathtaking landscapes, and vibrant traditions, offers an unforgettable travel experience. Whether you're a nature lover, history enthusiast, or adventure seeker, there's something for everyone. Explore our latest travel blogs featuring must-visit destinations, hidden gems, and expert travel tips.
                    </p>
                </div>
        <?php
include 'db.php';
$blogs = mysqli_query($conn, "SELECT * FROM blogs ORDER BY created_at DESC");
?>

<div class="row g-4 justify-content-center">
<?php while ($blog = mysqli_fetch_assoc($blogs)) { ?>
    <div class="col-lg-4 col-md-6" data-aos="zoom-in-up">
        <div class="blog-item">
            <div class="blog-img">
                <div class="blog-img-inner">
                    <img class="img-fluid w-100 rounded-top" src="uploads/<?php echo $blog['image']; ?>" alt="Image">
                    <div class="blog-icon">
                        <a href="view_blog.php?id=<?php echo $blog['id']; ?>" class="my-auto"><i class="fas fa-link fa-2x text-white"></i></a>
                    </div>
                </div>
                <div class="blog-info d-flex align-items-center border border-start-0 border-end-0">
                    <small class="flex-fill text-center border-end py-2">
                        <i class="fa fa-calendar-alt text-primary me-2"></i><?php echo date('d M Y', strtotime($blog['created_at'])); ?>
                    </small>
                    <a href="#" class="btn-hover flex-fill text-center text-white border-end py-2">
                        <i class="fa fa-user text-primary me-2"></i><?php echo $blog['author']; ?>
                    </a>
                  
                </div>
            </div>
            <div class="blog-content border border-top-0 rounded-bottom p-4">
                <a href="view_blog.php?id=<?php echo $blog['id']; ?>" class="h4"><?php echo $blog['title']; ?></a>
                <p class="my-3"><?php echo substr($blog['content'], 0, 120); ?>...</p>
                <a href="view_blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-primary rounded-pill py-2 px-4">Read More</a>
                
            </div>
        </div>
    </div>
<?php } ?>
</div>

</div></div>

        <!-- Blog End -->

        <!-- Testimonial Start -->
        <div class="container-fluid testimonial py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Testimonial</h5>
                    <h1 class="mb-0">Our Clients Say!!!</h1>
                </div>
                <div class="testimonial-carousel owl-carousel" data-aos="zoom-in">
                    <div class="testimonial-item text-center rounded pb-4">
                        <div class="testimonial-comment bg-light rounded p-4">
                            <p class="text-center mb-5">Our Kerala trip was simply amazing! The backwaters, the delicious cuisine, and the warm hospitality made it unforgettable. Thanks for planning such a wonderful experience
                            </p>
                        </div>
                        <div class="testimonial-img p-1">
                            <img src="img/testimonial-1.jpg" class="img-fluid rounded-circle" alt="Image">
                        </div>
                        <div style="margin-top: -35px;">
                            <h5 class="mb-0">Arun Kumar</h5>
                            <p class="mb-0">Chennai, Tamil Nadu</p>
                            <div class="d-flex justify-content-center">
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-item text-center rounded pb-4">
                        <div class="testimonial-comment bg-light rounded p-4">
                            <p class="text-center mb-5">A fantastic experience in Coorg! The scenic beauty, coffee plantations, and waterfalls were mesmerizing. I highly recommend this tour service for South India travel.
                            </p>
                        </div>
                        <div class="testimonial-img p-1">
                            <img src="img/testimonial-2.jpg" class="img-fluid rounded-circle" alt="Image">
                        </div>
                        <div style="margin-top: -35px;">
                            <h5 class="mb-0">Deepa Nair</h5>
                            <p class="mb-0">Bangalore, Karnataka</p>
                            <div class="d-flex justify-content-center">
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-item text-center rounded pb-4">
                        <div class="testimonial-comment bg-light rounded p-4">
                            <p class="text-center mb-5">Our trip to Ooty was well-organized, and the itinerary was perfect! The hill station views, the cool weather, and the comfortable stay made it a delightful getaway.
                            </p>
                        </div>
                        <div class="testimonial-img p-1">
                            <img src="img/testimonial-3.jpg" class="img-fluid rounded-circle" alt="Image">
                        </div>
                        <div style="margin-top: -35px;">
                            <h5 class="mb-0">Ranjini Shankar</h5>
                            <p class="mb-0">Hyderabad, Telangana</p>
                            <div class="d-flex justify-content-center">
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-item text-center rounded pb-4">
                        <div class="testimonial-comment bg-light rounded p-4">
                            <p class="text-center mb-5">Visiting Rameswaram and Kanyakumari was a spiritual and scenic experience. The team ensured a smooth and comfortable journey, making it one of the best trips we've had!
                            </p>
                        </div>
                        <div class="testimonial-img p-1">
                            <img src="img/testimonial-4.jpg" class="img-fluid rounded-circle" alt="Image">
                        </div>
                        <div style="margin-top: -35px;">
                            <h5 class="mb-0">Meera Rajan</h5>
                            <p class="mb-0">Trivandrum, Kerala</p>
                            <div class="d-flex justify-content-center">
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->

<!-- Youtube Video Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Youtube Video</h5>
            <h1 class="mb-0">Watch Our Client's Experience</h1>
        </div>
        <div class="row g-4"> <!-- Bootstrap's gap class -->
            <div class="col-md-4 d-flex justify-content-center" data-aos="zoom-out">
                <iframe width="100%" height="250" src="https://www.youtube.com/embed/iG0tGbhf3sw?si=Mms4P8hgyawKoilA" frameborder="0" allowfullscreen></iframe>
            </div>
            <div class="col-md-4 d-flex justify-content-center" data-aos="zoom-out">
                <iframe width="100%" height="250" src="https://www.youtube.com/embed/AdJ_XlGpY84?si=RO-dvTwW3O5RpVGq" frameborder="0" allowfullscreen></iframe>
            </div>
            <div class="col-md-4 d-flex justify-content-center" data-aos="zoom-out">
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