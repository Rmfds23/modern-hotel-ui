
<style>
.footer-social {
    margin-top: 15px;
    display: flex;
    gap: 15px;
}

.footer-social a {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 40px;
    height: 40px;
    background: #333;
    color: #fff;
    border-radius: 50%;
    transition: all 0.3s ease;
    font-size: 18px;
}

.footer-social a:hover {
    background: #007bff;
    color: #fff;
}

@media (max-width: 576px) {
    .footer-social {
        justify-content: flex-start;
        gap: 10px;
    }
}
/* Floating Buttons Container */
.floating-buttons {
    position: fixed;
    left: 20px;   /* 👈 change here */
    bottom: 25px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    z-index: 9999;
}

/* Common Button Style */
.float-btn {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.25);
    transition: all 0.3s ease;
    text-decoration: none;
}

/* WhatsApp */
.float-btn.whatsapp {
    background: #25D366;
}

/* Call Button */
.float-btn.call {
    background: #1CC397;
}

/* Hover Effect */
.float-btn:hover {
    transform: translateY(-4px);
    opacity: 0.9;
}

/* Mobile Adjustment */
@media (max-width: 576px) {
    .floating-buttons {
        left: 15px;   /* 👈 mobile left */
        bottom: 20px;
    }

    .float-btn {
        width: 45px;
        height: 45px;
        font-size: 20px;
    }
}

</style>
    <footer class="footer-area " style="padding-top:50px;">
        <!-- Main Footer Area -->
        <div class="main-footer-area">
            <div class="container">
                <div class="row align-items-baseline justify-content-between">
                    <!-- Single Footer Widget Area -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="single-footer-widget mb-80">
                            <!-- Footer Logo -->
                            <a href="#" class="footer-logo"><img src="img/core-img/logp.png"  style="max-height:100px;" alt="Haweli Resort Roots"></a>
<p>Welcome to Haweli Resort Roots, where tradition meets comfort amidst lush, peaceful surroundings.</p>
                            <!-- <h4>+12 345-678-9999</h4>
                            <span>Info.colorlib@gmail.com</span>
                            <span>856 Cordia Extension Apt. 356, Lake Deangeloburgh, South Africa</span> -->
                        </div>
                    </div>

                    <!-- Single Footer Widget Area -->
                  <div class="col-12 col-sm-6 col-lg-3">
    <div class="single-footer-widget mb-80">
        
        <!-- Widget Title -->
        <h5 class="widget-title mb-4">Address</h5>

        <!-- Phone -->
        <div class="mb-3">
            <i class="fas fa-phone-alt me-2" style="color:#1CC397;"></i>
            <a href="tel:9927131002" class="text-decoration-none" style="color:white; font-size:20px; font-weight:600;">
                9927131002
            </a>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <i class="fas fa-envelope me-2" style="color:#1CC397;"></i>
            <a href="mailto:info@hotelhaweliresortroots.com" class="text-decoration-none text-light" style="font-size:13px;">
                info@hotelhaweliresortroots.com
            </a>
        </div>

        <!-- Address -->
        <div class="mb-3 text-light">
            <i class="fas fa-map-marker-alt me-2" style="color:#1CC397;"></i>
            Sharda Puram Colony, Near Rasoi Dhaba Bhupatwala,<br>
            Rishikesh Road, Haridwar 249410, Uttarakhand
        </div>

    </div>
</div>



                    <!-- Single Footer Widget Area -->
                    <div class="col-12 col-sm-4 col-lg-2">
                        <div class="single-footer-widget mb-80">
                            <!-- Widget Title -->
                            <h5 class="widget-title">Links</h5>

                            <!-- Footer Nav -->
                            <ul class="footer-nav" >
                                <li><a href="./index.php" style="color:white;" > Home</a></li>
                                <li><a href="./about.php" style="color:white;"> About Us</a></li>
                                <li><a href="./ac.php" style="color:white;"> Our Rooms</a></li>
                                <li><a href="./facility.php" style="color:white;"> Facility</a></li>
                                 <li><a href="./media.php" style="color:white;"> Media</a></li>
                                  <li><a href="./contactus.php" style="color:white;"> Contact Us</a></li>
                                   <li><a href="./term&condition.php" style="color:white;"> Term & Conditions</a></li>
                            </ul>
                        </div>
                    </div>

      <div class="col-12 col-sm-8 col-lg-4">
    <div class="single-footer-widget mb-80">
        <!-- Widget Title -->
        <h5 class="widget-title">Follow Us</h5>

        <!-- Social Icons -->
        <div class="footer-social mt-3">
            <a href="https://www.facebook.com/" target="_blank" class="social-icon"><i class="fa fa-facebook"></i></a>
            <a href="https://www.instagram.com/" target="_blank" class="social-icon"><i class="fa fa-instagram"></i></a>
            <a href="https://twitter.com/" target="_blank" class="social-icon"><i class="fa fa-twitter"></i></a>
        </div>
    </div>
</div>




                </div>
            </div>
        </div>

        <!-- Copywrite Area -->
        <div class="container">
            <div class="copywrite-content">
                <div class="row align-items-center">
                    <div class="col-12 col-md-8 ">
                        <!-- Copywrite Text -->
                        <div class="copywrite-text">
                            <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Haweli Resort Roots © 2026. All rights reserved.</a>
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
                        </div>
                    </div>
                 
                </div>
            </div>
        </div>
        <!-- Floating Buttons -->
<div class="floating-buttons">

    <!-- WhatsApp -->
    <a href="https://wa.me/+919927131002" target="_blank" class="float-btn whatsapp">
        <i class="fa fa-whatsapp"></i>
    </a>

    <!-- Call / Book Now -->
    <a href="tel:+919927131002" class="float-btn call">
        <i class="fa fa-phone"></i>
    </a>

</div>

    </footer>
    <!-- Footer Area End -->