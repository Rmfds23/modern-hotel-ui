<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title>Hotel Haweli Resort Roots</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <!-- Favicon -->
    <link rel="icon" href="./img/core-img/logp.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="style.css">
<style>
      /* Facility Cards */
.facility-card {
    background: #fff;
    border-radius: 15px;
    text-align: center;
    padding: 30px 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.facility-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 35px rgba(0,0,0,0.2);
}

/* Icon Styling */
.icon-wrapper {
    background: linear-gradient(135deg, #1CC3B2, #17A28B);
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin: 0 auto 15px auto;
    color: #fff;
    font-size: 36px;
    transition: transform 0.3s;
}

.facility-card:hover .icon-wrapper {
    transform: scale(1.2);
}

/* Card Title */
.facility-card h5 {
    font-size: 18px;
    margin-bottom: 10px;
    font-weight: 600;
}

/* Card Description */
.facility-card p {
    font-size: 14px;
    color: #555;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .facility-card {
        padding: 25px 15px;
    }
    .icon-wrapper {
        width: 70px;
        height: 70px;
        font-size: 30px;
    }
}

    </style>
</head>

<body>


 <?php include 'header.php' ?>

    <!-- Breadcrumb Area Start -->
    <div class="breadcrumb-area contact-breadcrumb bg-img jarallax" style="background-image: url(img/bg-img/hotel8.jpeg); overflow-x:hidden;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb-content text-center mt-100">
                        <h2 class="page-title">Facilities</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                              <li class="breadcrumb-item active" aria-current="page"><a href="facility.php">Facilities</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
   
<div class="roberto-service-area" style="padding-top:40px; overflow-x:hidden;">
    <div class="container">
        
        <!-- Section Header -->
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title" style="color:#1CC3B2;">Our Facilities</h2>
                <p>Explore the premium amenities and services we offer to make your stay unforgettable.</p>
            </div>
        </div>

        <!-- Facilities Row -->
        <div class="row justify-content-center align-items-stretch">

            <!-- AC Rooms -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
                <div class="facility-card wow fadeInUp w-100" data-wow-delay="100ms">
                    <div class="icon-wrapper">
                        <i class="fas fa-bed"></i>
                    </div>
                    <h5>Ac Rooms</h5>
                    <p>Spacious, luxurious rooms for ultimate comfort</p>
                </div>
            </div>

            <!-- Free Parking -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
                <div class="facility-card wow fadeInUp w-100" data-wow-delay="200ms">
                    <div class="icon-wrapper">
                        <i class="fas fa-car"></i>
                    </div>
                    <h5>Free Parking</h5>
                    <p>Secure and ample parking space for all our guests.</p>
                </div>
            </div>

            <!-- Room Service -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
                <div class="facility-card wow fadeInUp w-100" data-wow-delay="300ms">
                    <div class="icon-wrapper">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                    <h5>Room Service</h5>
                    <p>24/7 professional service delivered right to your room.</p>
                </div>
            </div>

            <!-- Delicious Food -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
                <div class="facility-card wow fadeInUp w-100" data-wow-delay="400ms">
                    <div class="icon-wrapper">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h5>Delicious Food</h5>
                    <p>Fresh, delicious multi-cuisine meals.</p>
                </div>
            </div>

            <!-- Swimming Pool -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
                <div class="facility-card wow fadeInUp w-100" data-wow-delay="500ms">
                    <div class="icon-wrapper">
                        <i class="fas fa-swimming-pool"></i>
                    </div>
                    <h5>Swimming Pool</h5>
                    <p>Enjoy a clean, well-maintained swimming pool perfect for relaxation and recreation.</p>
                </div>
            </div>

            <!-- Hot & Cold Water -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
                <div class="facility-card wow fadeInUp w-100" data-wow-delay="600ms">
                    <div class="icon-wrapper">
                        <i class="fas fa-tint"></i>
                    </div>
                    <h5>Hot & Cold Water</h5>
                    <p>24/7 hot and cold running water available for your comfort and convenience.</p>
                </div>
            </div>

            <!-- Free WiFi -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
                <div class="facility-card wow fadeInUp w-100" data-wow-delay="700ms">
                    <div class="icon-wrapper">
                        <i class="fas fa-wifi"></i>
                    </div>
                    <h5>Free WiFi</h5>
                    <p>Stay connected with complimentary high-speed WiFi available throughout the property.</p>
                </div>
            </div>
             <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
               
            </div>

        </div>
    </div>
</div>


 <?php include 'footer.php' ?>
    <!-- Footer Area End -->

    <!-- **** All JS Files ***** -->
    <!-- jQuery 2.2.4 -->
    <script src="js/jquery.min.js"></script>
    <!-- Popper -->
    <script src="js/popper.min.js"></script>
    <!-- Bootstrap -->
    <script src="js/bootstrap.min.js"></script>
    <!-- All Plugins -->
    <script src="js/roberto.bundle.js"></script>
    <!-- Active -->
    <script src="js/default-assets/active.js"></script>

</body>

</html>