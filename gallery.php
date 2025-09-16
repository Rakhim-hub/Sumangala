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
<link href="https://fonts.googleapis.com/css2?family=Oleo+Script&family=Lobster&display=swap" rel="stylesheet">

	<!-- Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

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

<style>
  .menu
{
	position: fixed;
	top: 0;
	left: 0;
	width: 100vw;
	height: 100vh;
	z-index: 101;
	background: rgba(255,255,255,0.93);
	visibility: hidden;
	opacity: 0;
}
.menu.active
{
	visibility: visible;
	opacity: 1;
}
.menu_content
{
	padding-right: 30px;
	padding-top: 170px;
}
.menu_close
{
	position: absolute;
	top: 50px;
	right: 30px;
	cursor: pointer;
	z-index: 1;
}
.menu_close i
{
	font-size: 24px;
	color: #121212;
}
.menu_close:hover i
{
	color: #ff5e00;
}
.menu_nav ul li:not(:last-of-type)
{
	margin-bottom: 5px;
}
.menu_nav ul li a
{
	font-weight: 700;
	font-size: 36px;
	color: #121212;
	line-height: 1.2;
}
.menu_nav ul li a:hover
{
	color: #ff5e00;
}
.menu_nav ul li a span
{
	color: #690772;
}
.menu_extra
{
	position: absolute;
	right: 30px;
	bottom: 30px;
}
.menu_book
{
	display: none;
	margin-top: 50px;
}
.menu_book a
{
	display: inline-block;
	position: relative;
	font-size: 14px;
	font-weight: 500;
	color: rgba(0,0,0,0.5);
}
.menu_book a::after
{
	display: block;
	position: absolute;
	bottom: 1px;
	left: 0;
	width: 100%;
	height: 1px;
	background: rgba(0,0,0,0.62);
	content: '';
	-webkit-transition: all 200ms ease;
	-moz-transition: all 200ms ease;
	-ms-transition: all 200ms ease;
	-o-transition: all 200ms ease;
	transition: all 200ms ease;
}
.menu_book a:hover
{
	color: #ff5e00;
}
.menu_book a:hover::after
{
	background: #ff5e00;
}
.menu_phone
{
	margin-top: 10px;
}
.menu_phone span
{
	font-size: 16px;
	font-weight: 500;
	color: rgba(0,0,0,0.5);
	margin-left: 9px;
}

</style>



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
   <!-- Home -->

   <!-- Hero Banner Section for Gallery -->
<div class="position-relative" style="height: 400px; background: url('images/rammandir.jpg') center center / cover no-repeat;" data-aos="fade-up" data-aos-delay="100">
  <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.5);">
    <div class="d-flex justify-content-center align-items-center h-100 text-white text-center">
      <div>
      <div class="home-sub"> Home / Gallery</div>
								<div class="home_title">Our Gallery</div>
      </div>
    </div>
  </div>
</div>

<!-- Filter Buttons -->
<div class="container text-center my-4" data-aos="fade-right" data-aos-delay="100">
  <button class="filter-btn active" data-filter="all">All Gallery</button>
  <button class="filter-btn" data-filter="reception">Reception</button>
  <button class="filter-btn" data-filter="rooms">Delux Rooms/Rooms</button>
  <button class="filter-btn" data-filter="banquet">Banquet Hall</button>
  <button class="filter-btn" data-filter="diamond">All New Diamond Hall</button>
</div>

<!-- Masonry Grid -->
<div class="gallery-grid container" data-aos="fade-left" data-aos-delay="100">
  <div class="gallery-item reception"><img src="./images/img2/header-bg.jpg" alt="Reception 1" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item rooms"><img src="images/rammandir.jpg" alt="Room 1" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item banquet"><img src="./images/img2/header-bg1.jpg" alt="Banquet 1" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="./images/img2/SS&R.jpg" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item reception"><img src="images/ramjiimg.jpg" alt="Reception 2" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item rooms"><img src="./images/img2/header-bg2.jpg" alt="Room 2"onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item banquet"><img src="./images/img2/sitting2.jpg" alt="Banquet 2" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="./images/img2/event.jpg" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="./images/img2/footer/footer7.jpg" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="./images/img2/footer/footer.jpg" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="images/hanuman_ghari.jpg" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="images/garden.jpg" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="images/ghat.jpg" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="./images/img1/welcome3.jpg" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="./images/img1/welcome.jpg" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="./images/img1/welcome2.jpg" alt="Diamond Hall"onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="./images/img2/gallery3.jpg" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
  <div class="gallery-item diamond"><img src="./images/img2/logo.png" alt="Diamond Hall" onclick="openFullscreen(this)" style="cursor: pointer;"></div>
</div>

<!-- CSS Styles -->
<style>
.gallery-grid {
  column-count: 4;
  column-gap: 15px;
}
.gallery-item {
  break-inside: avoid;
  margin-bottom: 15px;
  transition: transform 0.3s ease;
}
.gallery-item img {
  width: 100%;
  border-radius: 8px;
  display: block;
}
.gallery-item img:hover {
  transform: scale(1.03);
}
@media (max-width: 992px) {
  .gallery-grid { column-count: 3; }
}
@media (max-width: 768px) {
  .gallery-grid { column-count: 2; }
}
@media (max-width: 576px) {
  .gallery-grid { column-count: 1; }
}
.filter-btn {
  background: none;
  border: 1px solid #ccc;
  padding: 8px 16px;
  margin: 5px;
  cursor: pointer;
  border-radius: 5px;
  font-weight: bold;
}
.filter-btn.active, .filter-btn:hover {
  background-color: #ff5e00;
  color: white;
}
</style>

<!-- Filter Script -->
<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const filter = btn.dataset.filter;
    document.querySelectorAll('.gallery-item').forEach(item => {
      if (filter === 'all' || item.classList.contains(filter)) {
        item.style.display = 'block';
      } else {
        item.style.display = 'none';
      }
    });
  });
});

// images zoom
function openFullscreen(img) {
    // Create overlay
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.9);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        cursor: pointer;
    `;
    
    // Create fullscreen image
    const fullImg = document.createElement('img');
    fullImg.src = img.src;
    fullImg.style.cssText = `
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
    `;
    
    overlay.appendChild(fullImg);
    document.body.appendChild(overlay);
    
    // Close on click
    overlay.onclick = () => document.body.removeChild(overlay);
}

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
</body>

</html>