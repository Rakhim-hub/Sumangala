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
 <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
 

	<!-- Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Oleo+Script&family=Lobster&display=swap" rel="stylesheet">

 <!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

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
		<!-- Header -->

		<?php
		include 'includes/functions.inc.php';
		renderHeader();
		?>

		<!-- Home -->

		<div class="home">
			<div class="background_image" style="background-image:url(./images/rammandir.jpg)"></div>
			<div class="home_container">
				<div class="container">
					<div class="row">
						<div class="col">
							<div class="home_content text-center">
								
								<div class="home-sub"> Home / About Us</div>
								<div class="home_title">About us</div>
								<div class="booking_form_container">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- About -->

		<style>
			.about-section {
  padding: 60px 20px;
  background-color: #fff;
}

.about-container {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-start;
  justify-content: center;
  max-width: 1200px;
  margin: 0 auto;
  gap: 40px;
}

.about-text {
  flex: 1;
  min-width: 300px;
}

.about-text h2 {
  font-size: 32px;
  color: #222;
  white-space: nowrap; /* Make heading single line */
  margin-bottom: 20px;
}

.about-text p {
  font-size: 16px;
  line-height: 1.7;
  color: #444;
}

.about-image {
  flex: 1;
  min-width: 300px;
  transition: transform 0.3s ease;
}

.about-image img {
  width: 100%;
  height: 550px;
  border-radius: 10px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1); /* Box shadow */
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.about-image img:hover {
  transform: scale(1.03); /* Subtle zoom on hover */
  box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15); /* Stronger shadow on hover */
}

  @media (max-width: 768px) {
    .about-text h2 {
      font-size: 24px; /* small screen ke liye font size chhota */
      line-height: 1.3;
      text-align: center; /* optional: center alignment for better appearance */
    }
  }

  @media (max-width: 480px) {
    .about-text h2 {
      font-size: 20px;
    }
  }
		</style>

		<!-- About Section -->
<section class="about-section">
  <div class="about-container">
    <div class="about-text" data-aos="fade-left">
      <h2>Sumangala Stay & Restaurants</h2>
      <p>
        One of the finest hotels in the holy city of Ayodhya, “Hotel Sumangala Stay and Restaurant” has carved a distinct identity with its quality hospitality and warm atmosphere. Established with a vision to offer comfortable, modern, and affordable accommodation, the hotel reflects the cultural essence and spiritual charm of Ayodhya. Located just 6.2 km from the revered Ram Mandir and 7.4 km from Faizabad Railway Station, it offers excellent accessibility for pilgrims and travelers alike.<br><br>
        The on-site restaurant serves delicious continental, and vegetarian breakfast options to suit every palate. Positioned just 5 km from Ayodhya Airport, Hotel Sumangala Stay and Restaurant not only promises comfort but also provides a strategic location for exploring nearby attractions like Ram Janmabhoomi, Ghanta Ghar, Guptar Ghat, Gulab Bari Garden, and Company Garden.<br><br>
        Whether you're here for a pilgrimage, family trip, or leisure visit, the hotel offers a home-like environment combined with professionalism and charm, making it a perfect choice in Ayodhya.
      </p>
    </div>
    <div class="about-image" data-aos="fade-right">
      <img src="images/ramjiimg.jpg" alt="Ramji_img" />
    </div>
  </div>
</section>

				
				<!-- Circular Badge -->
				<!-- <div class="experience-badge" data-aos="fade-up" data-aos-delay="700">
					<span>Start from 2025 April</span>
				</div>
			</div>
		</div>
	</div>
</div> -->


	<!-- CSS -->
<style>
  .stats-section {
    padding: 40px 0;
    background: #f7f7f7;
    text-align: center;
  }

  .container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
  }

  .stat-card {
    background-color: white;
    border: 1px solid #ddd;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    padding: 30px 40px;
    border-radius: 10px;
    width: 200px;
    transition: transform 0.3s;
  }

  .stat-card:hover {
    transform: translateY(-5px);
  }

  .stat-card h2 {
    font-size: 36px;
    color: #ff5e00;
    margin-bottom: 10px;
  }

  .stat-card p {
    font-size: 15px;
    color: #555;
	font-family: "Bitter", serif;
 
  font-weight: bold;
  
  animation: zoomOutBottom 2s ease-out;
  }
</style>	
    
<!-- Milestones Section -->
<section class="stats-section">
  <div class="container">
    <div class="stat-card" data-aos="fade-left">
	<i class="fas fa-bed" style="font-size: 36px; color: #ff5e00;"></i>	
	<h2 class="counter" data-target="16">0</h2>
      <p>Rooms available</p>
    </div>
    <div class="stat-card" data-aos="fade-up">
	<i class="fas fa-user-tie" style="font-size: 36px; color: #ff5e00;"></i>	
      <h2 class="counter" data-target="40">0</h2>
      <p>Hotel Staff</p>
    </div>
    <div class="stat-card" data-aos="fade-up">
		<i class="fas fa-face-smile" style="font-size: 36px; color: #ff5e00;"></i>	
      <h2 class="counter" data-target="500">0</h2>
      <p>Happy Clients</p>
    </div>
   <div class="stat-card" data-aos="fade-right">
  <i class="fas fa-clock" style="font-size: 36px; color: #ff5e00;"></i>	
  <h2 class="counter" data-target="24">0</h2>
  <p>Hours Support</p>
</div>

</div>
</section>



<!-- JavaScript (place just before </body>) -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll('.counter');

    counters.forEach(counter => {
      const updateCount = () => {
        const target = +counter.getAttribute('data-target');
        const count = +counter.innerText;
        const increment = target / 100;

        if (count < target) {
          counter.innerText = Math.ceil(count + increment);
          setTimeout(updateCount, 15); // Adjust speed here
        } else {
          counter.innerText = target.toLocaleString();
        }
      };

      updateCount();
    });
  });
   const counters = document.querySelectorAll('.counter');

  counters.forEach(counter => {
    const updateCount = () => {
      const target = +counter.getAttribute('data-target');
      const count = +counter.innerText;
      const speed = 200; // lower = faster

      const increment = target / speed;

      if(count < target) {
        counter.innerText = Math.ceil(count + increment);
        setTimeout(updateCount, 20);
      } else {
        counter.innerText = target;
      }
    };

    updateCount();
  });
</script>



		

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