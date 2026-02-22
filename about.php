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
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Stylesheet -->
    <link rel="stylesheet" href="style.css">
     <link rel="stylesheet" href="main.css">


<style>
    
.about-section {
    background: linear-gradient(to right, #f8f9fa, #ffffff);
}

.heading-line {
    width: 80px;
    height: 4px;
    background:#1DA69D;
    margin-top: 10px;
    border-radius: 5px;
}

.about-img img {
    transition: 0.4s ease;
}

.about-img:hover img {
    transform: scale(1.05);
}

.badge-exp {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background:#1DA69D;
    color: #fff;
    padding: 10px 20px;
    font-weight: 600;
    border-radius: 30px;
    font-size: 14px;
}

.btn-primary {
    background:#1DA69D;
    border: none;
    transition: 0.3s;
}

.btn-primary:hover {
    background:#1DA69D;
}
.section-padding-0-100 {
    padding: 120px 0;
}

.letter-spacing {
    letter-spacing: 3px;
}

.feature-box {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(5px);
    transition: 0.3s;
}

.feature-box:hover {
    background: rgba(255, 193, 7, 0.2);
    transform: translateY(-5px);
}
.sub-title {
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 3px;
    color:#1CC3B2;
}

.main-title {
    font-weight: 700;
    font-size: 36px;
    margin-top: 10px;
}

.title-line {
    width: 70px;
    height: 4px;
    background:#1CC3B2;
    margin-top: 15px;
    border-radius: 5px;
}

.about-text {
    color: #6c757d;
    line-height: 1.8;
}

.feature-item {
    font-size: 15px;
    margin-bottom: 12px;
    color: #333;
}

.feature-item i {
    color:#1CC3B2;
    margin-right: 8px;
}

.btn-gold {
    background:#1CC3B2;
    color: #fff;
    padding: 10px 25px;
    border-radius: 30px;
    transition: 0.3s;
}

.btn-gold:hover {
    background:#1CC3B2;
    color: #fff;
}

/* Image Layout */
.image-grid {
    position: relative;
}

.img-box {
    overflow: hidden;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transition: 0.4s;
}

.img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.4s;
}

.img-box:hover img {
    transform: scale(1.1);
}

.img-box.large {
    height: 420px;
}

.img-box.small {
    position: absolute;
    width: 48%;
    height: 200px;
}

.img-box.top {
    top: -20px;
    left: -20px;
}

.img-box.bottom {
    bottom: -20px;
    right: -20px;
}

/* Responsive Fix */
@media(max-width:991px){
    .img-box.small{
        position: static;
        width: 100%;
        margin-top:15px;
    }
}
.about-container {
    padding: 80px 0;
}

.about-text {
    font-size: 16px;
    line-height: 1.8;
    color: #6c757d;
}

.about-images-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.about-images-grid img {
    width: 100%;
    border-radius: 12px;
    object-fit: cover;
    transition: 0.4s ease;
}

.about-images-grid img:hover {
    transform: scale(1.05);
}

/* Make first image bigger */
.about-images-grid img:first-child {
    grid-column: span 2;
    height: 250px;
}
.custom-btn {
    background-color: #1CC3B2 !important;
    color: #fff !important;
    border: none;
}

.custom-btn:hover {
    background-color: #17a89a !important;
}

</style>
</head>

<body>


 <?php include 'header.php' ?>

     <div class="breadcrumb-area bg-img jarallax" style="background-image: url(img/bg-img/hotel8.jpeg);  overflow-x:hidden;">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcrumb-content text-center">
                        <h2 class="page-title">About Us</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a href="about.php">About Us</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End -->
<section class="about-section py-5" style="overflow-x:hidden;">
<div class="container">


    <div class="row align-items-center">

        <!-- Image -->
        <div class="col-lg-6 mb-4">
            <div class="about-img position-relative">
                <img src="img/bg-img/hotelf.jpeg" class="img-fluid rounded shadow-lg" alt="Hotel Image" style="height:70vh;">
                <div class="badge-exp shadow">
                    <i class="fa-solid fa-award me-2"></i>10+ Years Experience
                </div>
            </div>
        </div>

        <!-- Content -->
     <div class="col-lg-6">
    <h3 class="fw-bold mb-3"  data-aos="fade-left" style="color:#1DA69D; font-weight:500;">Welcome to Haweli Resort Roots – Where Tradition Meets Luxury</h3>

    <p class="text-muted"  data-aos="fade-left">
        Haweli Resort Roots is a perfect blend of royal heritage and modern comfort. 
        Inspired by traditional haveli architecture, our resort offers a peaceful escape 
        surrounded by nature, elegance, and warm hospitality.
    </p>

    <p class="text-muted" data-aos="fade-left">
      Whether you're planning a family vacation, destination wedding, corporate stay, or weekend getaway, Haweli Resort Roots offers a memorable experience with personalized service and premium amenities.
    </p>

    <!-- Features -->
    <div class="row mt-4" data-aos="fade-left">
        <div class="col-6">
            <p><i class="fa fa-check-circle text-success me-2"></i> Luxury Heritage Rooms</p>
            <p><i class="fa fa-check-circle text-success me-2"></i> Multi-Cuisine Restaurant</p>
            <p><i class="fa fa-check-circle text-success me-2"></i> 24/7 Room Service</p>
        </div>
        <div class="col-6">
            <p><i class="fa fa-check-circle text-success me-2"></i> Swimming Pool</p>
            <p><i class="fa fa-check-circle text-success me-2"></i> Wedding & Event Venue</p>
            <p><i class="fa fa-check-circle text-success me-2"></i> Free WiFi & Parking</p>
        </div>
    </div>

</div>


    </div>
</div>
</section>

<div class="roberto--video--area position-relative text-white section-padding-0-100"
     style="background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('img/bg-img/20.jpg') center/cover no-repeat; padding:120px 0; overflow-x:hidden;">

    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-8 text-center">

                <!-- Section Heading -->
                <div class="section-heading animate__animated animate__fadeInDown">
                    <h6 class="text-uppercase text-warning fw-bold letter-spacing">Royal Experience</h6>
                    <h2 class="fw-bold display-5 text-white">Discover Haweli Resort Roots</h2>
                    <p class="mt-3 text-light">
                        Step into a world of royal elegance and modern luxury. 
                        Our beautifully designed heritage rooms, lush green gardens, 
                        and premium hospitality promise an unforgettable stay.
                    </p>
                </div>

                <!-- Features Highlight -->
                <div class="row mt-4 animate__animated animate__fadeInUp animate__delay-1s" data-aos="fade-up">
                    <div class="col-md-4 mb-3">
                        <div class="feature-box p-3 rounded">
                            <i class="fa-solid fa-hotel fa-2x text-warning mb-2"></i>
                            <h6 class="text-white">Luxury Rooms</h6>
                            <p class="small" style="color:#FFC107;">Elegant interiors with heritage touch.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="feature-box p-3 rounded">
                            <i class="fa-solid fa-utensils fa-2x text-warning mb-2"></i>
                            <h6 class="text-white">Fine Dining</h6>
                            <p class="small"  style="color:#FFC107;">Authentic multi-cuisine experience.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="feature-box p-3 rounded">
                            <i class="fa-solid fa-spa fa-2x text-warning mb-2"></i>
                            <h6 class="text-white">Relax & Refresh</h6>
                            <p class="small"  style="color:#FFC107;">Pool, gardens & wellness spaces.</p>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>


<section class="roberto-project-area pt-5" style="overflow-x:hidden;">
    <!-- Section Heading -->
    <div class="section-heading text-center mb-50">
      
  <div class="col-12 text-center mb-5">
                <h2 class="section-title" style="color:#1CC3B2;">Our Gallery</h2>
                 <p>Discover the luxury and amenities of our hotel through our curated gallery</p>
            </div>
    <div class="projects-slides owl-carousel">

        <!-- Luxury Rooms -->
        <div class="single-project-slide bg-img" style="background-image: url(img/bg-img/hotelf.jpeg); height:450px;">
            <div class="project-content">
                <div class="text">
                    <h6>Luxury Stay</h6>
                    <h5>Deluxe Rooms</h5>
                </div>
            </div>
            <div class="hover-effects">
                <div class="text">
                    <h6>Luxury Stay</h6>
                    <h5>Deluxe Rooms</h5>
                    <p>Experience premium comfort with modern interiors and city view.</p>
                </div>
                <a href="#" class="btn project-btn">Book Now <i class="fa fa-long-arrow-right"></i></a>
            </div>
        </div>

        <!-- Restaurant -->
        <div class="single-project-slide bg-img" style="background-image: url(img/bg-img/hotel10.jpeg); height:450px;">
            <div class="project-content">
                <div class="text">
                    <h6>Fine Dining</h6>
                    <h5>Restaurant & Bar</h5>
                </div>
            </div>
            <div class="hover-effects">
                <div class="text">
                    <h6>Fine Dining</h6>
                    <h5>Restaurant & Bar</h5>
                    <p>Enjoy delicious multi-cuisine dishes prepared by expert chefs.</p>
                </div>
                <a href="#" class="btn project-btn">Explore Menu <i class="fa fa-long-arrow-right"></i></a>
            </div>
        </div>

        <!-- Swimming Pool -->
        <div class="single-project-slide bg-img" style="background-image: url(img/bg-img/new3.jpeg); height:450px;">
            <div class="project-content">
                <div class="text">
                    <h6>Relax & Refresh</h6>
                    <h5>Swimming Pool</h5>
                </div>
            </div>
            <div class="hover-effects">
                <div class="text">
                    <h6>Relax & Refresh</h6>
                    <h5>Swimming Pool</h5>
                    <p>Take a dip in our clean and spacious outdoor swimming pool.</p>
                </div>
                <a href="#" class="btn project-btn">View Details <i class="fa fa-long-arrow-right"></i></a>
            </div>
        </div>

        <!-- Conference Hall -->
        <div class="single-project-slide bg-img" style="background-image: url(img/bg-img/hotel8.jpeg); height:450px;">
            <div class="project-content">
                <div class="text">
                    <h6>Business Events</h6>
                    <h5>Conference Hall</h5>
                </div>
            </div>
            <div class="hover-effects">
                <div class="text">
                    <h6>Business Events</h6>
                    <h5>Conference Hall</h5>
                    <p>Perfect venue for meetings, seminars and corporate events.</p>
                </div>
                <a href="#" class="btn project-btn">Reserve Now <i class="fa fa-long-arrow-right"></i></a>
            </div>
        </div>
         <div class="single-project-slide bg-img" style="background-image: url(img/bg-img/newhotel4.jpg); height: 450px;">
    <div class="project-content">
        <div class="text">
            <h6>Heritage Hospitality</h6>
            <h5>Traditional Haweli</h5>
        </div>
    </div>
    <div class="hover-effects">
        <div class="text">
            <h6>Heritage Hospitality</h6>
            <h5>Traditional Haweli</h5>
            <p>Experience the charm of classic architecture with modern comforts in our beautifully restored Haweli.</p>
        </div>
        <a href="#" class="btn project-btn">Book Your Stay <i class="fa fa-long-arrow-right"></i></a>
    </div>
</div>
 <div class="single-project-slide bg-img" style="background-image: url(img/bg-img/hotelnew.jpg); height: 450px;">
    <div class="project-content">
        <div class="text">
            <h6>Warm Welcome</h6>
            <h5>Elegant Reception</h5>
        </div> 
        <!-- hotel reception image content -->
    </div>
    <div class="hover-effects">
        <div class="text">
            <h6>Warm Welcome</h6>
            <h5>Elegant Reception</h5>
            <p>Step into our beautifully designed reception area where hospitality meets elegance, ensuring a memorable first impression.</p>
        </div>
        <a href="#" class="btn project-btn">Reserve Your Stay <i class="fa fa-long-arrow-right"></i></a>
    </div>
</div>


    </div>
</section>



    <!-- Projects Area End -->

 
<section class="roberto-testimonials-area section-padding-100-0" style="overflow-x:hidden;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-md-6">
                <div class="testimonial-thumbnail owl-carousel mb-100">
                    <img src="img/bg-img/10.jpg" alt="Haweli Resort guest view 1">
                    <img src="img/bg-img/11.jpg" alt="Haweli Resort guest view 2">
                </div>
            </div>

            <div class="col-12 col-md-6">
                <!-- Section Heading -->
                <div class="section-heading">
                    <h6>Testimonials</h6>
                    <h2>Our Guests Love Haweli Resort</h2>
                </div>
                <!-- Testimonial Slide -->
                <div class="testimonial-slides owl-carousel mb-100">

                    <!-- Single Testimonial Slide -->
                    <div class="single-testimonial-slide">
                        <h5>“Our stay at Haweli Resort was unforgettable! The rooms were spacious, the food was exquisite, and the staff went above and beyond to make us feel at home.”</h5>
                        <div class="rating-title">
                            <div class="rating">
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                            </div>
                            <h6>Rohan Mehta <span>- Guest</span></h6>
                        </div>
                    </div>

                    <!-- Single Testimonial Slide -->
                    <div class="single-testimonial-slide">
                        <h5>“Absolutely loved the serene environment at Haweli Resort. Perfect getaway from city life with stunning views and impeccable service.”</h5>
                        <div class="rating-title">
                            <div class="rating">
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                            </div>
                            <h6>Anita Sharma <span>- Guest</span></h6>
                        </div>
                    </div>

                    <!-- Single Testimonial Slide -->
                    <div class="single-testimonial-slide">
                        <h5>“Haweli Resort made our family vacation truly special. The children loved the pool area, and we enjoyed the calm ambiance and delicious cuisine.”</h5>
                        <div class="rating-title">
                            <div class="rating">
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                            </div>
                            <h6>Vikram Singh <span>- Guest</span></h6>
                        </div>
                    </div>

                    <!-- Single Testimonial Slide -->
                    <div class="single-testimonial-slide">
                        <h5>“From the moment we arrived, the staff at Haweli Resort made us feel special. Exceptional hospitality, beautiful surroundings, and attention to detail everywhere!”</h5>
                        <div class="rating-title">
                            <div class="rating">
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                                <i class="icon_star"></i>
                            </div>
                            <h6>Priya Kapoor <span>- Guest</span></h6>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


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
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>
<script>
$(document).ready(function(){

    $('.projects-slides').owlCarousel({
        items: 3,                 // Desktop pe 3 visible
        loop: true,
        margin: 20,
        autoplay: true,
        autoplayTimeout: 1,       // No delay
        autoplayHoverPause: false,
        slideTransition: 'linear', 
        smartSpeed: 5000,         // Smooth slow movement (increase = slower)
        dots: false,
        nav: false,
        responsive:{
            0:{ items:1 },
            576:{ items:1 },
            768:{ items:2 },
            992:{ items:3 }
        }
    });

});
</script>

</body>

</html>