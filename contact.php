<!DOCTYPE html>
<html lang="en">

<head>
	<title>Contact</title>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="The River template project">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="styles/bootstrap-4.1.2/bootstrap.min.css">
	<link href="plugins/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.3.4/owl.carousel.css">
	<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.3.4/owl.theme.default.css">
	<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.3.4/animate.css">
	<link href="plugins/jquery-datepicker/jquery-ui.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" type="text/css" href="styles/contact.css">
	<link rel="stylesheet" type="text/css" href="styles/contact_responsive.css">
	<!-- AOS CSS -->
 <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Oleo+Script&family=Lobster&display=swap" rel="stylesheet">
 <!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <style>
	.home{
		height:400px;
	}
	.home_title{
		font-size: 40px;
  color: white;
  line-height: 50px;
  margin-bottom: 6px;
  font-weight: 900;
  letter-spacing: -0.04em;
	}
	.home-sub{
		position: relative;
  display: inline-block;
  color: white;
  font-size: 16px;
 font-weight:600;
  text-shadow: 4px 4px 10px white;
  -webkit-transition: all 500ms ease;
  transition: all 500ms ease;
	}
		p a
{

	border-bottom: none !important;
	
}/* Small screen ke liye padding kam karne ke liye media query */
@media (max-width: 768px) {
  .contact_content {
    padding-top: 40px;
    padding-bottom: 10px;
  }
}

@media (max-width: 480px) {
  .contact_content {
    padding-top: 10px;
    padding-bottom: 10px;
  }
}
  </style>
</head>

<body>

	<div class="super_container">

		<!-- Header -->

		<?php
		include 'includes/functions.inc.php';
		renderHeader();
		?>

		<script>
	AOS.init({
		duration: 1200,   // Animation duration (in ms)
		once: true        // Only animate once on scroll
		});
	</script>

		<!-- Home -->

		<div class="home">
			<div class="background_image" style="background-image:url(./images/img2/gallery2.jpg)"></div>
			<div class="home_container">
				<div class="container">
					<div class="row">
						<div class="col">
							<div class="home_content text-center">
								
								<div class="home-sub"> Home / Contact</div>
								<div class="home_title">Contact us</div>
								<div class="booking_form_container">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

 <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: #fff;
    }

    .contact-section {
      display: flex;
      justify-content: space-between;
      padding: 60px 100px;
      background: #fefefe;
    }

    .contact-info {
      max-width: 40%;
	    margin:0px!important;
    }

    .contact-info h4 {
      color: #c49158;
      letter-spacing: 2px;
      font-size: 14px;
      text-transform: uppercase;
      margin-bottom: 10px;
	  
    }

    .contact-info h2 {
      font-size: 36px;
      line-height: 1.3;
      font-weight: 500;
      margin-bottom: 30px;
      color: #111;
	    font-family: "Bitter", serif;
    }
	

    .contact-item {
      display: flex;
      align-items: flex-start;
      margin-bottom: 20px;
    }

    .contact-item i {
      font-size: 22px;
      margin-right: 15px;
      color: #c49158;
      margin-top: 5px;
    }

    .contact-item p {
      margin: 0;
      color: #000;
      font-size: 16px;
    }

    .contact-form {
      background: #fafafa;
      padding: 40px;
      border-radius: 5px;
      width: 55%;
    }

    .form-row {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      margin-bottom: 20px;
    }

    .form-row input,
    .form-row select,
    .form-row textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 3px;
      font-size: 14px;
      background: #fff;
      resize: vertical;
    }

    .form-row textarea {
      height: 120px;
    }

    .form-row button {
      background: transparent;
      border: 1px solid #ff970d;
      padding: 12px 30px;
      color: #111;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .form-row button:hover {
      background: #0a284a;
      color: #fff;
    }
	.contact-info {
  max-width: 500px;
  margin: auto;
  font-family: 'Segoe UI', sans-serif;
}

.contact-info h4 {
  color: #ff970d;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 14px;
}

.contact-info h2 {
  font-size: 32px;
  margin: 10px 0 30px;
  line-height: 1.3;
  font-weight: 600;
  font-size: 50px;
  font-weight: 400;
  letter-spacing: 2px;
}

.contact-item {
  display: flex;
  align-items: flex-start;
  gap: 15px;
  margin-bottom: 40px;
}

.contact-item i {
  font-size: 20px;
  color: #fff;
  background: #ff970d;
  padding: 10px;
  border-radius: 50%;
}

.contact-item small {
  display: block;
  font-size: 12px;
  color: #999;
  margin-bottom: 5px;
  text-transform: uppercase;
  font-weight: bold;
    font-family: "Bitter", serif;
	
}

.contact-item p {
  margin: 0;
  font-size: 18px;
  color: #000;
  font-family: "Bitter", serif;
  margin-top: 0px;
  font-weight: 500;
  line-height: 1.2;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .contact-section {
    flex-direction: column;
    gap: 30px;
    padding: 40px 20px;
  }
  
  .contact-info h2 {
    font-size: 28px;
  }
  
  .form-row {
    flex-direction: column;
    gap: 15px;
  }
  
  .form-row input,
  .form-row select {
    width: 100%;
  }
   .contact-form {
    padding: 20px;
	width:100%;
  }
}

@media (max-width: 480px) {
  .contact-info h2 {
    font-size: 24px;
  }
  
  .contact-item {
    flex-direction: column;
    gap: 8px;
  }
  
  .contact-form {
    padding: 20px;
	width:100%;
  }
}
  </style>
</head>
<body>

<div class="contact-section">
<div class="contact-info">
  <h4>CONTACT WITH US</h4>
  <h2>To Know More <br>About Our Hotel</h2>

  <div class="contact-item">
    <i class="fas fa-phone"></i>
    <div>
      <small>Phone Number</small>
      <p>+91 9794725005</p>
    </div>
  </div>

  <div class="contact-item">
    <i class="fas fa-envelope"></i>
    <div>
      <small>Email Address</small>
      <p>sumangalahotel@gmail.com</p>
    </div>
  </div>

  <div class="contact-item">
    <i class="fas fa-map-marker-alt"></i>
    <div>
      <small>Hotel Location</small>
      <p>Kushmaha In Front Of CMO Office,<br>Darshan Nagar Medical College, Ayodhya 224123</p>
    </div>
  </div>
</div>



  <!-- Right Form -->
  <div class="contact-form">
    <form>
      <div class="form-row">
        <input type="text" placeholder="First Name" required>
        <input type="text" placeholder="Last Name" required>
      </div>

      <div class="form-row">
        <input type="text" placeholder="Phone Number" required>
        <input type="email" placeholder="Your Email" required>
      </div>

      <div class="form-row">
        <select required>
          <option value="">Select</option>
          <option>Booking Inquiry</option>
          <option>Feedback</option>
          <option>Others</option>
        </select>
      </div>

      <div class="form-row">
        <textarea placeholder="Send Message" required></textarea>
      </div>

      <div class="form-row">
        <button type="submit">Send Message</button>
      </div>
    </form>
  </div>
</div>
	<!-- Google Map -->
			<div class="col-xl-12 col-lg-12 offset-xl-1" data-aos="fade-left" data-aos-delay="400">
				<div class="contact_map">
					<div class="map">
						<div id="google_map" class="google_map">
							<div class="map_container" style="height:550px; width:85vw; ">
								<iframe
									src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3562.6391198828114!2d82.19576397879406!3d26.755890006862337!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399a090070a5ee79%3A0xee0072bc1bbd35b6!2sSumangala%20Hotel%20%26%20Restaurant!5e0!3m2!1sen!2sin!4v1748609642767!5m2!1sen!2sin"
									width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
									referrerpolicy="no-referrer-when-downgrade">
								</iframe>
							</div>
						</div>
					</div>
				</div>
			</div>

		<!-- Footer -->
		<?php
		renderFooter();
		?>

	</div>

	<script src="js/jquery-3.3.1.min.js"></script>
	<script src="styles/bootstrap-4.1.2/popper.js"></script>
	<script src="styles/bootstrap-4.1.2/bootstrap.min.js"></script>
	<script src="plugins/greensock/TweenMax.min.js"></script>
	<script src="plugins/greensock/TimelineMax.min.js"></script>
	<script src="plugins/scrollmagic/ScrollMagic.min.js"></script>
	<script src="plugins/greensock/animation.gsap.min.js"></script>
	<script src="plugins/greensock/ScrollToPlugin.min.js"></script>
	<script src="plugins/OwlCarousel2-2.3.4/owl.carousel.js"></script>
	<script src="plugins/easing/easing.js"></script>
	<script src="plugins/progressbar/progressbar.min.js"></script>
	<script src="plugins/parallax-js-master/parallax.min.js"></script>
	<script src="plugins/jquery-datepicker/jquery-ui.js"></script>
	<script src="https://maps.googleapis.com/maps/api/js?v=3.exp&key=AIzaSyCIwF204lFZg1y4kPSIhKaHEXMLYxxuMhA"></script>
	<script src="js/contact.js"></script>
</body>

</html>