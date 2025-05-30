<?php
function renderHeader()
{
    ?>
    <!-- Header -->
    <header class="header">
        <div class="header_content d-flex flex-row align-items-center justify-content-start">
            <div class="logo"><a href="#"><img src="images/logo.png" alt=""></a></div>
            <div class="ml-auto d-flex flex-row align-items-center justify-content-start">
                <nav class="main_nav">
                    <ul class="d-flex flex-row align-items-start justify-content-start">
                        <li class="active"><a href="index.php">Home</a></li>
                        <li><a href="about.php">About us</a></li>
                        <li><a href="#">Rooms</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </nav>
                <div class="book_button"><a href="booking.html">Book Online</a></div>
                <div class="header_phone d-flex flex-row align-items-center justify-content-center">
                    <img src="images/phone.png" alt="">
                    <span>+91 9794725005</span>
                </div>

                <!-- Hamburger Menu -->
                <div class="hamburger"><i class="fa fa-bars" aria-hidden="true"></i></div>
            </div>
        </div>
    </header>

    <!-- Menu -->
    <div class="menu trans_400 d-flex flex-column align-items-end justify-content-start">
        <div class="menu_close"><i class="fa fa-times" aria-hidden="true"></i></div>
        <div class="menu_content">
            <nav class="menu_nav text-right">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About us</a></li>
                    <li><a href="#">Rooms</a></li>
                    <li><a href="blog.php">Blog</a></li>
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

<div class="container-fluid footer"> 
    <footer class="py-5 px-5"> 
        <div class="row"> 
            <div class="col-6 col-md-2">  
                <img src="images/logo.png" style="margin-right: 100px;" alt="">
            </div> 
                <div class="col-6 col-md-2 mb-3"> <h5 style="color:white">Section</h5> <ul class="nav flex-column"> 
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 " style="color:#ffa07f">Home</a></li> 
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 " style="color:#ffa07f">Features</a></li> 
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 " style="color:#ffa07f">Pricing</a></li> 
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 " style="color:#ffa07f">FAQs</a></li> 
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 " style="color:#ffa07f">About</a></li> 
                </ul> 
            </div> 
            <div class="col-6 col-md-2 mb-3"> 
                <h5 style="color:white">Section</h5> 
                <ul class="nav flex-column"> 
                    <li class="nav-item mb-2">
                        <a href="#" class="nav-link p-0 text-body-secondary" style="color:#ffa07f">Home</a></li> 
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 " style="color:#ffa07f">Features</a></li> 
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 " style="color:#ffa07f">Pricing</a></li> 
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 " style="color:#ffa07f">FAQs</a></li> 
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 " style="color:#ffa07f">About</a></li> 
                    </ul> 
         </div> 
                <div class="col-md-5 offset-md-1 mb-3"> 
                    <form> 
                        <h5 style="color:white">Subscribe to our newsletter</h5> 
                        <p>Monthly digest of what's new and exciting from us.</p> 
                        <div class="d-flex flex-column flex-sm-row w-100 gap-2"> 
                            <label for="newsletter1" class="visually-hidden">Email address</label> 
                            <input id="newsletter1" type="email" class="form-control" placeholder="Email address"> 
                            <button class="btn" style="background-color:#ffa07f" type="button">Subscribe</button> 
                        </div> 
                    </form> 
                </div> 
            </div> 
            <div class="d-flex flex-column flex-sm-row justify-content-center py-4 my-4 border-top"> 
                <p>© 2025 Company, Inc. All rights reserved.</p> <ul class="list-unstyled d-flex"> 
                    <li class="ms-3"><a class="link-body-emphasis" href="#" aria-label="Instagram">
                        <svg class="bi" width="24" height="24">
                            <use xlink:href="#instagram"></use>
                        </svg>
                    </a>
                </li> 
                <li class="ms-3">
                    <a class="link-body-emphasis" href="#" aria-label="Facebook">
                        <svg class="bi" width="24" height="24" aria-hidden="true">
                            <use xlink:href="#facebook">
                            </use>
                        </svg>
                    </a>
                </li> 
            </ul> 
        </div> 
    </footer> 
</div>
    <?php
}
?>