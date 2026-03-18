<?php
include("layouts/head.php");

session_start();
if (isset($_SESSION['user_id'])) 
{
    include("layouts/header2.php");
} else {
    include("layouts/header.php");
}
?>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white animated slideInDown">About Us</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item text-white active" aria-current="page">About</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="img/aboutus.jpg" alt="" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">About Us</h6>
                    <h1 class="mb-4">Welcome to <span class="text-primary">Tourist</span></h1>
                    <p class="mb-4" align="justify">Welcome to Tourist, where we turn your travel dreams into reality. At Tourist, we are passionate about creating unforgettable travel experiences for our customers. With years of experience in the travel industry, our team of experts is dedicated to curating unique and personalized journeys that cater to your every need.</p>
                    <p class="mb-4" align="justify">
                        What sets us apart is our commitment to excellence and customer satisfaction. We go above and beyond to ensure that every aspect of your trip is seamless and stress-free. From the moment you contact us to the time you return home, we are here to assist you every step of the way.
                        Whether you are looking for a relaxing beach getaway, an adventurous trek through the mountains, or a cultural immersion in a bustling city, we have the expertise to make it happen. Our carefully crafted itineraries, handpicked accommodations, and knowledgeable guides guarantee an enriching and smooth travel experience.
                        Join us on a journey of discovery and let us help you create memories that will last a lifetime. Your adventure starts here at Tourist.
                    </p>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

<?php
if (isset($_SESSION['user_id'])) 
{
    include("layouts/footer2.php");
} else {
    include("layouts/footer.php");
}
?>