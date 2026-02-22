<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <!-- Title -->
    <title>Hotel Haweli Resort Roots </title>

    <!-- Favicon -->
    <link rel="icon" href="./img/core-img/logp.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="mai.css">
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
.single-welcome-slide {
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* Mobile Fix */
@media (max-width: 767px) {
    .single-welcome-slide {
        height: auto !important;
        min-height: 300px;
        background-size: contain;   /* 👈 Full image show karega */
        background-position: top center;
    }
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

@media (max-width: 767px) {
    .welcome-text h6,
    .roberto-btn,
    .welcome-text h2 {
        display: none !important;
    }
}
@media (max-width: 767px) {
    .hotel-search-form-area {
        padding-top: 50px !important;   /* kam padding */
        margin-top: 40px;               /* niche shift karega */
       
    }
}
@media (max-width: 767px) {
    .single-welcome-slide {
        height: 50vh !important;   /* height kam karega */
        min-height: 300px;         /* optional minimum height */
    }
}



    </style>

</head>

<body>

 <?php include 'header.php' ?>


    <!-- Welcome Area Start -->
    <section class="welcome-area" style="overflow-x:hidden;">
        <div class="welcome-slides owl-carousel">
            <!-- Single Welcome Slide -->
            <div class="single-welcome-slide bg-img  image-fluid" style="background-image: url(img/bg-img/hotelnew2.jpg); " data-img-url="img/bg-img/hotelnew2.jpg">
                <!-- Welcome Content -->
                <div class="welcome-content h-100">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <!-- Welcome Text -->
                            <div class="col-12">
                                 <div class="welcome-text text-center">
                                    
                                    <h2 data-animation="fadeInLeft" data-delay="500ms" style="font-size:54px;">Welcome To Haweli Resort Roots </h2>
                                   <a href="./ac.php" class="btn roberto-btn btn-2" data-animation="fadeInDown" data-delay="800ms">Discover Now</a>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Single Welcome Slide -->
            <div class="single-welcome-slide bg-img image-fluid" style="background-image: url(img/bg-img/newhotel.jpg);" data-img-url="img/bg-img/recp.jpg">
                <!-- Welcome Content -->
                <div class="welcome-content h-100">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <!-- Welcome Text -->
                            <div class="col-12">
                                <div class="welcome-text text-center">
                                   
                                    <h2  style="font-size:54px;">Welcome To Haweli Resort Roots </h2>
                                    <a href="./ac.php" class="btn roberto-btn btn-2" data-animation="fadeInDown" data-delay="800ms">Discover Now</a>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <div class="single-welcome-slide bg-img image-fluid" style="background-image: url(img/bg-img/newhotel4.jpg);" data-img-url="img/bg-img/recp.jpg">
                <!-- Welcome Content -->
                <div class="welcome-content h-100">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <!-- Welcome Text -->
                            <div class="col-12">
                                 <div class="welcome-text text-center">
                                  
                                    <h2  style="font-size:54px;">Welcome To Haweli Resort Roots </h2>
                                    <a href="./ac.php" class="btn roberto-btn btn-2" data-animation="fadeInDown" data-delay="800ms">Discover Now</a>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Single Welcome Slide -->
            <div class="single-welcome-slide bg-img image-fluid " style="background-image: url(img/bg-img/newhotel2.jpg);" data-img-url="img/bg-img/stair.jpg">
                <!-- Welcome Content -->
                <div class="welcome-content h-100">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <!-- Welcome Text -->
                            <div class="col-12">
                                 <div class="welcome-text text-center">
                                    
                                    <h2  style="font-size:54px;">Welcome To Haweli Resort Roots </h2>
                                   <a href="./ac.php" class="btn roberto-btn btn-2" data-animation="fadeInDown" data-delay="800ms">Discover Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="single-welcome-slide bg-img image-fluid" style="background-image: url(img/bg-img/recp2.jpg);" data-img-url="img/bg-img/recp2.jpg">
                <!-- Welcome Content -->
                <div class="welcome-content h-100">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <!-- Welcome Text -->
                             <div class="col-12">
                                <div class="welcome-text text-center">
                                   
                                    <h2  style="font-size:54px;">Welcome To Haweli Resort Roots </h2>
<a href="./ac.php" class="btn roberto-btn btn-2" data-animation="fadeInDown" data-delay="800ms">Discover Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="single-welcome-slide bg-img image-fluid" style="background-image: url(img/bg-img/recp3.jpg);" data-img-url="img/bg-img/recp3.jpg">
                <!-- Welcome Content -->
                <div class="welcome-content h-100">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            
                         <div class="col-12">
                                <div class="welcome-text text-center">
                                
                                    <h2  style="font-size:54px;">Welcome To Haweli Resort Roots </h2>
                                    <a href="./ac.php" class="btn roberto-btn btn-2" data-animation="fadeInDown" data-delay="800ms">Discover Now</a>
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Welcome Area End -->

    <!-- About Us Area Start -->
    <section class="roberto-about-area section-padding-100-0" >
        <!-- Hotel Search Form Area -->
        <div class="hotel-search-form-area" style="padding-top:70px;">
            <div class="container-fluid">
                <div class="hotel-search-form">
                    <form action="#" method="post">
                        <div class="row justify-content-between align-items-end">
                            <div class="col-6 col-md-2 col-lg-3">
                                <label for="checkIn">Check In</label>
                                <input type="date" class="form-control" id="checkIn" name="checkin-date">
                            </div>
                            <div class="col-6 col-md-2 col-lg-3">
                                <label for="checkOut">Check Out</label>
                                <input type="date" class="form-control" id="checkOut" name="checkout-date">
                            </div>
                            <div class="col-4 col-md-1">
                                <label for="room">Room</label>
                                <select name="room" id="room" class="form-control">
                                    <option value="01">01</option>
                                    <option value="02">02</option>
                                    <option value="03">03</option>
                                    <option value="04">04</option>
                                    <option value="05">05</option>
                                    <option value="06">06</option>
                                </select>
                            </div>
                            <div class="col-4 col-md-1">
                                <label for="adults">Adult</label>
                                <select name="adults" id="adults" class="form-control">
                                    <option value="01">01</option>
                                    <option value="02">02</option>
                                    <option value="03">03</option>
                                    <option value="04">04</option>
                                    <option value="05">05</option>
                                    <option value="06">06</option>
                                </select>
                            </div>
                            <div class="col-4 col-md-2 col-lg-1">
                                <label for="children">Children</label>
                                <select name="children" id="children" class="form-control">
                                    <option value="01">01</option>
                                    <option value="02">02</option>
                                    <option value="03">03</option>
                                    <option value="04">04</option>
                                    <option value="05">05</option>
                                    <option value="06">06</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <button type="submit" class="form-control btn roberto-btn w-100">Check Availability</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="container mt-100">
            <div class="row align-items-center">
              <div class="col-12 col-lg-6">
    <!-- Section Heading -->
    <div class="section-heading wow fadeInUp" data-wow-delay="100ms" style=" margin-bottom:30px;">
        <h6>About Us</h6>
        <h2>Welcome to <br>Haweli Resort Roots </h2>
    </div>

    <div class="about-us-content  " >
        <h5 class="wow fadeInUp" data-wow-delay="300ms">
           Welcome to Haweli Resort Roots, where tradition meets tranquility. 
            Set in a serene natural setting, our resort blends elegant heritage 
            architecture with modern comforts to create a truly relaxing and 
            luxurious experience. Whether for a vacation, romantic getaway, 
            business trip, or special celebration, we offer the perfect setting 
            for every occasion.
        </h5>

        <!-- Read More Button -->
       <a href="about.php" 
   class="btn wow fadeInUp" 
   data-wow-delay="500ms"
   style="background-color:#1CC3B2; color:#fff; border:none;">
    Read More
</a>

    </div>
</div>


                <div class="col-12 col-lg-6" style=" overflow-x:hidden;">
                    <div class="about-us-thumbnail mb-100 wow " data-wow-delay="700ms">
                        <div class="row no-gutters">
                            <div class="col-6">
                          <image src="img/bg-img/hotel12.png" style="height:70vh; max-width:100vw;"
>                          
                      
                        </div>
                 
                    </div>
               
                </div>
            </div>
        </div>
    </section>
    <!-- About Us Area End -->


    <!-- Our Room Area Start -->
 <section class="roberto-rooms-area" style="padding-top:40px; overflow-x:hidden;">
    <div class="container">
        <!-- Section Header -->
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title" style="color:#1CC3B2;">Our Rooms</h2>
                <p>Discover our premium rooms designed for comfort, luxury, and a perfect stay.</p>
            </div>
        </div>
    </div>

    <div class="rooms-slides owl-carousel">

        <!-- Single Room Slide -->
        <div class="single-room-slide d-flex align-items-center">

            <!-- Thumbnail -->
            <div class="room-thumbnail h-100 bg-img"
                 style="background-image: url(img/bg-img/hotelnew.jpg);">
            </div>

            <!-- Content -->
            <div class="room-content">

                <h2>AC Rooms</h2>

                <!-- Room Features -->
                <ul class="room-feature">
                    <li>
                        <span><i class="fa fa-check"></i> Capacity</span>
                        <span>: Max person 5</span>
                    </li>
                    <li>
                        <span><i class="fa fa-check"></i> Bed</span>
                        <span>: King Beds</span>
                    </li>
                    <li>
                        <span><i class="fa fa-check"></i> Services</span>
                        <span>: Wifi, Television, Bathroom</span>
                    </li>
                </ul>

               <div class="border rounded p-3 mb-4 bg-light mx-auto" 
     style="max-width: 560px;">

    <h4 class="text-center mb-3">Rate Offered</h4>

    <div class="d-flex justify-content-between">
        <span>Room Rent (Double - EPAI)</span>
        <strong>₹ 2500</strong>
    </div>

    <div class="d-flex justify-content-between">
        <span>Extra Bed / Person</span>
        <strong>₹ 1000</strong>
    </div>

    <div class="d-flex justify-content-between">
        <span>Kitchen & Dining (Per Day)</span>
        <strong>₹ 2500</strong>
    </div>

</div>


                <!-- Button -->
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a href="tel:9927131002" class="btn roberto-btn mt-30">
                        Book Now
                    </a>
                </div>
                <br>
               <h6 class="text-white"><i class="fas fa-map-marker-alt text-white"></i> Hari Ki Pauri - 2.5 Km</h6>

            </div>
        </div>
         <div class="single-room-slide d-flex align-items-center">
          
            <div class="room-thumbnail h-100 bg-img" style="background-image: url(img/bg-img/hotel9.jpeg);"></div>

        
            <div class="room-content">
               <div class="room-content p-3" style="flex:1; ">

        <!-- Header -->
        <h3 class="mb-3" style="color:white; font-weight:bold;">B2B Rates</h3>

        <!-- Rates List -->
        <ul style="list-style:none; padding:0; margin:0 0 15px 0;">
            <li style="margin-bottom:8px;"  class="text-white"><strong class="text-white">Room Rent on Double:</strong> ₹3700.00 (MAPAI Basis)</li>
            <li style="margin-bottom:8px;"  class="text-white"><strong  class="text-white">Extra Bed / Person:</strong> ₹1400.00 (MAPAI)</li>
            <li style="margin-bottom:8px;"  class="text-white"><strong  class="text-white">Room Rent on Double:</strong> ₹3100.00 (CPAI Basis)</li>
            <li  class="text-white"> <strong  class="text-white">Room Rent on Double:</strong> ₹2800.00 (EPAI Basis)</li>
        </ul>

      <h6 class="text-white"><i class="fas fa-map-marker-alt text-white"></i> Hari Ki Pauri - 2.5 Km</h6>

    </div>
            
        </div>
    </div> 

    </div>
    
    
</section>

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
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 smb-4 d-flex">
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

    <!-- Projects Area Start -->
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

<div class="video-section">
    <div class="container">
        
        <!-- Section Heading -->
        <div class="section-heading text-center">
            <h5>Experience Luxury</h5>
            <h2>Discover Our Resort Moments</h2>
            <div class="heading-line"></div>
        </div>

        <div class="row g-4 pt-4">
            
            <div class="col-lg-6 col-md-6 col-12">
                <div class="video-card">
                    <video controls>
                        <source src="img/bg-img/video 1.mp4" type="video/mp4">
                    </video>
                    <div class="video-overlay">
                        <h4>Resort View</h4>
                    </div>
                </div>
            </div>
<br>
            <div class="col-lg-6 col-md-6 col-12 ">
                <div class="video-card">
                    <video controls>
                        <source src="img/bg-img/video2.mp4" type="video/mp4">
                    </video>
                    <div class="video-overlay">
                        <h4>Luxury Rooms</h4>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>




    <!-- Call To Action Area Start -->
    <!-- <section class="roberto-cta-area" style="padding-bottom:90px;">
        <div class="container">
            <div class="cta-content bg-img bg-overlay jarallax" style="background-image: url(img/bg-img/1.jpg);">
                <div class="row align-items-center">
                    <div class="col-12 col-md-7">
                        <div class="cta-text mb-50">
                            <h2>Contact us now!</h2>
                            <h6>Contact 9927131002 to book directly or for advice</h6>
                        </div>
                    </div>
                    <div class="col-12 col-md-5 text-right">
                        <a href="#" class="btn roberto-btn mb-50">Contact Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- Call To Action Area End -->

    <!-- Partner Area Start -->
  
    <!-- Partner Area End -->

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