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

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white animated slideInDown">Packages</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item text-white active" aria-current="page">Packages</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->


    <!-- Package Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Packages</h6>
                <h1 class="mb-5">Awesome Packages</h1>
            </div>
            <div class="row g-4 justify-content-center">
                <?php
                   
                    $qry="select tours.tour_id,tour_img.image_url,tours.tour_name,tours.duration,tours.price,tour_img.image_description from tours INNER JOIN tour_img on tours.tour_id=tour_img.tour_id;";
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
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-map-marker-alt text-primary me-2"></i><?php echo $row['tour_name']; ?></small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-calendar-alt text-primary me-2"></i><?php echo $row['duration']; ?></small>
                        </div>
                        <div class="text-center p-4">
                            <h3 class="mb-0"><?php echo $row['price']; ?></h3>
                            
                            <p><?php echo $row['image_description']; ?></p>
                            <div class="d-flex justify-content-center mb-2">
                                <a href="readmore.php?tour_id=<?php echo $row['tour_id']; ?>" class="btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>

                                <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="booking.php?tour_id=<?php echo $row['tour_id']; ?>" class="btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Book Now</a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-sm btn-primary px-3  border-end" style="border-radius: 0 30px 30px 0;">Book Now</a> 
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

<?php
if (isset($_SESSION['user_id'])) 
{
    include("layouts/footer2.php");
} else {
    include("layouts/footer.php");
}
?>