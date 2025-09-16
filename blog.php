<!DOCTYPE html>
<html lang="en">
<head>
<title>Blog</title>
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
<link rel="stylesheet" type="text/css" href="styles/blog.css">
<link rel="stylesheet" type="text/css" href="styles/blog_responsive.css">
<!-- AOS CSS -->
 <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

 <!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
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

	<div class="home" data-aos="fade-in">
	<div class="background_image" style="background-image:url(images/img2/gallery1.jpg)"></div>
	<div class="home_container">
		<div class="container">
			<div class="row">
				<div class="col">
					<div class="home_content text-center" data-aos="fade-up" data-aos-delay="100">
						<div class="home_title">Blog</div>
						<div class="booking_form_container" data-aos="zoom-in" data-aos-delay="200">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Blog -->
<div class="blog">
	<div class="container">
		<div class="row">

			<!-- Blog Posts -->
			<div class="col-lg-9">
				<div class="blog_posts">

					<!-- Blog Post 1 -->
					<div class="blog_post" data-aos="fade-up" data-aos-delay="100">
						<div class="blog_post_image">
							<img src="images/img2/sitting2.jpg" alt="">
							<div class="blog_post_date"><a href="#">Oct 20, 2018</a></div>
						</div>
						<div class="blog_post_content">
							<div class="blog_post_title"><a href="#">Luxury Redefined at Our Hotel</a></div>
							<!-- Info + Text -->
							<div class="blog_post_info">
								<ul class="d-flex flex-row align-items-start justify-content-start flex-wrap">
									<li><img src="images/icon_4.png" alt=""><a href="#">News</a></li>
									<li><img src="images/icon_5.png" alt=""><a href="#">21 Likes</a></li>
									<li><img src="images/icon_6.png" alt=""><a href="#">602 views</a></li>
									<li><img src="images/icon_7.png" alt=""><a href="#">1 min</a></li>
									<li><img src="images/icon_8.png" alt=""><a href="#">3 comments</a></li>
								</ul>
							</div>
							<div class="blog_post_text"><p>Experience a stay like never before...</p></div>
							<div class="button blog_post_button"><a href="#">Read More</a></div>
						</div>
					</div>

					<!-- Blog Post 2 -->
					<div class="blog_post" data-aos="fade-up" data-aos-delay="200">
						<div class="blog_post_image">
							<img src="images/img2/room7.jpg" alt="">
							<div class="blog_post_date"><a href="#">Oct 20, 2018</a></div>
						</div>
						<div class="blog_post_content">
							<div class="blog_post_title"><a href="#">How to book your stay</a></div>
							<div class="blog_post_info">
								<ul class="d-flex flex-row align-items-start justify-content-start flex-wrap">
									<li><img src="images/icon_4.png" alt=""><a href="#">News</a></li>
									<li><img src="images/icon_5.png" alt=""><a href="#">21 Likes</a></li>
									<li><img src="images/icon_6.png" alt=""><a href="#">602 views</a></li>
									<li><img src="images/icon_7.png" alt=""><a href="#">1 min</a></li>
									<li><img src="images/icon_8.png" alt=""><a href="#">3 comments</a></li>
								</ul>
							</div>
							<div class="blog_post_text"><p>Booking your stay at Sumangala...</p></div>
							<div class="button blog_post_button"><a href="#">Read More</a></div>
						</div>
					</div>

					<!-- Blog Post 3 -->
					<div class="blog_post" data-aos="fade-up" data-aos-delay="300">
						<div class="blog_post_image">
							<img src="images/img2/sitting.jpg" alt="">
							<div class="blog_post_date"><a href="#">Oct 20, 2018</a></div>
						</div>
						<div class="blog_post_content">
							<div class="blog_post_title"><a href="#">Productive Team Meeting</a></div>
							<div class="blog_post_info">
								<ul class="d-flex flex-row align-items-start justify-content-start flex-wrap">
									<li><img src="images/icon_4.png" alt=""><a href="#">News</a></li>
									<li><img src="images/icon_5.png" alt=""><a href="#">21 Likes</a></li>
									<li><img src="images/icon_6.png" alt=""><a href="#">602 views</a></li>
									<li><img src="images/icon_7.png" alt=""><a href="#">1 min</a></li>
									<li><img src="images/icon_8.png" alt=""><a href="#">3 comments</a></li>
								</ul>
							</div>
							<div class="blog_post_text"><p>Looking for a refreshing way to boost team morale...</p></div>
							<div class="button blog_post_button"><a href="#">Read More</a></div>
						</div>
					</div>

					<!-- Page Nav -->
					<div class="page_nav" data-aos="fade-up" data-aos-delay="400">
						<ul class="d-flex flex-row align-items-start justify-content-start">
							<li class="active"><a href="#">01.</a></li>
							<li><a href="#">02.</a></li>
							<li><a href="#">03.</a></li>
						</ul>
					</div>

				</div>
			</div>

			<!-- Sidebar -->
			<div class="col-lg-3" data-aos="fade-left" data-aos-delay="500">
				<div class="sidebar">

					<!-- Search -->
					<div class="sidebar_search" data-aos="fade-up" data-aos-delay="100">
						<form action="#" class="sidebar_search_form">
							<input type="text" class="sidebar_search_input" placeholder="Keyword" required="required">
							<button class="sidebar_search_button">Search</button>
						</form>
					</div>

					<!-- Recent Posts -->
					<div class="recent_posts" data-aos="fade-up" data-aos-delay="200">
						<div class="sidebar_title"><h4>Recent Posts</h4></div>
						<div class="sidebar_list">
							<ul>
								<li><a href="#">Featured Product</a></li>
								<li><a href="#">Standard Post</a></li>
								<li><a href="#">Gallery Post</a></li>
								<li><a href="#">Video Post</a></li>
								<li><a href="#">Audio Post</a></li>
							</ul>
						</div>
					</div>

					<!-- Categories -->
					<div class="categories" data-aos="fade-up" data-aos-delay="300">
						<div class="sidebar_title"><h4>Categories</h4></div>
						<div class="sidebar_list">
							<ul>
								<li><a href="#">News</a></li>
								<li><a href="#">Hotel</a></li>
								<li><a href="#">Vacation</a></li>
							</ul>
						</div>
					</div>

					<!-- Tags -->
					<div class="tags" data-aos="fade-up" data-aos-delay="400">
						<div class="sidebar_title"><h4>Tags</h4></div>
						<div class="tags_container">
							<ul class="d-flex flex-row align-items-start justify-content-start flex-wrap">
								<li><a href="#">news</a></li>
								<li><a href="#">hotel</a></li>
								<li><a href="#">vacation</a></li>
								<li><a href="#">reservation</a></li>
								<li><a href="#">booking</a></li>
								<li><a href="#">video</a></li>
								<li><a href="#">clients</a></li>
								<li><a href="#">reviews</a></li>
								<li><a href="#">destinations</a></li>
								<li><a href="#">swimming pool</a></li>
							</ul>
						</div>
					</div>

					<!-- Special Offer -->
					<div class="special_offer" data-aos="zoom-in" data-aos-delay="500">
						<div class="background_image" style="background-image:url(images/special_offer.jpg)"></div>
						<div class="special_offer_container text-center">
							<div class="special_offer_title">Special Offer</div>
							<div class="special_offer_subtitle">Family Room</div>
							<div class="button special_offer_button"><a href="#">Book now</a></div>
						</div>
					</div>

				</div>
			</div>

		</div>
	</div>
</div>

	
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
<script src="js/blog.js"></script>
</body>
</html><!DOCTYPE html>
<html lang="en">
<head>
<title>Blog</title>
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
<link rel="stylesheet" type="text/css" href="styles/blog.css">
<link rel="stylesheet" type="text/css" href="styles/blog_responsive.css">
</head>
<body>

<div class="super_container">
	
	<!-- Header -->

		<?php
		include 'includes/functions.inc.php';
		renderHeader();
		?>

	<!-- Home -->

	<div class="home">
		<div class="background_image" style="background-image:url(images/img2/gallery1.jpg)"></div>
		<div class="home_container">
			<div class="container">
				<div class="row">
					<div class="col">
						<div class="home_content text-center">
							<div class="home_title">Blog</div>
							<div class="booking_form_container">
								<form action="#" class="booking_form" id="booking_form">
									<div class="d-flex flex-xl-row flex-column align-items-start justify-content-start">
										<div class="booking_input_container d-flex flex-row align-items-start justify-content-start flex-wrap">
											<div><input type="text" class="datepicker booking_input booking_input_a booking_in" placeholder="Check in" required="required"></div>
											<div><input type="text" class="datepicker booking_input booking_input_a booking_out" placeholder="Check out" required="required"></div>
											<div><input type="number" class="booking_input booking_input_b" placeholder="Children" required="required"></div>
											<div><input type="number" class="booking_input booking_input_b" placeholder="Room" required="required"></div>
										</div>
										<div><button class="booking_button trans_200">Book Now</button></div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Blog -->

	<div class="blog">
		<div class="container">
			<div class="row">
				
				<!-- Blog Posts -->
				<div class="col-lg-9">
					<div class="blog_posts">
						
						<!-- Blog Post -->
						<div class="blog_post">
							<div class="blog_post_image">
								<img src="images/img2/sitting2.jpg" alt="">
								<div class="blog_post_date"><a href="#">Oct 20, 2018</a></div>
							</div>
							<div class="blog_post_content">
								<div class="blog_post_title"><a href="#"> Luxury Redefined at Our Hotel</a></div>
								<div class="blog_post_info">
									<ul class="d-flex flex-row align-items-start justify-content-start flex-wrap">
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_4.png" alt="">
											<a href="#">News</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_5.png" alt="">
											<a href="#">21 Likes</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_6.png" alt="">
											<a href="#">602 views</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_7.png" alt="">
											<a href="#">1 min</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_8.png" alt="">
											<a href="#">3 comments</a>
										</li>
									</ul>
								</div>
								<div class="blog_post_text" style="text-align:jsutify;">
									<p>Experience a stay like never before at Sumangala Stay & Restaurant, where luxury meets comfort in every detail. From our elegant rooms and personalized service to world-class dining and serene surroundings, we ensure your stay is as memorable as it is relaxing.

Whether you're here for business or leisure, our hotel offers the perfect balance of modern convenience and coastal charm. Enjoy complimentary breakfast, seamless check-in, and 24/7 hospitality that puts your needs first. Come as a guest, leave as family—your perfect getaway starts here.</p>
								</div>
								<div class="button blog_post_button"><a href="#">Read More</a></div>
							</div>
						</div>

						<!-- Blog Post -->
						<div class="blog_post">
							<div class="blog_post_image">
								<img src="images/img2/room7.jpg" alt="">
								<div class="blog_post_date"><a href="#">Oct 20, 2018</a></div>
							</div>
							<div class="blog_post_content">
								<div class="blog_post_title"><a href="#">How to book your stay</a></div>
								<div class="blog_post_info">
									<ul class="d-flex flex-row align-items-start justify-content-start flex-wrap">
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_4.png" alt="">
											<a href="#">News</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_5.png" alt="">
											<a href="#">21 Likes</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_6.png" alt="">
											<a href="#">602 views</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_7.png" alt="">
											<a href="#">1 min</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_8.png" alt="">
											<a href="#">3 comments</a>
										</li>
									</ul>
								</div>
								<div class="blog_post_text" style="text-align:jsutify;">
									<p>
										Booking your stay at Sumangala Stay & Restaurant is simple, seamless, and just a few clicks away! Whether you're planning a romantic getaway, a family vacation, or a quick weekend escape, we’ve made the process effortless. Visit our website, browse through our cozy and elegant room options, check availability for your preferred dates, and confirm your reservation instantly. Need help? Our support team is always ready to assist you with personalized recommendations and special requests. 
										Experience a smooth and stress-free booking journey — your perfect stay starts here!
									</p>
								</div>
								<div class="button blog_post_button"><a href="#">Read More</a></div>
							</div>
						</div>

						<!-- Blog Post -->
						<div class="blog_post">
							<div class="blog_post_image">
								<img src="images/img2/sitting.jpg" alt="">
								<div class="blog_post_date"><a href="#">Oct 20, 2018</a></div>
							</div>
							<div class="blog_post_content">
								<div class="blog_post_title"><a href="#">Productive Team Meeting</a></div>
								<div class="blog_post_info">
									<ul class="d-flex flex-row align-items-start justify-content-start flex-wrap">
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_4.png" alt="">
											<a href="#">News</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_5.png" alt="">
											<a href="#">21 Likes</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_6.png" alt="">
											<a href="#">602 views</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_7.png" alt="">
											<a href="#">1 min</a>
										</li>
										<li class="d-flex flex-row align-items-center justify-content-start">
											<img src="images/icon_8.png" alt="">
											<a href="#">3 comments</a>
										</li>
									</ul>
								</div>
								<div class="blog_post_text" style="text-align:jsutify;">
									<p>Looking for a refreshing way to boost team morale and productivity? At Sumangala Stay & Restaurant, we offer the perfect setting for corporate meetings with a twist—by the beach! Imagine discussing strategies with the calming sound of waves in the background and scenic ocean views inspiring creative ideas.Our beachside conference spaces are fully equipped with modern amenities, high-speed Wi-Fi, and customizable seating arrangements to suit your team’s needs. Add gourmet meals, comfortable accommodations, and team-building activities to the mix—and you've got the ultimate productive retreat. Plan your next meeting with us and redefine the way you work!</p>
								</div>
								<div class="button blog_post_button"><a href="#">Read More</a></div>
							</div>
						</div>

						<!-- Page Nav -->
						<div class="page_nav">
							<ul class="d-flex flex-row align-items-start justify-content-start">
								<li class="active"><a href="#">01.</a></li>
								<li><a href="#">02.</a></li>
								<li><a href="#">03.</a></li>
							</ul>
						</div>

					</div>
				</div>

				<!-- Sidebar -->
				<div class="col-lg-3">
					<div class="sidebar">
						
						<!-- Search -->
						<div class="sidebar_search">
							<form action="#" class="sidebar_search_form" id="sidebar_saerch_form">
								<input type="text" class="sidebar_search_input" placeholder="Keyword" required="required">
								<button class="sidebar_search_button">Search</button>
							</form>
						</div>

						<!-- Recent Posts -->
						<div class="recent_posts">
							<div class="sidebar_title"><h4>Recent Posts</h4></div>
							<div class="sidebar_list">
								<ul>
									<li><a href="#">Featured Product</a></li>
									<li><a href="#">Standard Post</a></li>
									<li><a href="#">Gallery Post</a></li>
									<li><a href="#">Video Post</a></li>
									<li><a href="#">Audio Post</a></li>
								</ul>
							</div>
						</div>

						<!-- Categories -->
						<div class="categories">
							<div class="sidebar_title"><h4>Categories</h4></div>
							<div class="sidebar_list">
								<ul>
									<li><a href="#">News</a></li>
									<li><a href="#">Hotel</a></li>
									<li><a href="#">Vacation</a></li>
								</ul>
							</div>
						</div>

						<!-- Tags -->
						<div class="tags">
							<div class="sidebar_title"><h4>Tags</h4></div>
							<div class="tags_container">
								<ul class="d-flex flex-row align-items-start justify-content-start flex-wrap">
									<li><a href="#">news</a></li>
									<li><a href="#">hotel</a></li>
									<li><a href="#">vacation</a></li>
									<li><a href="#">reservation</a></li>
									<li><a href="#">booking</a></li>
									<li><a href="#">video</a></li>
									<li><a href="#">clients</a></li>
									<li><a href="#">reviews</a></li>
									<li><a href="#">destinations</a></li>
									<li><a href="#">swimming pool</a></li>
								</ul>
							</div>
						</div>

						<!-- Special Offer -->
						<div class="special_offer">
							<div class="background_image" style="background-image:url(images/special_offer.jpg)"></div>
							<div class="special_offer_container text-center">
								<div class="special_offer_title">Special Offer</div>
								<div class="special_offer_subtitle">Family Room</div>
								<div class="button special_offer_button"><a href="#">Book now</a></div>
							</div>
						</div>

					</div>
				</div>

			</div>
		</div>
	</div>

	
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
<script src="js/blog.js"></script>
</body>
</html>