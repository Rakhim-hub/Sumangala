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
			<div class="background_image" style="background-image:url(images/about.jpg)"></div>
			<div class="home_container">
				<div class="container">
					<div class="row">
						<div class="col">
							<div class="home_content text-center">
								<div class="home_title">About us</div>
								<div class="booking_form_container">
									<form action="#" class="booking_form" id="booking_form">
										<div
											class="d-flex flex-xl-row flex-column align-items-start justify-content-start">
											<div
												class="booking_input_container d-flex flex-row align-items-start justify-content-start flex-wrap">
												<div><input type="text"
														class="datepicker booking_input booking_input_a booking_in"
														placeholder="Check in" required="required"></div>
												<div><input type="text"
														class="datepicker booking_input booking_input_a booking_out"
														placeholder="Check out" required="required"></div>
												<div><input type="number" class="booking_input booking_input_b"
														placeholder="Children" required="required"></div>
												<div><input type="number" class="booking_input booking_input_b"
														placeholder="Room" required="required"></div>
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

		<!-- About -->

		<style>
			.about-gallery {
				flex: 1 1 45%;
				display: grid;
				gap: 10px;
				grid-template-columns: repeat(2, 1fr);
				max-width: 500px;
				/* Set based on your layout */
				margin-top: -70px;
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

			@media (max-width: 768px) {
				.about-gallery {
					grid-template-columns: 1fr;
				}

				.about-gallery img {
					height: 200px;
				}
			}

			/* Circular badge in center */
			.experience-badge {
				position: absolute;
				top: 43%;
				left: 50%;
				transform: translate(-50%, -50%) rotate(-15deg);
				background: #fff;
				border: 3px solid #f07c3e;
				border-radius: 50%;
				width: 120px;
				height: 120px;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 11px;
				color: #f07c3e;
				font-weight: bold;
				text-align: center;
				box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
			}

			.experience-badge span {
				font-size: 10px;
				text-align: center;
				font-weight: bold;
				color: #ffa37b;
				animation: rotateText 8s linear infinite;
			}

			/* Rotation animation */
			@keyframes rotateText {
				0% {
					transform: rotate(0deg);
				}

				100% {
					transform: rotate(360deg);
				}
			}

			/*  */
		</style>
		<div class="about">
			<div class="container">
				<div class="row">
					<div class="col-lg-6">
						<div class="about_title">
							<h2> Sumangala Stay & Resturants, 10 years of excellence</h2>
						</div>
					</div>
				</div>
				<div class="row about_row">

					<!-- About Content -->
					<div class="col-lg-6">
						<div class="about_content">
							<div class="about_text">
								<p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia
									Curae; Suspendisse nec faucibus velit. Quisque eleifend orci ipsum, a bibendum lacus
									suscipit sit. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices
									posuere cubilia Curae; Suspendisse nec faucibus velit. Quisque eleifend orci ipsum,
									a bibendum lacus suscipit sit. Vestibulum ante ipsum primis in faucibus orci luctus
									et ultrices posuere cubilia Curae; Suspendisse nec faucibus velit.</p>
							</div>
							<div class="about_sig"><img src="images/sig.png" alt=""></div>
						</div>
					</div>

					<!-- About Images -->
					<div class="about-gallery">
						<img src="images/booking.jpg" alt="" />
						<img src="images/booking_1.jpg" alt="" />
						<img src="images/booking_2.jpg" alt="" />
						<img src="images/booking_3.jpg" alt="" />
						<!-- Circular Badge -->
						<div class="experience-badge">
							<span>30 YEARS OF EXPERIENCE</span>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Split Section Right -->

		<div class="split_section_right container_custom">
			<div class="container">
				<div class="row row-xl-eq-height">

					<div class="col-xl-6 order-xl-1 order-2">
						<div class="split_section_image">
							<div class="background_image" style="background-image:url(images/milestones.jpg)"></div>
						</div>
					</div>

					<div class="col-xl-6 order-xl-2 order-1">
						<div class="split_section_right_content">
							<div class="split_section_title">
								<h1>Luxury Resort</h1>
							</div>
							<div class="split_section_text">
								<p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia
									Curae; Suspendisse nec faucibus velit. Quisque eleifend orci ipsum, a bibendum lacus
									suscipit sit. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices
									posuere cubilia Curae; Suspendisse nec faucibus velit. Quisque eleifend orci ipsum,
									a bibendum lacus suscipit sit. Vestibulum ante ipsum primis in faucibus orci luctus
									et ultrices posuere cubilia Curae; Suspendisse nec faucibus velit. Quisque eleifend
									orci.</p>
							</div>

							<!-- Milestones -->
							<div
								class="milestones_container d-flex flex-row align-items-start justify-content-start flex-wrap">

								<!-- Milestone -->
								<div class="milestone d-flex flex-row align-items-start justify-content-start">
									<div class="milestone_content">
										<div class="milestone_counter" data-end-value="45">0</div>
										<div class="milestone_title">Rooms available</div>
									</div>
								</div>

								<!-- Milestone -->
								<div class="milestone d-flex flex-row align-items-start justify-content-start">
									<div class="milestone_content">
										<div class="milestone_counter" data-end-value="21" data-sign-after="K">0</div>
										<div class="milestone_title">Tourists this year</div>
									</div>
								</div>

								<!-- Milestone -->
								<div class="milestone d-flex flex-row align-items-start justify-content-start">
									<div class="milestone_content">
										<div class="milestone_counter" data-end-value="2">0</div>
										<div class="milestone_title">Swimming pools</div>
									</div>
								</div>

							</div>
						</div>
					</div>

				</div>
			</div>
		</div>

		<!-- Split Section Left -->

		<div class="split_section_left container_custom">
			<div class="container">
				<div class="row">
					<div class="col-xl-6">
						<div class="split_section_left_content">
							<div class="split_section_title">
								<h1>Wedding venue</h1>
							</div>
							<div class="split_section_text">
								<p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia
									Curae; Suspendisse nec faucibus velit. Quisque eleifend orci ipsum, a bibendum lacus
									suscipit sit. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices
									posuere cubilia Curae; Suspendisse nec faucibus velit. Quisque eleifend orci ipsum,
									a bibendum lacus suscipit sit. Vestibulum ante ipsum primis in faucibus orci luctus
									et ultrices posuere cubilia Curae; Suspendisse nec faucibus velit. Quisque eleifend
									orci.</p>
							</div>

							<!-- Loaders -->
							<div
								class="loaders_container d-flex flex-row align-items-start justify-content-start flex-wrap">

								<!-- Loader -->
								<div class="loader_container text-center">
									<div class="loader text-center" data-perc="0.9">
										<div class="loader_content">
											<div class="loader_title">Good Services</div>
										</div>
									</div>
								</div>

								<!-- Loader -->
								<div class="loader_container text-center">
									<div class="loader text-center" data-perc="0.8">
										<div class="loader_content">
											<div class="loader_title">Tourists</div>
										</div>
									</div>
								</div>

								<!-- Loader -->
								<div class="loader_container text-center">
									<div class="loader text-center" data-perc="1.0">
										<div class="loader_content">
											<div class="loader_title">Satisfaction</div>
										</div>
									</div>
								</div>

							</div>
						</div>
					</div>

					<!-- Loaders Image -->
					<div class="col-xl-6">
						<div class="split_section_image split_section_left_image">
							<div class="background_image" style="background-image:url(images/loaders.jpg)"></div>
						</div>
					</div>

				</div>
			</div>
		</div>

		<!-- Testimonials -->

		<div class="testimonials">
			<div class="parallax_background parallax-window" data-parallax="scroll"
				data-image-src="images/testimonials.jpg" data-speed="0.8"></div>
			<div class="testimonials_overlay"></div>
			<div class="container">
				<div class="row">
					<div class="col">
						<div class="testimonials_slider_container">

							<!-- Testimonials Slider -->
							<div class="owl-carousel owl-theme test_slider">

								<!-- Slide -->
								<div class="test_slider_item text-center">
									<div
										class="rating rating_5 d-flex flex-row align-items-start justify-content-center">
										<i></i><i></i><i></i><i></i><i></i>
									</div>
									<div class="testimonial_title"><a href="#">Perfect Stay</a></div>
									<div class="testimonial_text">
										<p>Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit
											amet tellus blandit. Etiam nec odio vestibulum est mattis effic.</p>
									</div>
									<div class="testimonial_image"><img src="images/user_1.jpg" alt=""></div>
									<div class="testimonial_author"><a href="#">Samantha Smith</a>, Greece</div>
								</div>

								<!-- Slide -->
								<div class="test_slider_item text-center">
									<div
										class="rating rating_5 d-flex flex-row align-items-start justify-content-center">
										<i></i><i></i><i></i><i></i><i></i>
									</div>
									<div class="testimonial_title"><a href="#">Nice place</a></div>
									<div class="testimonial_text">
										<p>Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit
											amet tellus blandit. Etiam nec odio vestibulum est mattis effic.</p>
									</div>
									<div class="testimonial_image"><img src="images/user_2.jpg" alt=""></div>
									<div class="testimonial_author"><a href="#">Michael Doe</a>, Italy</div>
								</div>

								<!-- Slide -->
								<div class="test_slider_item text-center">
									<div
										class="rating rating_5 d-flex flex-row align-items-start justify-content-center">
										<i></i><i></i><i></i><i></i><i></i>
									</div>
									<div class="testimonial_title"><a href="#">We loved it</a></div>
									<div class="testimonial_text">
										<p>Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit
											amet tellus blandit. Etiam nec odio vestibulum est mattis effic.</p>
									</div>
									<div class="testimonial_image"><img src="images/user_3.jpg" alt=""></div>
									<div class="testimonial_author"><a href="#">Luis Garcia</a>, Spain</div>
								</div>

							</div>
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
	<script src="js/about.js"></script>
</body>

</html>