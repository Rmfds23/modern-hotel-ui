<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title>Hotel Haweli Resort Roots</title>
    <!-- Favicon -->
    <link rel="icon" href="./img/core-img/logp.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="ac.css">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f8f9fa;
}

/* Hero Section */
.hero {
    background: url('https://images.unsplash.com/photo-1501117716987-c8e1ecb21032?q=80&w=1400') center/cover no-repeat;
    height: 55vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-align: center;
}

.hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
}

.hero-content {
    position: relative;
    z-index: 1;
}

/* Booking Card */
.booking-card {
    margin-top: -80px;
    border-radius: 20px;
    border: none;
    max-width: 1100px;
    margin-left: auto;
    margin-right: auto;
}

/* Form Labels */
.form-label {
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 6px;
}

/* Inputs */
.form-control,
.form-select {
    height: 48px;
    border-radius: 10px;
    box-shadow: none;
    border: 1px solid #dee2e6;
}

.form-control:focus,
.form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.2);
}

/* Button */
.btn-book {
    background-color: #0d6efd;
    border-radius: 50px;
    padding: 12px 40px;
    font-weight: 500;
    transition: 0.3s ease;
}

.btn-book:hover {
    background-color: #0b5ed7;
    transform: translateY(-2px);
}

/* Mobile Fix */
@media (max-width: 768px) {
    .booking-card {
        margin-top: -40px;
        padding: 20px;
    }

    .hero {
        height: 45vh;
    }
}

/* Fix Select Dropdown Styling */
.custom-select {
    height: 48px;
    border-radius: 12px;
  
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-color: #fff;
    background-image: url("data:image/svg+xml;utf8,<svg fill='%23666' height='20' viewBox='0 0 20 20' width='20' xmlns='http://www.w3.org/2000/svg'><path d='M5.516 7.548L10 12.032l4.484-4.484 1.032 1.032L10 14.097 4.484 8.58z'/></svg>");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 18px;
    cursor: pointer;
}

.custom-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.2);
}
.custom-select1 {
    height: 48px;
    border-radius: 12px;
  
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-color: #fff;
    background-image: url("data:image/svg+xml;utf8,<svg fill='%23666' height='20' viewBox='0 0 20 20' width='20' xmlns='http://www.w3.org/2000/svg'><path d='M5.516 7.548L10 12.032l4.484-4.484 1.032 1.032L10 14.097 4.484 8.58z'/></svg>");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 18px;
    cursor: pointer;
}

.custom-select1:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.2);
}

/* Mobile Responsive */
@media (max-width: 576px) {
    .custom-select,
    .custom-select1 {
        height: 44px;
        font-size: 14px;
        padding-right:180px;
        background-position: right 10px center;
        background-size: 16px;
    }
}
/* Mobile Responsive */
@media (max-width: 576px) {
    .custom-select{
        height: 44px;
        font-size: 14px;
        padding-right:180px;
        background-position: right 10px center;
        background-size: 16px;
    }
}
    </style>
</head>

<body>


 <?php include 'header.php' ?>

   

    
<!-- Hero Section -->
<section class="hero" style="background-image: url(img/bg-img/hotel8.jpeg); overflow-x:hidden;">
    <div class="hero-content">
        <h1 class="display-5 fw-bold text-white">Book Your Stay</h1>
        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                               <li class="breadcrumb-item active" aria-current="page"><a href="booknow.php">Book now</a></li>
                            </ol>
                        </nav>
    </div>
</section>

<!-- Booking Form -->
<div class="container position-relative" style="min-height:80vh; ">
    <div class="card booking-card shadow-lg p-4">
        <h4 class="mb-4 text-center">Reservation Details</h4>

        <form>
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="form-label">Check-in</label>
                    <input type="date" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Check-out</label>
                    <input type="date" class="form-control" required>
                </div>

              <div class="col-md-3">
    <label class="form-label">Guests</label>
    <div class="position-relative" >
        <select class="form-select custom-select"  style="  padding-right: 150px;">
            <option value="1">1 Guest</option>
            <option value="2">2 Guests</option>
            <option value="3">3 Guests</option>
            <option value="4">4+ Guests</option>
        </select>
    </div>
</div>
        <div class="col-md-3">
    <label class="form-label">Room Type</label>
    <div class="position-relative">
       <select class="form-select custom-select " style="padding-right:80px;" >
                        <option>Standard Room</option>
                        <option>Deluxe Room</option>
                        <option>Suite</option>
                    </select>
    </div>
</div>


                
                <div class="col-12 text-center mt-4">
                    <button type="submit" class="btn btn-book text-white">
                        Book Now
                    </button>
                </div>

            </div>
        </form>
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