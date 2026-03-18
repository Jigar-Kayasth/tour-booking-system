<?php
include("layouts/head.php");

session_start();
if (isset($_SESSION['user_id'])) 
{
    include("layouts/header2.php");
} else {
    include("layouts/header.php");
}

include("connect.php");
$id=$_GET['tour_id'];
$qry="select tours.tour_id,tour_img.image_url,tours.tour_type,tours.tour_name,destination.description,tours.duration,tours.price,tours.start_date,tours.end_date from tours INNER JOIN tour_img on tours.tour_id=tour_img.tour_id INNER JOIN destination on tours.dest_id=destination.dest_id WHERE tours.tour_id = '$id';";
$result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
$row=mysqli_fetch_array($result);
?>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white animated slideInDown"><?php echo $row['tour_name']; ?> </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->


    <!-- Read More Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="../backend/gallery/<?php echo $row['image_url']; ?>" alt="" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">About Tour..</h6>
                    <h1 class="mb-4">Welcome to <span class="text-primary"><?php echo $row['tour_name']; ?></span></h1>
                    <p class="mb-4" align="justify"><?php echo $row['description']; ?></p>
                    <div class="row gy-2 gx-4 mb-4">
                        <div class="col-sm-6">
                            <p class="mb-0">Tour Type <i class="fa fa-arrow-right text-primary me-2"></i><?php echo $row['tour_type']; ?></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0">Price <i class="fa fa-arrow-right text-primary me-2"></i><?php echo $row['price']; ?></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0">Start Date <i class="fa fa-arrow-right text-primary me-2"></i><?php echo $row['start_date']; ?></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0">End Date <i class="fa fa-arrow-right text-primary me-2"></i><?php echo $row['end_date']; ?></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0">Duration <i class="fa fa-arrow-right text-primary me-2"></i><?php echo $row['duration']; ?></p>
                        </div>
                    </div>
                    <a class="btn btn-primary py-3 px-5 mt-2" href="booking.php?tour_id=<?php echo $row['tour_id']; ?>">Book Now..</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Read More End -->

<?php
if (isset($_SESSION['user_id'])) 
{
    include("layouts/footer2.php");
} else {
    include("layouts/footer.php");
}
?>