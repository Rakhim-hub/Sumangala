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


<?php
		include 'includes/functions.inc.php';
		renderHeader();
		?>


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
	}	p a
{

	border-bottom: none !important;
	
}
  </style>
   <!-- Hero Banner Section for Gallery -->
<div class="position-relative" style="height: 400px; background: url('images/one.jpg') center center / cover no-repeat;">
  <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.5);">
    <div class="d-flex justify-content-center align-items-center h-100 text-white text-center">
      <div>
      
								<div class="home-sub"> Home / Tourist place</div>
								<div class="home_title">Tourist Destination</div>
      </div>
    </div>
  </div>
</div>

<style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: #f0f0f0;
    }

    .slider-section {
      position: relative;
      max-width: 100%;
      overflow: hidden;
      padding: 60px 0;
      background: #f8f8f8;
    }

    .slide-container {
      display: flex;
      max-width:1200px;
      transition: transform 0.6s ease-in-out;
    }

    .slide {
      min-width: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    .slide img {
      width: 50vw;
      height: 400px;
      object-fit: cover;
      border-radius: 10px;
      position: relative;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      transition: all 0.3s ease;
    }

   
    .slide:hover::after {
      width: 50vw;
      height: 400px;
    }

    .text-box {
      position: absolute;
      left: 60%;
      background: #fff;
      padding: 30px;
      max-width: 700px;
      height:350px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      border-radius: 5px;
      top: 50%;
      transform: translateY(-50%);
      z-index: 2; /* Ensure text stays above overlay */
    }

    .text-box h5 {
      color: #ff970d;
      margin-bottom: 5px;
      font-weight: 600;
      font-size: 16px;
      text-transform: uppercase;
    }

    .text-box h2 {
      margin: 5px 0 10px;
      font-size: 24px;
      font-family: "Bitter", serif;
      margin-top: 0px;
      font-weight: 500;
      line-height: 1.2;
    }

    .text-box p {
      font-family: "Plus Jakarta Sans", sans-serif;
      font-size: 16px;
      font-weight: normal;
    }

    .arrow {
      position: absolute;
      bottom: 20px;
      background: #fff;
      border: none;
      font-size: 20px;
      padding: 10px;
      cursor: pointer;
      border-radius: 50%;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      z-index: 3; /* Ensure arrows stay above everything */
    }

    .arrow.left {
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
    }

    .arrow.right {
      right: 20px;
      top: 50%;
      transform: translateY(-50%);
    }

    /* Optional: Add a subtle zoom effect on hover */
    .slide:hover img {
      transform: scale(1.02);
    }
	
	@media screen and (max-width: 768px) {
  .slide-container {
    flex-direction: column;
  }

  .slide {
    flex-direction: column;
    min-width: 100%;
  }

  .slide img {
    width: 90vw;
    height: auto;
    margin-bottom: 20px;
  }

  .text-box {
    position: static;
    transform: none;
    left: auto;
    top: auto;
    width: 90%;
    height: auto;
    margin: 0 auto 30px;
    padding: 20px;
  }

  .text-box h2 {
    font-size: 20px;
  }

  .text-box p {
    font-size: 14px;
  }

  .arrow {
    display: none; /* Optional: Hide arrows on small screens */
  }
}

</style>
</head>
<body>

<div class="slider-section">
  <div class="slide-container" id="slider">
    <!-- slide 1 -->
    <div class="slide">
	
      <img src="images/ayodhya_entry.JPG" alt="Ayodhya">
	  
      <div class="text-box">
        <h5>WELCOME TO AYODHYA</h5>
        <h2>About Ayodhya</h2>
        <p>The accuracy of this identification is central to the Ayodhya dispute: modern scholars variously believe that the present-day Ayodhya is same as the legendary Ayodhya, or that the legendary city is a mythical place that came to be identified with the present day Ayodhya only during the Gupta period around 4th-5th century CE.</p>
      </div>
    </div>

    <!-- slide2 -->
    <div class="slide">
      <img src="images/Ayodhya.jpeg" alt="Raj Sadan">
      <div class="text-box">
        <h5>WELCOME TO AYODHYA</h5>
        <h2>Raj Sadan</h2>
        <p>A city with a rich history and religious significance, Ayodhya is located in the Faizabad district of Uttar Pradesh. According to the epic Ramayana, Ayodhya is believed to be the birthplace of Lord Ram, the seventh avatar of Lord Vishnu. There are numerous places to visit in Ayodhya which includes famous temples, monuments, and holy ghats.</p>
      </div>
    </div>

    <!-- slide 3 -->
    <div class="slide">
      <img src="images/ayodhya6.jpg" alt="Hanuman Garhi">
      <div class="text-box">
        <h5>WELCOME TO AYODHYA</h5>
        <h2>Hanuman Garhi</h2>
        <p>Which is said to have been demolished by the orders of Mughal emperor Babar and a disputed mosque erected in its place. The Ayodhya dispute concerns the activism by the Hindus groups to rebuild a grand Ram Temple at site of Janmabhoomi.</p>
      </div>
    </div>

    <!-- slide 4 -->
    <div class="slide">
      <img src="images/shutterstock_757481668.webp" alt="Kanak Bhavan">
      <div class="text-box">
        <h5>WELCOME TO AYODHYA</h5>
        <h2>Kanak Bhavan</h2>
        <p>A city with a rich history and religious significance, Ayodhya is located in the Faizabad district of Uttar Pradesh. According to the epic Ramayana, Ayodhya is believed to be the birthplace of Lord Ram, the seventh avatar of Lord Vishnu. There are numerous places to visit in Ayodhya which includes famous temples, monuments, and holy ghats.</p>
      </div>
    </div>

    <!-- slide 5  -->
    <div class="slide">
      <img src="images/sita-ki-rasoi.jpg" alt="Sita Ki Rasoi">
      <div class="text-box">
        <h5>WELCOME TO AYODHYA</h5>
        <h2>Sita Ki Rasoi</h2>
        <p>Sita Ki Rasoi, meaning Sita's Kitchen, is a sacred site in Ayodhya, believed to be the place where Sita, the wife of Lord Rama, first cooked food for her family after her marriage. It is a renovated structure that houses a temple, shrines, and is considered a place of great religious significance.</p>
      </div>
    </div>

    <!-- slide 6 -->
    <div class="slide">
      <img src="images/IMAGE_1645780900.jpg" alt="Ram JanamBhumi">
      <div class="text-box">
        <h5>WELCOME TO AYODHYA</h5>
        <h2>Ram JanamBhumi</h2>
        <p>A city with a rich history and religious significance, Ayodhya is located in the Faizabad district of Uttar Pradesh. According to the epic Ramayana, Ayodhya is believed to be the birthplace of Lord Ram, the seventh avatar of Lord Vishnu. There are numerous places to visit in Ayodhya which includes famous temples, monuments, and holy ghats.</p>
      </div>
    </div>

    <!-- slide 7 -->
    <div class="slide">
      <img src="images/ayodhya1.jpg" alt="Naya Ghat">
      <div class="text-box">
        <h5>WELCOME TO AYODHYA</h5>
        <h2>Naya Ghat</h2>
        <p>Owing to the belief as the birth place of Lord Ram, Ayodhya (Awadh) has been regarded as one of the seven most important pilgrimage sites (Saptapuri) for Hindus. It is believed that the birth spot of Lord Ram was marked by a temple.</p>
      </div>
    </div>

    <!-- Clone of Slide 1 for infinite loop -->
    <div class="slide">
      <img src="images/ayodhya2.jpg" alt="Ayodhya Clone">
      <div class="text-box">
        <h5>WELCOME TO AYODHYA</h5>
        <h2>About Ayodhya</h2>
        <p>The accuracy of this identification is central to the Ayodhya dispute: modern scholars variously believe that the present-day Ayodhya is same as the legendary Ayodhya, or that the legendary city is a mythical place that came to be identified with the present day Ayodhya only during the Gupta period around 4th-5th century CE.</p>
      </div>
    </div>
  </div>
</div>

<script>
    const slider = document.getElementById("slider");
  const slides = document.querySelectorAll(".slide");
  const totalSlides = slides.length;
  let currentIndex = 0;

  function moveSlide() {
    if (window.innerWidth <= 768) return; // Disable sliding on small screens

    currentIndex++;
    slider.style.transition = "transform 0.8s ease-in-out";
    slider.style.transform = `translateX(-${currentIndex * 100}%)`;

    if (currentIndex === totalSlides - 1) {
      setTimeout(() => {
        slider.style.transition = "none";
        slider.style.transform = `translateX(0)`;
        currentIndex = 0;
      }, 850);
    }
  }

  setInterval(moveSlide, 4000);
  
</script>


<!-- TABLE -->
 <!-- Tourist Places Section -->
<section style="padding: 50px 0; background: #f9f9f9;">
  <div class="container text-center">
    <h2 style="font-weight: bold; margin-bottom: 30px; color: #000;">Tourist Places In Ayodhya</h2>
    <div style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; color: #111; font-weight: bold;">
        <thead>
          <tr style="background-color: #cfe2ff; color: #000;">
            <th style="padding: 10px; border: 1px solid #ddd;">Girija Kund</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Asharphi Bhawan</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Bhakta Maal Bhawan</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Hanumat Niwas</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td style="padding: 10px; border: 1px solid #ddd;">Darshan Bhawan</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Charan Paduka</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Jalpa</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Hanumt Niwas</td>
          </tr>
          <tr style="background-color: #f2f2f2;">
            <td style="padding: 10px; border: 1px solid #ddd;">Char Dham Temple</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Janaki Mahal</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Koslesh kila</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Chitragupt Temple</td>
          </tr>
          <tr>
            <td style="padding: 10px; border: 1px solid #ddd;">Kanak Bhawan</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Laxaman Kila</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Choti Devkali</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Karsewakpuram</td>
          </tr>
          <tr style="background-color: #f2f2f2;">
            <td style="padding: 10px; border: 1px solid #ddd;">Pani Parvat</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Dant Dhavan Kund</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Katari Temple</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Girija Kund</td>
          </tr>
          <tr>
            <td style="padding: 10px; border: 1px solid #ddd;">Dashrath Mahal</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Ram ki pairi</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Koslesh Sadan</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Divya Kala Kunj</td>
          </tr>
          <tr style="background-color: #f2f2f2;">
            <td style="padding: 10px; border: 1px solid #ddd;">Ranopali Temple</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Koteshwar Durgeshwar Temple</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Divya Shish Mahal</td>
            <td style="padding: 10px; border: 1px solid #ddd;">Kshershwar Mahadev</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>


  <script>
  let currentIndex = 0;
  const slides = document.querySelectorAll(".slide");
  const slider = document.getElementById("slider");
  const totalSlides = slides.length;

  function showSlide(index) {
    slider.style.transform = `translateX(-${index * 100}%)`;
  }

  function nextSlide() {
    currentIndex = (currentIndex + 1) % totalSlides;
    showSlide(currentIndex);
  }

  function prevSlide() {
    currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
    showSlide(currentIndex);
  }

  // Auto-slide every 4 seconds
  setInterval(nextSlide, 4000);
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