<?php
ob_start();
session_start();
include("layouts/head.php");
include("layouts/header2.php");
include("connect.php");

$qry = "select * from users where user_id='".$_SESSION['user_id']."'";
$result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
$row=mysqli_fetch_array($result);

$id=$_GET['tour_id'];
$qry2="select tour_id,tour_name,price,start_date,end_date from tours WHERE tour_id = '$id'";
$result2=mysqli_query($conn,$qry2) or die(mysqli_error($conn));
$row2=mysqli_fetch_array($result2);
?>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white animated slideInDown">Review</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->


    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Review</h6>
                <h1 class="mb-5">Review Here!!</h1>
            </div>
            <div class="row g-4 justify-content-center">
                
                <div class="col-lg-4 col-md-12 wow fadeInUp" data-wow-delay="0.5s" >
                    <form method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="user_id" name="user_id" placeholder="Your Name" disabled value="<?php  echo $row['name']; ?>">
                                    <label for="name">Name</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="tour_id" name="tour_id" placeholder="Tour name" disabled value="<?php  echo $row2['tour_name']; ?>">
                                    <label for="text">Tour</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave your comment here" id="comment" name="comment" style="height: 100px"></textarea>
                                    <label for="address">Your Comment</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating date" id="date1" data-target-input="nearest">
                                    <input type="hidden" id="review_date" name="review_date" placeholder="Date & Time" data-target="#date1" value="<?php echo date('Y-m-d');?>" >
                                </div>
                            </div>

                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" name="submit" type="submit">Submit</button>
                                <?php
                                    if(isset($_POST['submit']))
                                    {
                                          
                                        $qry="insert into reviews values('','".$_SESSION['user_id']."','".$id."','".$_POST['comment']."','".$_POST['review_date']."')";
                                        mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                        echo "Reviewed Successfully";
                                    }
                                ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->

<?php
include("layouts/footer2.php");
ob_flush();
?>