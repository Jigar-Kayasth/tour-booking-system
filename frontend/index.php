<?php
include("layouts/head.php");
include("connect.php");
session_start();
if (isset($_SESSION['user_id'])) 
{
    include("layouts/header2.php");
} else {
    include("layouts/header.php");
}
?>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header ">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white mb-3 animated slideInDown">Enjoy Your Vacation With Us</h1>
                        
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
                    <a class="btn btn-primary py-3 px-5 mt-2" href="about.php">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Gallery Start -->
    <div class="container-xxl py-5 ">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Gallery</h6>
                <h1 class="mb-5">Popular Photos</h1>
            </div>

            <div class="row g-4 justify-content-center">
            <div class="owl-carousel testimonial-carousel position-relative">
                <?php
                   
                    $qry="select * from gallery";
                    $result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
                    while($row=mysqli_fetch_array($result))
                    {
                ?>
                <div class="col-lg-12 col-md-12 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="package-item">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="../backend/gallery/<?php echo $row['img_name']; ?>" alt="Image">
                        </div>
                        
                    </div>
                </div>
                <?php
                    }
                ?>
                
            </div>
            </div>
            
        </div>
    </div>
    <!-- Gallery end -->


    <!-- Package Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Packages</h6>
                <h1 class="mb-5">Awesome Packages</h1>
            </div>
            <div class="row g-4 justify-content-center ">
                <?php
                    $conn=mysqli_connect("localhost","root","","onlinetravels");
                    $qry="select tours.tour_id,tour_img.image_url,tours.tour_name,tours.duration,tours.price,tour_img.image_description from tours 
                    INNER JOIN tour_img on tours.tour_id=tour_img.tour_id;";
                    $result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
                    while($row=mysqli_fetch_array($result))
                    {
                ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="package-item">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="../backend/gallery/<?php echo $row['image_url']; ?>" alt="Image">
                        </div>
                        <div class="d-flex border-bottom">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-map-marker-alt text-primary me-2"></i>
                            <?php echo $row['tour_name']; ?></small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-calendar-alt text-primary me-2"></i>
                            <?php echo $row['duration']; ?></small>
                        </div>
                        <div class="text-center p-4">
                            <h3 class="mb-0"><?php echo $row['price']; ?></h3>
                            
                            <p ><?php echo $row['image_description']; ?></p>
                            <div class="d-flex justify-content-center mb-2">
                                <a href="readmore.php?tour_id=<?php echo $row['tour_id']; ?>" class="btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="booking.php?tour_id=<?php echo $row['tour_id']; ?>" class="btn btn-sm btn-primary px-3  border-end" style="border-radius: 0 0 0 0;">Book Now</a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-sm btn-primary px-3  border-end" style="border-radius: 0 0 0 0;">Book Now</a> 
                                <?php endif; ?> 
                                
                                <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="review.php?tour_id=<?php echo $row['tour_id']; ?>" class="btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Review</a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Review</a>
                                <?php endif; ?> 
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    }
                ?>
                
            </div>
        </div>
    </div>
    <!-- Package End -->

    <!-- Review Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center">
                <h6 class="section-title bg-white text-center text-primary px-3">Reviews</h6>
                <h1 class="mb-5">Our Clients Say!!!</h1>
            </div>
            <div class="owl-carousel testimonial-carousel position-relative">
            <?php
                    $qry="select reviews.review_id,users.name,destination.dest_name,reviews.comment,reviews.review_date from reviews INNER JOIN users on reviews.user_id=users.user_id INNER JOIN tours on reviews.tour_id=tours.tour_id INNER JOIN destination on tours.dest_id=destination.dest_id";
                    $result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
                    while($row=mysqli_fetch_array($result))
                    {
                ?>
                <div class="testimonial-item bg-white text-center border p-4">
                <h6 class="mb-0" align="left"><?php echo $row['review_date']; ?></h6>
                    <h5 class="mb-0"><?php echo $row['name']; ?></h5>
                    <p ><?php echo $row['dest_name']; ?></p>
                  
                    <p class="mb-0"><?php echo $row['comment']; ?></p>
                </div>
                <?php
                    }
                ?>
                
            </div>
        </div>
    </div>
    <!-- Review End -->
        
<?php
if (isset($_SESSION['user_id'])) 
{
    include("layouts/footer2.php");
} else {
    include("layouts/footer.php");
}
?>