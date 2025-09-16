<!DOCTYPE html>
<html lang="en">

<head>
	<title>SUMANGALA STAY & RESTAURANT</title>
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
	<link href="plugins/colorbox/colorbox.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" type="text/css" href="styles/main_styles.css">
	<link rel="stylesheet" type="text/css" href="styles/responsive.css">

	<!-- Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Oleo+Script&family=Lobster&display=swap" rel="stylesheet">


<!-- jQuery (required) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<!-- AOS CSS -->
 <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

 <!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />

	<style>
		.icon_box_text{
			text-align:justify;
        }
	</style>

</head>

<body>
	<script>
	AOS.init({
		duration: 1200,   // Animation duration (in ms)
		once: true        // Only animate once on scroll
		});
	</script>

	<div class="super_container">

		<?php
		include 'includes/functions.inc.php';
		renderHeader();
		?>


		<!-- Home -->
<!-- Include this CSS in <style> -->
<style>
.home_slider_container {
    position: relative;
    height: 700px;
    overflow: hidden;
}

.slide {
    position: relative;
    height: 100%;
    width: 100%;
}

.background_image {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 100%;
    background-size: cover;
    background-position: center;
    z-index: 1;
}

.slide::before {
    content: "";
    position: absolute;
    height: 100%;
    width: 50%;
    background: linear-gradient(to right, rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0));
    z-index: 2;
    top: 0;
    left: 0;
}

.home_content {
    position: relative;
    z-index: 3;
    color: white;
    padding-top: 1px;
	width:650px
	
}
.home_quote {
  font-family: 'Caveat', cursive;
  font-size: 36px; /* sahi size */
  font-weight: 700;
  color: #ff7b00; /* aur warm orange tone */

  /* Behtareen layered text-shadow */
  text-shadow:
    1px 1px 2px #fff,          /* halki safed outline */
    2px 2px 4px #f39c12,       /* golden glow */
    3px 3px 6px rgba(0, 0, 0, 0.3);  /* soft black shadow for depth */

  animation: zoomOutTop 2s ease-out;
}

.home_heading {
     font-family: "Oleo Script", serif;
    font-size: 48px;
    font-weight: bold;
    color: white;
    animation: zoomOutBottom 2s ease-out;
}

/* Zoom from top */
@keyframes zoomOutTop {
    0% {
        transform: translateY(-30px) scale(1.2);
        opacity: 0;
    }
    100% {
        transform: translateY(0) scale(1);
        opacity: 1;
    }
}

/* Zoom from bottom */
@keyframes zoomOutBottom {
    0% {
        transform: translateY(30px) scale(1.2);
        opacity: 0;
    }
    100% {
        transform: translateY(0) scale(1);
        opacity: 1;
    }
} 

/* 🔁 Responsive (mobile support) */
@media (max-width: 768px) {
    .home_slider_container,
    .home,
    .slide {
        height: 450px;
    }

    .home_content {
        padding: 10px;
        text-align: center;
    }

    .home_quote {
        font-size: 26px;
    }

    .home_heading {
        font-size: 28px;
    }

   .slide::before {
    content: "";
    position: absolute;
    height: 100%;
    width: 50%;
    background: linear-gradient(to right, rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0));
    z-index: 2;
    top: 0;
    left: 0;
}
features-section {
      flex-direction: column;
      align-items: center;
      gap: 20px;
    }
    .reservation-box,
    .feature-box-group {
      width: 90%;
      max-width: 400px;
      padding: 15px;
    }
    .feature-box-group {
      flex-direction: column;
      gap: 15px;
    }
    .feature-box-group > .feature-box {
      flex: none;
    }
	.about{
		padding-top:0px;
		padding-bottom:0px;
	}
}
  @media (max-width: 600px) {
    .features-section {
      flex-direction: column;
      align-items: center;
      gap: 20px;
    }
    .reservation-box,
    .feature-box-group {
      width: 90%;
      max-width: 400px;
      padding: 15px;
    }
    .feature-box-group {
      flex-direction: column;
      gap: 15px;
    }
    .feature-box-group > .feature-box {
      flex: none;
    }
	.about{
		padding-top:0px;
		padding-bottom:0px;
	}
  }
 .about_title{
	font-size: 50px;
  line-height: 60px;
  font-weight: 600;
  letter-spacing: -0.04em;
  margin-top: 6px;
  font-family: "Bitter", serif;  
  }
</style>


<!-- HTML -->
<div class="home" >
    <div class="home_slider_container">
        <div class="owl-carousel owl-theme home_slider">
            <!-- Slide 1 -->
            <div class="slide">
                <div class="background_image" style="background-image:url('./images/img2/header-bg2.jpg')"></div>
                <div class="home_container">
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                <div class="home_content text-left">
                                    <div class="home_quote">Experience Comfort & Elegance</div>
                                    <div class="home_heading">Welcome to  Sumangala Stay and Restaurant</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="slide">
                <div class="background_image" style="background-image:url('images/janam.jpg')"></div>
                <div class="home_container">
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                <div class="home_content text-left">
                                   <div class="home_quote">Feel Ayodhya's Spirit</div>
								<div class="home_heading">Stay Close to Ram Mandir & Major Attractions</div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="slide">
                <div class="background_image" style="background-image:url('images/hero_1.jpg')"></div>
                <div class="home_container">
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                <div class="home_content text-left">
                                  <div class="home_quote">Book Now for a Peaceful Stay</div>
									<div class="home_heading">Comfortable Rooms with Luxurious Stay</div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


</div>
</div>

<!-- make reservation -->
<div class="features-section" style="display: flex; gap: 20px; margin-top: 50px; justify-content: center;" data-aos="fade-right" data-aos-delay="100">
  <div calss="feature-box reservation-box" style="background-color:#ff970d; color: white; padding: 20px; width: 300px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
    <h4 style="margin: 0 0 10px;">Make Reservation</h4>
    <p style="margin: 0; font-size: 14px; color:white;">Sure what to post? Start with your hotel content pillars · Local Area</p>
  </div>

  <div class="feature-box" style="display: flex; background-color: white; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); padding: 20px; gap: 40px; align-items: center;" >
    <div style="text-align: center;" data-aos="fade-up">
      <img src="images/family-room-icon.png" alt="Family Size Room" style="height: 40px; color:#ff970d;" />
      <p>Family Size Room</p>
    </div>
    <div class="feature-box" style="text-align: center;" data-aos="fade-up">
      <img src="images/wifi-icon.png" alt="Speedy Wifi Zone" style="height: 40px; color:#ff970d;"/>
      <p>Speedy Wifi Zone</p>
    </div>
    <div class="feature-box" style="text-align: center;" data-aos="fade-left" data-aos-delay="200">
      <img src="images/support-icon.png" alt="24/7 Support" style="height: 40px; color:#ff970d;" />
      <p>24/7 Support</p>
    </div>
  </div>
</div>




		<!-- About -->

	<style>
  .about-gallery {
    flex: 1 1 45%;
    display: grid;
    gap: 10px;
    grid-template-columns: repeat(2, 1fr);
    max-width: 500px;
    margin-top: 10px;
    margin-left: 70px;
    grid-auto-rows: 150px;
  }

  .about-gallery-wrapper {
    position: relative;
    display: flex;
    justify-content: center;
    margin-top: 40px;
  }

  .about-gallery img {
    width: 100%;
    height: 100%;
    border-radius: 10px;
    object-fit: cover;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    display: block;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .about-gallery img:hover {
    transform: scale(1.03);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
  }

  .about-gallery p {
    color:#ff970d;
  }

  /* Circular badge */
  .experience-badge {
    position: absolute;
    top: 22%;
    left: 38%;
    transform: translate(-50%, -50%) rotate(-15deg);
    background: #fff;
    border-radius: 50%;
    width: 120px;
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color:#ff970d;
    font-weight: bold;
    text-align: center;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
    padding: 10px;
    box-sizing: border-box;
  }

  .experience-badge span {
    font-size: 10px;
    text-align: center;
    font-weight: bold;
    animation: rotateText 8s linear infinite;
    margin-top: 10px;
  }

  @keyframes rotateText {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
  }

  /* Responsive Styles */
  @media (max-width: 768px) {
    .about-gallery {
      grid-template-columns: 1fr;
      max-width: 100%;
      margin-left: 0;
      grid-auto-rows: 200px;
      margin-top: 20px;
    }

    .experience-badge {
      position: static;  /* Badge inline below images */
      transform: none;
      width: 100%;
      height: auto;
      margin: 20px auto 0 auto;
      box-shadow: none;
      background: transparent;
      color:#ff970d;
      font-size: 18px;
      padding: 0;
      animation: none;
      text-align: center;
    }

    .experience-badge span p.fs-1 {
      font-size: 18px;
      margin: 0;
      font-style: normal;
      font-weight: bold;
    }

    .about-content {
      padding: 10px;
    }

    .about_content .about_text p {
      font-size: 16px;
      line-height: 1.5;
    }
	.experience-badge{
		display:none;
	}
  }

  @media (max-width: 480px) {
    .about_content .about_text p {
      font-size: 14px;
      line-height: 1.4;
    }

    .about-gallery {
      grid-auto-rows: 150px;
    }
  }
  .about_title h2{
	  font-family: "Bitter", serif;
	  font-size: 50px;
  line-height: 60px;
  font-weight: 600;
  letter-spacing: -0.04em;
  }
</style>


		<!-- about -->
<div class="about" data-aos="fade-up">
	<div class="container">
		<div class="row">
			<div class="col-lg-12" data-aos="fade-right">
				<div class="about_title">
					<h2> Sumangala Stay & Resturants</h2>
				</div>
			</div>
		</div>
		<div class="row about_row">

			<!-- About Content -->
			<div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
				<div class="about_content">
					<div class="about_text" style="text-align:justify; color:black;">
						<p>The SumanGala Stay & Resturants in Ayodhya is a well-known hospitality establishment that aims to offer a comfortable and memorable stay for visitors to the ancient city of Ayodhya, which holds great religious and cultural significance. Located in close proximity to key landmarks, the hotel provides convenient accommodation options for travelers who come to explore the rich history, temples, and religious sites of Ayodhya.
							The hotel prides itself on delivering quality service, modern amenities, and a warm, welcoming atmosphere to guests. Whether you are visiting Ayodhya for religious pilgrimage, sightseeing, or business, The Narendra Hotel is a popular choice for its combination of comfort, value, and accessibility. It is likely that the hotel offers a range of room options, dining facilities, and other services to ensure a pleasant stay for both short-term visitors and long-term guests.</p>
					</div>
					
				</div>
			</div>

			<!-- About Images -->
			<div class="about-gallery" data-aos="fade-left" data-aos-delay="200">
				<img src="./images/img1/welcome.jpg" alt=""   data-aos="fade-right" data-aos-delay="200"/>
				<img src="./images/img1/welcome1.jpg" alt=""  data-aos="fade-left" data-aos-delay="100"/>
				<img src="./images/img1/welcome2.jpg" alt="" data-aos="fade-right" data-aos-delay="200"/>
				<img src="./images/img1/welcome3.jpg" alt="" data-aos="fade-left" data-aos-delay="100"/>
				<div class="experience-badge" data-aos="zoom-in" data-aos-delay="300" style="font-style:Script Bold Italic;">
					<span><p class="fs-1 hide">Start form 2025 April</p></span>
				</div>
			</div>

		</div>
	</div>
</div>

<!-- rooms css -->

			<style>
				.booking_item_list ul li:not(:last-of-type)
				{
					margin-bottom: 3px;
				}
.booking_item_list ul li
{
	font-size: 18px;
	font-weight: 600;
	color: #ffffff;
}

.booking
{
	background: #ffffff;
	padding-top: 114px;
	padding-bottom: 114px;
}
.booking_slider_container
{
	
}
.booking_item
{
	height: 569px;
}
.booking_price
{
	position: absolute;
	top: 15px;
	left: 15px;
	width: 128px;
	height: 36px;
	background: #ffffff;
	text-align: center;
	line-height: 36px;
	font-size: 16px;
	font-weight: 600;
	color: #393939;
}
.booking_link
{
	position: absolute;
	bottom: 18px;
	left: 15px;
	width: calc(100% - 30px);
	height: 65px;
	background:#ff970d;
	text-align: center;
	cursor: pointer;
}
.booking_link a
{
	display: block;
	height: 100%;
	line-height: 65px;
	font-size: 18px;
	font-weight: 600;
	color: #ffffff;
}
.booking_overlay
{
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	background: rgba(13,9,30,0.67);
	pointer-events: none;
	visibility: hidden;
	opacity: 0;
}
.booking_item:hover .booking_overlay
{
	visibility: visible;
	opacity: 1;
}
.booking_item_content
{
	position: absolute;
	bottom: 0;
	left: 0;
	width: 100%;
	padding-left: 42px;
	padding-right: 20px;
	background: transparent;
	padding-bottom: 114px;
	visibility: hidden;
	opacity: 0;
	-webkit-transform: translateY(30px);
	-moz-transform: translateY(30px);
	-ms-transform: translateY(30px);
	-o-transform: translateY(30px);
	transform: translateY(30px);
	-webkit-transition: all 800ms ease;
	-moz-transition: all 800ms ease;
	-ms-transition: all 800ms ease;
	-o-transition: all 800ms ease;
	transition: all 800ms ease;
}
.booking_item:hover .booking_item_content
{
	visibility: visible;
	opacity: 1;
	-webkit-transform: none;
	-moz-transform: none;
	-ms-transform: none;
	-o-transform: none;
	transform: none;
}
.background_image{
	height: 300px;
	width:auto;
}

.booking_item {
  border: 1px solid #eee;
  margin-top: 20px;
  padding: 15px;
  background: #fff;
  position: relative;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.booking_price {
  font-weight: bold;
  margin-top: 10px;
}

.booking_link a {
  display: inline-block;
  margin-top: 8px;
  background:#ff970d;
  color: #fff;
  padding: 5px 10px;
  text-decoration: none;
  border-radius: 4px;
}


</style>


<!-- Booking -->
<!-- Swiper CSS -->

<style>
  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
  }

  .booking-section {
    background: #f8f9fa;
    padding: 60px 20px;
  }

  .container {
    display: flex;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: auto;
    gap: 20px;
    justify-content: space-between;
    align-items: center;
  }

  .booking-left {
    flex: 1;
    min-width: 300px;
    max-width: 50%;
  }

  .subheading {
    color: #0a284a;
    font-weight: 600;
    font-size: 18px;
    margin-bottom: 10px;
  }

  .main-heading {
    color: #0a284a;
    font-size: 50px;
    line-height: 60px;
    font-weight: 600;
    letter-spacing: -0.04em;
    margin: 10px 0;
  }

  .description {
    color: #555;
    font-size: 16px;
    line-height: 26px;
    margin-bottom: 30px;
  }

  .btn-discover {
    background: #ffd369;
    border: none;
    padding: 12px 30px;
    font-weight: 600;
    border-radius: 30px;
    cursor: pointer;
    color: #0a284a;
	margin-top:2rem;
  }

  .booking-right {
    flex: 1;
    min-width: 300px;
    max-width: 50%;
  }

  .swiper {
    width: 100%;
    height: 100%;
    padding: 10px 0;
  }

  .swiper-wrapper {
    align-items: center; /* better alignment */
  }

  .room-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    padding: 10px;
    position: relative;
    text-align: center;
    height: auto;
    margin: 0 10px; /* spacing between slides */
    overflow: hidden; /* clip overlay */
  }

  .room-card img {
    width: 100%;
    border-radius: 10px;
    height: 250px;
    object-fit: cover;
  }

  .room-card h3 {
    font-size: 20px;
    color: #0a284a;
    font-weight: 600;
    margin-top: 15px;
  }

  .rating {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #ffd369;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 14px;
  }

  /* Overlay text on hover */
  .overlay-text  {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.2); /* semi-transparent black */
    color: #fff;
    font-size: 10px;
    font-weight: 600;
    display: flex;
	flex-direction:column;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 20px;
    text-align: center;
    padding: 10px;
  }

  .room-card:hover .overlay-text {
    opacity: 1;
  }

  @media (max-width: 1024px) {
    .container {
      flex-direction: column;
    }

    .booking-left,
    .booking-right {
      max-width: 100%;
    }
  }

  @media (max-width: 768px) {
    .main-heading {
      font-size: 36px;
      line-height: 46px;
    }
  }
   /* Updated overlay styles */
  .overlay-text {
  
    opacity: 0;
    transition: all 0.4s ease;
    border-radius: 20px;
    padding: 20px;
    text-align: center;
    transform: translateY(10px);
  }

  .room-card:hover .overlay-text {
    opacity: 1;
    transform: translateY(0);
  }

  .overlay-text h3 {
    color: #ffd369; /* Orange color */
    font-size: 20px;
    margin-bottom: 15px;
    font-weight: 800;
  }

  .overlay-text ul {
    list-style: none;
    padding: 0;
    margin: 0;
    text-align: left;
    width: 100%;
    max-width: 200px;
  }

  .overlay-text li {
    margin-bottom: 12px;

    font-size: 14px;
    display: flex;
    align-items: center;
    line-height: 1.4;
  }

  .overlay-text li::before {
    content: "•";
    color: #ffd369; /* Orange bullet points */
    font-size: 20px;
    margin-right: 10px;
  }


 
  /* Remove bullets from the list */
  .overlay-text ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  
  /* Remove the bullet pseudo-element */
  .overlay-text li::before {
    display: none;
  }
.overlay-text li span{
	margin-right:10px;
}
  
</style>

<!-- Booking Section Start -->
<section class="booking-section">
  <div class="container">
    <!-- Left -->
    <div class="booking-left">
      <p class="subheading">Hotel Highlights</p>
      <h2 class="main-heading">Discover Our Latest Luxurious rooms</h2>
      <p class="description">
        We continuously strive to provide the best services and experiences to our guests Relax in our clean, spacious, and well-furnished rooms designed for a pleasant stay at  Sumangala Stay and Restaurant.


      </p>
      <button class="btn-discover">DISCOVER MORE</button>
    </div>

    <!-- Right Slider -->
    <div class="booking-right">
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="room-card">
              <span class="rating">Rated 4.7 ⭐⭐⭐⭐</span>
              <img src="./images/img1/room.jpg" alt="Classic Room" />
              <div class="overlay-text"><h3>Super Deluxe Rooms</h3>
			    <ul>
                  <li><span><i class="fa fa-bed"></i></span> Comfortable bed</li>
                  <li><span><i class="fa fa-briefcase"></i> </span>Spacious and comfortable</li>
                   <li><span><i class="fa fa-wifi"></i></span> High-speed internet</li>
                </ul>
			  </div>
              <h3>Super Deluxe Rooms</h3>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="room-card">
              <span class="rating">Rated 4.5 ⭐⭐⭐⭐</span>
              <img src="./images/img1/room1.jpg" alt="Junior Suites Room" />
              <div class="overlay-text"><h3>Super Deluxe Rooms</h3>
			    <ul>
                  <li><span><i class="fa fa-bed"></i></span>Premium Bedding</li>
                  <li><span><i class="fa-solid fa-bath"></i></span> Modern bathroom</li>
                 <li><span><i class="fa fa-wifi"></i></span> High-speed internet access</li>
                </ul>
			  </div>
              <h3>Super Deluxe Rooms</h3>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="room-card">
              <span class="rating">Rated 4.8 ⭐⭐⭐⭐</span>
              <img src="./images/img1/room4.jpg" alt="Executive Room" />
              <div class="overlay-text"><h3>Super Deluxe Rooms</h3>
			    <ul>
                  <li><span><i class="fa fa-bed"></i> </span>Premium Bedding</li>
                  <li><span><i class="fas fa-concierge-bell"></i> </span>24-Hour Service</li>
                  <li><span> <i class="fas fa-wifi"></i></span> High-Speed WiFi</li>
                </ul>
			  </div>
              <h3>Super Deluxe Rooms</h3>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    var swiper = new Swiper(".mySwiper", {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false
      },
      breakpoints: {
        768: {
          slidesPerView: 2,
          slidesPerGroup: 1
        }
      }
    });
  });
</script>


<!-- CSS Adjustments -->
<style>
  /* For 2-image desktop view */
  @media (min-width: 768px) {
    .swiper-slide {
      opacity: 0.5;
      transition: opacity 0.3s ease;
    }
    .swiper-slide-active,
    .swiper-slide-next {
      opacity: 1;
    }
  }
</style>



<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 1000,
        once: true
    });

    // Image Modal Functions
    function openImageModal(element) {
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');
        
        // Get background image URL
        const bgImage = element.style.backgroundImage;
        const imageUrl = bgImage.slice(4, -1).replace(/"/g, "");
        
        modal.style.display = 'block';
        modalImg.src = imageUrl;
        
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
    }

    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        modal.style.display = 'none';
        
        // Enable body scroll
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside image
    document.getElementById('imageModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeImageModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });

    // Prevent modal from closing when clicking on image
    document.getElementById('modalImage').addEventListener('click', function(e) {
        e.stopPropagation();
    });


   
    </script>

<!-- Swiper CSS -->
<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />

<style>
  .gallery {
    margin-bottom: 5rem;
  }
  
  .gallery_title h2 {
    font-family: "Bitter", serif;
    font-size: 50px;
    line-height: 60px;
    font-weight: 600;
    letter-spacing: -0.04em;
    margin-top: 3rem;
    text-align: center;
    margin-bottom: 50px;
  }

  .gallery_slider {
    padding: 20px 0;
  }

  .gallery_item {
    position: relative;
    height: 250px;
    border-radius: 10px;
    overflow: hidden;
    margin: 0 10px;
  }

  .background_image {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    transition: transform 0.5s ease;
    cursor: pointer;
  }

  .gallery_item:hover .background_image {
    transform: scale(1.05);
  }

  .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.3);
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .gallery_item:hover .overlay {
    opacity: 1;
  }

  .overlay i {
    color: #fff;
    font-size: 24px;
  }

  /* Fullscreen modal styles */
  .fullscreen-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    justify-content: center;
    align-items: center;
  }
  

 .modal-content {
    position: relative;
    width: 90%;
    height: 90%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: rgba(0,0,0,0.5); /* यहां बैकग्राउंड जोड़ा */
    padding: 20px; /* थोड़ी पैडिंग */
    border-radius: 10px; /* कोने गोल */
}

.modal-content img {
    max-width: 100%;
    max-height: 70vh;
    object-fit: contain;
    box-shadow: 0 0 20px rgba(0,0,0,0.5); /* इमेज को थोड़ा उभार देने के लिए शैडो */
}
  
  .close-btn, .nav-btn {
    position: absolute;
    color: white;
    font-size: 2rem;
    cursor: pointer;
    z-index: 1001;
  }
  
  .close-btn {
    top: 20px;
    right: 30px;
  }
  
  .prev-btn {
    left: 20px;
  }
  
  .next-btn {
    right: 20px;
  }
  
  /* Pagination */
  .swiper-pagination-bullet {
    background: #fff;
    opacity: 0.5;
    width: 10px;
    height: 10px;
  }

  .swiper-pagination-bullet-active {
    background: #ffd369;
    opacity: 1;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .gallery_title h2 {
      font-size: 28px;
      line-height: 36px;
    }
    
    .gallery {
      margin-bottom: 2rem;
    }
    
    .gallery_item {
      height: 200px;
    }
    
    .close-btn, .nav-btn {
      font-size: 1.5rem;
    }
  }
  
  /* Remove navigation arrows */
  .swiper-button-next, 
  .swiper-button-prev {
    display: none !important;
  }

  /* Center pagination bullets */
  .swiper-pagination {
    position: relative;
    bottom: 0;
    left: 0;
    transform: none;
    margin-top: 20px;
  }
 .gallery button{
	  display:none;
  }
</style>

<div class="gallery" data-aos="fade-up">
  <div class="gallery_slider_container">
    <div class="gallery_title" data-aos="zoom-in">
      <h2>Our Gallery</h2>
    </div>

    <!-- Swiper Container -->
    <div class="swiper gallery_slider">
      <div class="swiper-wrapper">
        <!-- Slide 1 -->
        <div class="swiper-slide">
          <div class="gallery_item" data-aos="fade-right" data-aos-delay="100">
            <div class="background_image" onclick="openFullscreen(this)" style="background-image:url(./images/img2/gallery.jpg)"></div>
            <div class="overlay"><i class="fas fa-eye"></i></div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="swiper-slide">
          <div class="gallery_item" data-aos="fade-up" data-aos-delay="200">
            <div class="background_image" onclick="openFullscreen(this)" style="background-image:url(./images/img2/gallery1.jpg)"></div>
            <div class="overlay"><i class="fas fa-eye"></i></div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="swiper-slide">
          <div class="gallery_item" data-aos="fade-left" data-aos-delay="300">
            <div class="background_image" onclick="openFullscreen(this)" style="background-image:url(./images/img2/gallery2.jpg)"></div>
            <div class="overlay"><i class="fas fa-eye"></i></div>
          </div>
        </div>

        <!-- Slide 4 -->
        <div class="swiper-slide">
          <div class="gallery_item" data-aos="fade-up" data-aos-delay="400">
            <div class="background_image" onclick="openFullscreen(this)" style="background-image:url(./images/img2/gallery3.jpg)"></div>
            <div class="overlay"><i class="fas fa-eye"></i></div>
          </div>
        </div>
      </div>
      
    </div>
  </div>
</div>

<!-- Fullscreen Modal -->
<div class="fullscreen-modal" id="fullscreenModal">
  <span class="close-btn" onclick="closeFullscreen()">&times;</span>
  <span class="nav-btn prev-btn" onclick="navigate(-1)">&#10094;</span>
  <span class="nav-btn next-btn" onclick="navigate(1)">&#10095;</span>
  <div class="modal-content">
    <img id="fullscreenImage" src="" alt="Fullscreen Image">
  </div>
</div>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Initialize Swiper
    var gallerySwiper = new Swiper(".gallery_slider", {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      breakpoints: {
        576: {
          slidesPerView: 2
        },
        768: {
          slidesPerView: 3
        }
      }
    });
  });

  // Fullscreen functionality
  let currentIndex = 0;
  const images = Array.from(document.querySelectorAll('.background_image')).map(img => 
    img.style.backgroundImage.replace('url("', '').replace('")', '')
  );
  
  function openFullscreen(element) {
    const modal = document.getElementById('fullscreenModal');
    const fullscreenImg = document.getElementById('fullscreenImage');
    
    const imgUrl = element.style.backgroundImage
      .replace('url("', '')
      .replace('")', '');
    
    currentIndex = images.indexOf(imgUrl);
    fullscreenImg.src = imgUrl;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }
  
  function closeFullscreen() {
    const modal = document.getElementById('fullscreenModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
  }
  
  function navigate(direction) {
    currentIndex += direction;
    
    // Handle looping
    if (currentIndex >= images.length) {
      currentIndex = 0;
    } else if (currentIndex < 0) {
      currentIndex = images.length - 1;
    }
    
    document.getElementById('fullscreenImage').src = images[currentIndex];
  }
  
  // Close modal when clicking outside image
  document.getElementById('fullscreenModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeFullscreen();
    }
  });
  
  // Keyboard navigation
  document.addEventListener('keydown', function(e) {
    const modal = document.getElementById('fullscreenModal');
    if (modal.style.display === 'flex') {
      if (e.key === 'Escape') {
        closeFullscreen();
      } else if (e.key === 'ArrowRight') {
        navigate(1);
      } else if (e.key === 'ArrowLeft') {
        navigate(-1);
      }
    }
  });
</script>
      <!-- speical section -->

	       <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;

        }

        .hotel-section {
            position: relative;
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('./images/img1/welcome2.jpg') center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
			padding-top:50px;

        }

        .play-button {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-bottom: 40px;
            transition: all 0.3s ease;
            box-shadow: 0 0 30px rgba(255,255,255,0.3);
        }

        .play-button:hover {
            transform: scale(1.1);
            background: white;
            box-shadow: 0 0 40px rgba(255,255,255,0.5);
        }

        .play-button::after {
            content: '';
            width: 0;
            height: 0;
            border-left: 20px solid #333;
            border-top: 12px solid transparent;
            border-bottom: 12px solid transparent;
            margin-left: 5px;
        }

        .hotel-motto {
            font-size: 3rem;
            font-weight: 300;
            margin-bottom: 60px;
            max-width: 800px;
            line-height: 1.2;
			color:white;
			font-family: "Bitter", serif;
        }

        .stats-container {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .stat-box {
            background: rgba(255,255,255,0.95);
            color: #333;
            padding: 30px 40px;
            border-radius: 10px;
            min-width: 200px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .stat-box:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 2.5rem;
            color:#ff970d;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 15px;
    color: rgb(10, 40, 74);
	font-family: "Bitter", serif;
 
  font-weight: bold;
  
  animation: zoomOutBottom 2s ease-out;
        }

        /* Video Modal Styles */
        .video-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .video-container {
            position: relative;
            width: 90%;
            max-width: 900px;
            aspect-ratio: 16/9;
        }

        .video-container iframe {
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 10px;
        }

        .close-button {
            position: absolute;
            top: -50px;
            right: 0;
            background: white;
            color: #333;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .close-button:hover {
            background: #f0f0f0;
            transform: scale(1.1);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hotel-motto {
                font-size: 2rem;
                padding: 0 20px;
            }

            .stats-container {
                gap: 20px;
                padding: 0 20px;
            }

            .stat-box {
                min-width: 150px;
                padding: 20px 25px;
            }

            .stat-number {
                font-size: 2.5rem;
            }

            .video-container {
                width: 95%;
            }

            .close-button {
                top: -40px;
                width: 35px;
                height: 35px;
                font-size: 1.2rem;
            }
        }

        /* Animation for counters */
        @keyframes countUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-box.animate {
            animation: countUp 0.6s ease-out;
        }
    </style>
	<!-- Special Section -->
<!-- Special Section -->

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Arial', sans-serif;
    }

    .hotel-section {
        position: relative;
        min-height: 100vh;
        background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
            url('./images/img1/welcome2.jpg') center/cover no-repeat;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: white;
        padding: 50px 20px;
    }

    .play-button {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin: 30px auto;
        transition: all 0.3s ease;
        box-shadow: 0 0 30px rgba(255, 255, 255, 0.3);
    }

    .play-button:hover {
        transform: scale(1.1);
        background: white;
        box-shadow: 0 0 40px rgba(255, 255, 255, 0.5);
    }

    .play-button::after {
        content: '';
        width: 0;
        height: 0;
        border-left: 20px solid #333;
        border-top: 12px solid transparent;
        border-bottom: 12px solid transparent;
        margin-left: 5px;
    }

    .hotel-motto {
        font-size: 2.5rem;
        font-weight: 300;
        margin-bottom: 20px;
        max-width: 800px;
        line-height: 1.3;
        color: white;
        font-family: "Bitter", serif;
    }

    .stats-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin-top: 20px;
    }

    .stat-box {
        background: rgba(255, 255, 255, 0.95);
        color: #333;
        padding: 25px 30px;
        border-radius: 10px;
        width: calc(50% - 20px);
        max-width: 250px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .stat-box:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        font-size: 2.5rem;
        color: #ff970d;
        margin-bottom: 15px;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    .stat-label {
        font-size: 1rem;
        color: #666;
        font-weight: 500;
    }

    .video-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }

    .video-container {
        position: relative;
        width: 90%;
        max-width: 900px;
        aspect-ratio: 16/9;
    }

    .video-container iframe {
        width: 100%;
        height: 100%;
        border: none;
        border-radius: 10px;
    }

    .close-button {
        position: absolute;
        top: -50px;
        right: 0;
        background: white;
        color: #333;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 1.5rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .close-button:hover {
        background: #f0f0f0;
        transform: scale(1.1);
    }

    @media (max-width: 768px) {
        .hotel-motto {
            font-size: 1.8rem;
        }

        .stat-box {
            width: 100%;
        }

        .video-container {
            width: 95%;
        }

        .close-button {
            top: -40px;
            width: 35px;
            height: 35px;
            font-size: 1.2rem;
        }
		 .play-button {
        width: 5rem;
        height: 100px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin: 30px auto;
        transition: all 0.3s ease;
        box-shadow: 0 0 30px rgba(255, 255, 255, 0.3);
    }

    }
	.stats-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
}

.stat-box {
    background: rgba(255, 255, 255, 0.95);
    color: #333;
    padding: 20px;
    border-radius: 10px;
    width: calc(50% - 15px);  /* ✅ 2 box per row */
    max-width: 200px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.stat-box:hover {
    transform: translateY(-3px);
}

.stat-icon {
    font-size: 1.8rem;
    color: #ff970d;
    margin-bottom: 10px;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: bold;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.95rem;
    color: #555;
}

@media (max-width: 480px) {
    .stat-box {
        width: calc(50% - 10px);
        padding: 15px;
    }

    .stat-icon {
        font-size: 1.5rem;
    }

    .stat-number {
        font-size: 1.5rem;
    }

    .stat-label {
        font-size: 0.85rem;
    }
}

</style>

<section class="hotel-section">
    <h1 class="hotel-motto">
        Our Motto Is To Ensure<br>Your Relaxation And Indemnity
    </h1>

    <div class="play-button" onclick="openVideo()"></div>

    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-icon"><i class="fas fa-bed"></i></div>
            <div class="stat-number" data-target="16">0</div>
            <div class="stat-label">Rooms Available</div>
        </div>

        <div class="stat-box">
            <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
            <div class="stat-number" data-target="40" data-plus="true">0</div>
            <div class="stat-label">Hotel Staffs</div>
        </div>

        <div class="stat-box">
            <div class="stat-icon"><i class="fas fa-face-smile"></i></div>
            <div class="stat-number" data-target="500" data-plus="true">0</div>
            <div class="stat-label">Happy Clients</div>
        </div>

        <div class="stat-box">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-number" data-target="24">0</div>
            <div class="stat-label">Hours Support</div>
        </div>
    </div>
</section>

<!-- Video Modal -->
<div class="video-modal" id="videoModal">
    <div class="video-container">
        <button class="close-button" onclick="closeVideo()">&times;</button>
        <iframe id="videoFrame" src="" allowfullscreen></iframe>
    </div>
</div>

<script>
    function animateCounters() {
        const counters = document.querySelectorAll('[data-target]');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const increment = target / 100;
            const showPlus = counter.getAttribute('data-plus') === "true";
            let current = 0;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                counter.textContent = Math.floor(current) + (showPlus ? '+' : '');
            }, 20);
        });
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    observer.observe(document.querySelector('.stats-container'));

    function openVideo() {
        const modal = document.getElementById('videoModal');
        const videoFrame = document.getElementById('videoFrame');
        videoFrame.src = './images/hotel_video.mp4';
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeVideo() {
        const modal = document.getElementById('videoModal');
        const videoFrame = document.getElementById('videoFrame');
        modal.style.display = 'none';
        videoFrame.src = '';
        document.body.style.overflow = 'auto';
    }

    document.getElementById('videoModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeVideo();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeVideo();
        }
    });

    window.addEventListener('load', () => {
        const rect = document.querySelector('.stats-container').getBoundingClientRect();
        const isVisible = rect.top < window.innerHeight && rect.bottom > 0;
        if (isVisible) {
            animateCounters();
        }
    });
</script>


		<!-- Testimonials -->
		<style>
			.testmonial{
				 background-color: #fff;
			}.testimonials
{
	padding-top: 117px;
	padding-bottom: 10px !important;
}
		</style>

		<section class="testimonials" data-aos="fade-up">
		 <div class="text-center mb-5 co-md-1l" style="margin-bottom: 20px;">
      <h6 style="font-size: 16px; color: #999; text-transform: uppercase; letter-spacing: 1px;">Testimonial</h6>
      <h2 style="font-size: 36px; font-weight: bold; font-family: 'Bitter', serif;">Happy Customers Say</h2>
	  
    </div>
  <div class="container">
    <!-- Section Headings -->
   
	

            <!-- Testimonials Slider -->
            <div class="owl-carousel owl-theme test_slider">

              <!-- Slide 1 -->
              <div class="test_slider_item text-center" data-aos="fade-right" data-aos-delay="100">
                <div class="rating rating_5 d-flex flex-row align-items-start justify-content-center">
                  <i></i><i></i><i></i><i></i><i></i>
                </div>
                <div class="testimonial_title"><a href="#">Perfect Stay</a></div>
                <div class="testimonial_text">
                  <p>SumanGala Stay & Resturant at Ayodhya offers comfortable stay, great service...</p>
                </div>
                <div class="testimonial_image"><img src="./images/img1/user.jpg" alt=""></div>
           <div class="testimonial_author"><a href="#">Roshan Patel</a>, Lucknow</div>

              </div>

              <!-- Slide 2 -->
              <div class="test_slider_item text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="rating rating_5 d-flex flex-row align-items-start justify-content-center">
                  <i></i><i></i><i></i><i></i><i></i>
                </div>
                <div class="testimonial_title"><a href="#">Nice place</a></div>
                <div class="testimonial_text">
                  <p>Our recent experience at SumanGala Stay & Restaurant exceeded all expectations in every possible way.</p>
                </div>
                <div class="testimonial_image"><img src="./images/img1/user1.jpg" alt=""></div>
           <div class="testimonial_author"><a href="#">Riya Tiwari</a>, Varanasi</div>

              </div>

              <!-- Slide 3 -->
              <div class="test_slider_item text-center" data-aos="fade-left" data-aos-delay="300">
                <div class="rating rating_5 d-flex flex-row align-items-start justify-content-center">
                  <i></i><i></i><i></i><i></i><i></i>
                </div>
                <div class="testimonial_title"><a href="#">We loved it</a></div>
                <div class="testimonial_text">
                  <p>SumanGala Stay & Resturant offers friendly service, and convenient location...</p>
                </div>
                <div class="testimonial_image"><img src="./images/img1/user2.jpg" alt=""></div>
                <div class="testimonial_author"><a href="#">Suraj Gupta</a>, Gorakhpur</div>
              </div>

            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>


		<script>
			<script>
  $(document).ready(function(){
    $(".gallery_slider").owlCarousel({
      loop: true,
      margin: 20,
      nav: true,
      dots: true,
      autoplay: true,
      autoplayTimeout: 3000,
      autoplayHoverPause: true,
      responsive:{
        0:{ items:1 },
        600:{ items:2 },
        1000:{ items:3 }
      }
    });
  });
</script>

		</script>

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
	<script src="plugins/colorbox/jquery.colorbox-min.js"></script>
	<script src="js/custom.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

</body>

</html>