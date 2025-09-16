<!DOCTYPE html>
<html lang="en">

<head>
    <title>About us</title>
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
    <link rel="stylesheet" type="text/css" href="styles/about.css">
    <link rel="stylesheet" type="text/css" href="styles/about_responsive.css">
    <!-- AOS CSS -->
	
<link href="https://fonts.googleapis.com/css2?family=Oleo+Script&family=Lobster&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
        /* Custom styles to fix spacing issues */
        .carousel-container {
            height: auto !important;
            max-height: 450px;
        }
        
        .carousel-inner img {
            height: 400px;
            object-fit: cover;
            width: 100%;
			border-radius:10px;
        }
        
        .room-subtitle {
            color: #0a284a;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            text-align: center;
            margin-top: 15px;
            margin-bottom: 0;
			font-weight:600;
        }
        
        .rooms_section {
            padding-top: 3rem !important;
            padding-bottom: 1rem !important;
        }
        
        .carousel {
            margin-bottom: 0;
        }
        
        /* Scoped Styles for .room-section */
        .room-section {
            font-family: 'Segoe UI', sans-serif;
            color: #4a5860;
            padding-top: 2rem !important;
        }

        .room-section .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
        }

        .room-section  {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .room-section .room-description {
            font-size: 1.05rem;
            line-height: 1.7;
        }

        .room-section .room-image {
            border-radius: 8px;
            max-width: 100%;
            height: auto;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
        }

        .room-section .facilities-title {
           font-size: 30px;
  font-weight: 600;
  letter-spacing: -0.04em;
  font-family: "Bitter", serif;
        }

        .room-section .facilities-list {
            list-style: none;
            padding-left: 0;
        }

        .room-section .facilities-list li {
            margin-bottom: 0.5rem;
            position: relative;
            padding-left: 24px;
        }

        .room-section .facilities-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #ff5e00;
            font-weight: bold;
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
     <!-- Home -->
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
	
}
 .slide2{
	  max-width:60vw;
  }
 @media (max-width: 768px) {
    .section-title {
      font-size: 28px;
      line-height: 1.3;
    }
	.slide2{
	  max-width:80vw;
  }
  }

  @media (max-width: 480px) {
    .section-title {
      font-size: 22px;
    }
	.slide2{
	  max-width:100vw;
  }
  }
  
  @media (max-width:1080px) {
    .section-title {
      font-size: 200px;
    }
	.slide2{
	  max-width:100vw;
  }
  }
  .carousel-indicators li{
	  display:none;
  }
  .section-title{
	  font-size: 50px;
  line-height: 60px;
  font-weight: 600;
  letter-spacing: -0.04em;
  margin-top: 6px;
  font-family: "Bitter", serif;
  }
  .room-description-title{
	   font-size: 40px;
  line-height: 60px;
  font-weight: 600;
  letter-spacing: -0.04em;
  margin-top: 6px;
  font-family: "Bitter", serif;
  }
  .facilities-list li{
	   font-size: 18px;
  font-weight: 400;
  letter-spacing: -0.04em;
  margin-top: 6px;
  font-family: "Bitter", serif;
  }
 
  
  </style>

		<div class="home">
			<div class="background_image" style="background-image:url(./images/img1/room.jpg)"></div>
			<div class="home_container">
				<div class="container">
					<div class="row">
						<div class="col">
							<div class="home_content text-center">	
								
								<div class="home-sub"> Home / Rooms</div>
								<div class="home_title">Room details</div>
								<div class="booking_form_container">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>


        <!-- Rooms Section -->
<div class="rooms_section " data-aos="zoom-in">
    <div class="container">
        <div class="row">
            <div class="col text-center mb-4">
                <h1 class="section-title">Super Deluxe Rooms</h1>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-12 slide2" style="">
                <div class="carousel-container">
                    <div id="roomCarousel" class="carousel slide" data-ride="carousel" data-interval="3000">
                        <ol class="carousel-indicators">
                            <li data-target="#roomCarousel" data-slide-to="0" class="active"></li>
                            <li data-target="#roomCarousel" data-slide-to="1"></li>
                            <li data-target="#roomCarousel" data-slide-to="2"></li>
                            <li data-target="#roomCarousel" data-slide-to="3"></li>
                        </ol>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img class="d-block w-100" src="./images/img1/room1.jpg" alt="Super Deluxe Room 1">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100" src="./images/img1/room3.jpg" alt="Super Deluxe Room 3">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100" src="./images/img1/room4.jpg" alt="Super Deluxe Room 4">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100" src="./images/img1/room5.jpg" alt="Super Deluxe Room 5">
                            </div>
                        </div>
                    </div>
                    

                </div>
            </div>
        </div>
    </div>
</div>
  <style>
      
       

        .room-subtitle {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            text-align: center;
            max-width: 700px;
            margin: 0 auto;
        }

        .room-subtitle .feature {
            display: flex;
            align-items: center;
            margin: 10px 15px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #000;
        }

        .room-subtitle .feature i {
            color: #b6905b;
            font-size: 18px;
            margin-right: 8px;
        }
    </style>


    <div class="room-subtitle">
        <div class="feature">
            <i class="fas fa-bed"></i> DOUBLE BED
        </div>
        <div class="feature">
            <i class="fas fa-user"></i> 2 GUEST
        </div>
        <div class="feature">
            <i class="fas fa-bath"></i> 1 WASHROOM
        </div>
        <div class="feature">
            <i class="fas fa-city"></i> BALCONY ROOMS
        </div>
    </div>
        <!-- Room Description Section -->
        <section class="room-section">
            <div class="container">
                <!-- Description -->
                <div class="mb-5" data-aos="fade-up">
                    <h5 class="room-description-title">Description</h5>
                    <p class="room-description mt-3">
                        Rooms have been designed specifically keeping in mind the fundamental requirements of a
                        business & Leisure traveler and also the luxury that a traveler would expect from a Three
                        Star rated Hotel. Guests enjoy numerous facilities ranging from appropriate
                        air-conditioning, clean and superior quality twin and king size bed and bathroom linen,
                        Tea/coffee maker and luxurious soft furnishings. It is our ultimate aim to provide the
                        guests a good night sleep, and we assure that we would offer more than that. Spacious room,
                        with coffee table, lounger and chair with separate work desk.
                    </p>
                </div>

                <!-- Image & Facilities -->
                <div class="row align-items-start">
                    <!-- Room Image -->
                    <div class="col-md-8 mb-4 mb-md-0" data-aos="fade-right">
                        <div class="row justify-content-center">
            <div class="col-lg-12" style="max-width:690px;">
                <div class="carousel-container">
                    <div id="roomCarousel" class="carousel slide" data-ride="carousel" data-interval="3000">
                        <ol class="carousel-indicators">
                            <li data-target="#roomCarousel" data-slide-to="0" class="active"></li>
                            <li data-target="#roomCarousel" data-slide-to="1"></li>
                            <li data-target="#roomCarousel" data-slide-to="2"></li>
                            <li data-target="#roomCarousel" data-slide-to="3"></li>
                        </ol>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img class="d-block w-100" src="./images/img1/room1.jpg" alt="Super Deluxe Room 1">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100" src="./images/img1/room3.jpg" alt="Super Deluxe Room 3">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100" src="./images/img1/room4.jpg" alt="Super Deluxe Room 4">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100" src="./images/img1/room5.jpg" alt="Super Deluxe Room 5">
                            </div>
                        </div>
                    </div>
                    

                </div>
            </div>
        </div>
                    </div>

                    <!-- Facilities List -->
                    <div class="col-md-4" data-aos="fade-left">
                        <h5 class="facilities-title">Room Facilities</h5>
                        <ul class="facilities-list">
                            <li>Family Size Room</li>
                            <li>Speedy Wifi Zone</li>
                            <li>24/7 Support</li>
                            <li>24/7 Room Service</li>
                            <li>Mineral Water Bottle</li>
                            <li>Air Conditioning</li>
                            <li>Check-in: 12.00 Noon. Early arrival is subject to availability.</li>
                            <li>Check-out: 12.00 Noon. Late check outs are subject to availability.</li>
                            <li>Govt. ID required for check-in. Carry the required document during travel.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
		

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
    <script src="js/about.js"></script>
</body>

</html>