<?php
function renderHeader()
{
?>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <!-- Font Awesome CDN (For icons) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Header -->

        <style>
			/* --------------------- TOP HEADER ---------------------- */
.top-header-bar {
    position: sticky;
    top: 0;
    z-index: 10000;
    background-color: #000;
    color: #fff;
    font-size: 14px;
    padding: 6px 20px;
    width: 100%;
}

.container-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.top-left span {
    margin-right: 20px;
}

.top-left i, .top-right i {
    margin-right: 5px;
	color:#ff970d;
}

/* --------------------- MAIN HEADER ---------------------- */
.main-header {
    background-color: #fff;
    border-bottom: 1px solid #eee;
    box-shadow: 0 1px 5px rgba(0, 0, 0, 0.08);
    position: sticky;
    top: 34px; /* height of top bar */
    z-index: 9999;
}

.header-container {
    display: flex;
    justify-content: start;
    align-items: center;
    padding: 5px 20px;
    flex-wrap: wrap;
}

.logo2 a {
    font-size: 40px;
  font-weight: 700;

  font-family: 'Lobster', cursive;

  font-style: normal;
  color: rgb(10, 40, 74);
    text-decoration: none;
}

.nav-menu ul {
    display: flex;
    list-style: none;
    padding: 0;
    margin-left:6rem;
}

.nav-menu ul li {
    margin: 0 10px;
}

.nav-menu ul li a {
    font-weight: 500;
  padding: 33px 10px;
  
  color: #081E2A;
  font-size: 18px;
  text-transform: capitalize;
  font-family: "Bitter", serif;
  
}

.nav-menu ul li a:hover {
   color: #ff970d;
    border-radius: 5px;
}

.header-phone {
    font-size: 14px;
    color: #d40058;
    font-weight: bold;
    display: flex;
    align-items: center;
}

.header-phone i {
    margin-right: 5px;
}

/* Hamburger */
.hamburger {
    display: none;
    font-size: 22px;
    cursor: pointer;
}

/* --------------------- RESPONSIVE ---------------------- */
@media screen and (max-width: 768px) {
    .nav-menu {
        display: none;
        width: 100%;
    }

    .nav-menu.show {
        display: block;
    }

    .nav-menu ul {
        flex-direction: column;
    }

    .nav-menu ul li {
        margin: 10px 0;
    }

    .hamburger {
        display: block;
        color: #333;
    }

    .header-phone {
        margin-top: 10px;
    }

    .header-container {
        flex-direction: column;
        align-items: flex-start;
    }

    .top-header-bar {
        font-size: 13px;
        padding: 6px 15px;
    }

    .container-top {
        flex-direction: column;
        align-items: flex-start;
    }

    .top-left{
        margin: 3px 0;
    }
	.top-left span {
  margin-right: 2px;
}
	.top-right{
		display:none;
	}
}
@media screen and (max-width: 768px) {
    .logo2 a {
        font-size: 20px; /* Hotel name chhota */
    }

    .header-container {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }

    .hamburger {
        display: block;
        font-size: 24px;
        color: #333;
    }

    .nav-menu {
        display: none;
        width: 100%;
    }

    .nav-menu.show {
        display: block;
    }

    .nav-menu ul {
        flex-direction: column;
    }

    .nav-menu ul li {
        margin: 10px 0;
    }
}
.hamburger i {
    color:#0a284a !important;
}
html, body {
    overflow-x: hidden;
}
@media screen and (max-width: 1080px) {
    .logo2 a {
        font-size: 18px; /* Hotel name chhota */
    }

    .header-container {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }

    .hamburger {
        display: block;
        font-size: 24px;
        color: #333;
    }

    .nav-menu {
        display: none;
        width: 100%;
    }

    .nav-menu.show {
        display: block;
    }

    .nav-menu ul {
        flex-direction: column;
    }

    .nav-menu ul li {
        margin: 10px 0;
    }
	.top-right2{
		font-size:9px;;
	}
}

		</style>




					   

				<!-- Top Header Bar Start -->
				<div class="top-header-bar">
				  <div class="container-top">
					<div class="top-left">
					  <span><i class="fa fa-phone"></i> +91 9794725005</span>
					  <span><i class="fa fa-envelope"></i> sumangalahotel@gmail.com</span>
					  <span class="top-right"><i class="fa fa-clock"></i> Mon - Sun : 24x7</span>
					</div>
					<div class="top-right top-right2">
					  <span>Book your stay with us, and you’ll be happy to come back</span>
					</div>
				  </div>
				</div>
				<!-- Top Header Bar End -->

				<!-- Main Header Start -->
				<header class="main-header">
				  <div class="header-container">
					<div class="logo2">
					  <a href="index.php">Sumangala Stay and Restaurant</a>
					</div>

					<div class="hamburger" onclick="document.querySelector('.nav-menu').classList.toggle('show');">
					  <i class="fa fa-bars"></i>
					</div>
					<nav class="nav-menu">
					<ul>
					  <li><a href="index.php">Home</a></li>
					  <li><a href="about.php">About us</a></li>
					  <li><a href="rooms.php">Rooms</a></li>
					  <li><a href="gallery.php">Gallery</a></li>
					  <li><a href="tourist.php">Tourist Destination</a></li>
					  <li><a href="contact.php">Contact</a></li>
					</ul>
				  </nav>
				  </div>

				  
				</header>

				<!-- Main Header End -->
				<script>
				window.addEventListener("scroll", function () {
				  const header = document.querySelector(".main-header");
				  if (window.scrollY > 100) {
					header.style.position = "fixed";
					header.style.top = "0";
					header.style.width = "100%";
					header.style.boxShadow = "0 2px 10px rgba(0,0,0,0.1)";
				  } else {
					header.style.position = "sticky";
					header.style.top = "34px"; // as per your original CSS
					header.style.boxShadow = "0 1px 5px rgba(0, 0, 0, 0.08)";
				  }
				});
				     const hamburger = document.querySelector(".hamburger");
				  const navMenu = document.querySelector(".nav-menu");

				  hamburger.addEventListener("click", () => {
					navMenu.classList.toggle("show");
				  });
				</script>

    <!-- Menu -->

 
<style>
/* Updated Mobile Menu Styles */
.menu {
    position: fixed;
    top: 0;
    right: -300px;
    width: 300px;
    height: 50vh;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 1000;
    box-shadow: -5px 0 15px rgba(0,0,0,0.1);
    transition: right 0.4s ease;
    padding: 20px;
    overflow-y: auto;
}

.menu.active {
    right: 0;
}

.menu_overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s ease;
}

.menu_overlay.active {
    opacity: 1;
    visibility: visible;
}

/* New Close Button Styles - Clear and Visible */
.menu_close {
    position: absolute;
    top: 5rem;
    right: 25px;
    cursor: pointer;
    z-index: 1001;
    width: 30px;
    height: 30px;
    border: none;
    background: none;
    padding: 0;
	color:black
}

.menu_close::before, 
.menu_close::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 2px;
    background-color: #333;
    transform-origin: center;
}

.menu_close::before {
    transform: translate(-50%, -50%) rotate(45deg);
}

.menu_close::after {
    transform: translate(-50%, -50%) rotate(-45deg);
}

.menu_close:hover::before, 
.menu_close:hover::after {
    background-color: #ff6b6b;
}

/* Rest of the styles */
.menu_nav ul {
    list-style: none;
    padding: 0;
    margin: 60px 0 0 0; /* Increased top margin for close button */
}

.menu_nav ul li {
    margin-bottom: 20px;
}

.menu_nav ul li a {
    color: #333;
    text-decoration: none;
    font-size: 18px;
    font-weight: 500;
    transition: color 0.3s;
    display: block;
    padding: 5px 0;
}

.menu_nav ul li a:hover {
    color: #ff970d;
}

.menu_extra {
    margin-top: 40px;
}

.menu_book a {
    display: inline-block;
    background: #ff6b6b;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    margin-bottom: 20px;
}

.menu_phone {
    margin-top: 20px;
}

.menu_phone img {
    width: 20px;
    margin-right: 10px;
}

.menu_phone span {
    color: #333;
    font-size: 16px;
}

@media (min-width: 992px) {
    .menu {
        display: none;
    }
    .menu_overlay {
        display: none;
    }
}
@media only screen and (max-width: 767px) {
  .menu_book {
    display:none;
  }
}
.menu_content {
  padding-right: 30px;
  padding-top: 10px;
}

</style>

<!-- Overlay -->
<div class="menu_overlay"></div>

<!-- Menu -->
<div class="menu trans_400 d-flex flex-column align-items-end justify-content-start">
  
    <div class="menu_content">
        <nav class="menu_nav text-right">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About us</a></li>
                <li><a href="rooms.php">Rooms</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="tourist.php">Tourist Destination</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </div>
    <div class="menu_extra">
        <div class="menu_book text-right"><a href="#">Book online</a></div>
        <div class="menu_phone d-flex flex-row align-items-center justify-content-center">
            <img src="images/phone-2.png" alt="">
            <span>+91 9794725005</span>
        </div>
    </div>
</div>

<script>
// Toggle menu function
function toggleMenu() {
    document.querySelector('.menu').classList.toggle('active');
    document.querySelector('.menu_overlay').classList.toggle('active');
    
    if(document.querySelector('.menu').classList.contains('active')) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = 'auto';
    }
}

// Close menu when clicking close button
document.querySelector('.menu_close').addEventListener('click', function(e) {
    e.stopPropagation();
    toggleMenu();
});

// Close menu when clicking overlay
document.querySelector('.menu_overlay').addEventListener('click', function(e) {
    if(e.target === this) {
        toggleMenu();
    }
});

// Add this to your hamburger menu click event
// document.querySelector('.hamburger-menu').addEventListener('click', toggleMenu);
</script>

    <?php
}
?>






<style>
    .footer{
        background-color: black;
        color: white;
    }
</style>

<!-- footer starts from here -->

<?php
function renderFooter()
{
?>
<!-- Footer -->
<style>
.footer {
  background-color:#363a4b;
  color: white;
  font-family: 'Poppins', sans-serif;
  margin-top: 30px;
  border-radius:10px;
}
.footer-main {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-around;
  padding: 30px 20px;
}
.footer-column {
  flex: 1;
  min-width: 220px;
  margin: 10px;
}
.footer-column h4 {
  font-size: 18px;
  margin-bottom: 15px;
  font-weight: 600;
}
.footer-column ul {
  list-style: none;
  padding: 0;
}
.footer-column ul li {
  margin-bottom: 10px;
}
.footer-column ul li a {
  text-decoration: none;
  color: white;
}
.footer-column ul li a:hover {
  color: #0b1a2a;
}
.footer-map {
  flex: 1;
  min-width: 300px;
  margin: 10px;
}
.footer-column p {
  font-size: 14px;
  margin-bottom: 8px;
}
.footer-column i {
  margin-right: 8px;
}
.social-icons a {
  margin-right: 10px;
  color: white;
  font-size: 18px;
}
.social-icons a:hover {
  color: #0b1a2a;
}
.footer-bottom {
  text-align: center;
  padding: 5px 10px;
  background-color: black;
  position: relative;
}
.footer-bottom p {
  margin: 0;
  font-size: 14px;
}
.scroll-top {
  position: absolute;
  right: 15px;
  top: 10px;
  color: black;
  background: white;
  border-radius: 50%;
  padding: 10px;
  text-decoration: none;
}
.scroll-top:hover {
  background: #0b1a2a;
  color: white;
}
a {
  text-decoration: none;
  border-bottom: none;
}
@media screen and (min-width: 1024px) {
  .footer-bottom {
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
  }
}
#title-nav {
  font-size: 35px;
  font-weight: 700;
  font-family: "Oleo Script", serif;
  font-style: normal;
}
@media (max-width: 480px) {
  #title-nav {
    font-size: 22px;
  }
}
@media (max-width: 576px) {
  .footer-link {
    flex-direction: column;
    gap: 4px;
  }
  .footer-logo {
    height: 18px;
    width: 24px;
  }
  .copy-right {
    font-size: 13px;
    padding: 0 10px;
  }
  .footer .container-fluid .row > div {
    text-align: center;
  }
  .footer iframe {
    width: 100% !important;
    height: 200px;
  }
  .footer-column h4 {
    font-size: 16px;
    margin-top: 20px;
  }
  .footer-column ul li {
    font-size: 14px;
  }
  .footer-column p {
    font-size: 13px;
  }
  .social-icons a {
    font-size: 16px;
    margin: 5px;
  }
  .menu{
	  margin-left:90px;
	  padding:30px;
  }
}
.text-dark {
  
  color: white!important;
  font-family: "Bitter", serif;
  font-size: 18px;
  font-weight: 600;
  text-shadow: 4px 4px 10px white;
  -webkit-transition: all 500ms ease;
  transition: all 500ms ease;
}
@media (max-width: 576px){
	.menu{
		padding:8px;
	}
}
</style>

<footer>
  <div class="container-fluid footer pt-0 mt-2 wow fadeIn" data-wow-delay="0.1s" style="background-color:#363a4b; color:white;">
    <div class="container-fluid py-3">
      <div class="row g-4">
        <div class="col-lg-5 col-md-6">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3562.6391180034025!2d82.1980599748896!3d26.75589006681337!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399a090070a5ee79%3A0xee0072bc1bbd35b6!2sSumangala%20Hotel%20%26%20Restaurant!5e0!3m2!1sen!2sin!4v1748777254002!5m2!1sen!2sin"
            width="90%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="col-lg-2 col-md-6">
          <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4 text-dark">Details</h4>
          <a class="btn btn-link" href="about.php" style="color:white;">About Us</a><br>
          <a class="btn btn-link" href="contact.php" style="color:white;">Contact Us</a><br>
          <a class="btn btn-link" href="rooms.php" style="color:white;">Rooms</a><br>
          <a class="btn btn-link" href="toursit.php" style="color:white;">Tourist Destination</a>
        </div>
        <div class="col-lg-3 col-md-6">
          <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4 text-dark">Contact</h4>
          <p class="mb-2" style="color:white;"><i class="fa fa-map-marker-alt me-3"></i>Kushmaha In Front Of CMO Office,<br> Darshan Nagar Medical College, <br> Ayodhya 224123</p>
          <p class="mb-2" style="color:white;"><i class="fa fa-phone-alt me-3"></i> +91 9794725005</p>
          <p class="mb-2" style="color:white;"><i class="fa fa-envelope me-3"></i> sumangalahotel@gmail.com</p>
        </div>
        <div class="col-lg-2 col-md-6">
          <h4 class="section-title ff-secondary text-start text-primary fw-normal text-dark">Social Media</h4>
          <div class="d-flex pt-1 mb-0 g-1">
            <a class="btn btn-outline-light btn-social" href="https://www.facebook.com/people/Tipsy-Town/61556188745571/?sfnsn=wiwspmo&amp;mibextid=RUbZ1f"><i class="fab fa-facebook-f"></i></a>
            <a class="btn btn-outline-light btn-social" href="https://www.instagram.com/tipsytown_/"><i class="fab fa-instagram"></i></a>
            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
          </div>
          <h4 class="section-title ff-secondary text-start text-primary fw-normal mt-4 text-dark">Opening</h4>
          <h5 class="text-light fw-normal mt-1">Monday - Sunday</h5>
          <p style="color:white;" class="text-dark">24x7</p>
        </div>
      </div>
    </div>
    <div class="footer-copyright">
      <div class="row footer-bottom">
        <div class="col-md-12">
          <p class="copy-right" style="color:white;">
            © <a href="https://www.weknowtech.in/" class="text-main">
              <img src="footer.png" alt="image gallery" style="height:15px;width:20px;">
              <span style="color:white;">WeKnow Technologies &nbsp;(P)&nbsp;Ltd</span>
            </a>, All Right Reserved.
          </p>
        </div>
      </div>
    </div>
  </div>
</footer>

<?php
}
?>