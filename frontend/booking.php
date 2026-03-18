<?php
ob_start();
session_start();
include("layouts/head.php");
include("connect.php");
include("layouts/header2.php");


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
                        <h1 class="display-3 text-white animated slideInDown">Booking</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Booking Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="booking p-5">
                <div class="row g-5 align-items-center justify-content-center">
                    
                    <div class="col-md-6">
                        <h1 class="text-white mb-4">Book A Tour</h1>
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-transparent" id="name" name="name" placeholder="Your Name" value="<?php  echo $row['name']; ?>">
                                        <label for="name">Your Name</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control bg-transparent" id="email" name="email" placeholder="Your Email" value="<?php  echo $row['email']; ?>">
                                        <label for="email">Your Email</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating ">
                                        <input type="text" class="form-control bg-transparent" id="booking_date" name="booking_date" placeholder="Date " value="<?php  echo $row2['start_date'];  ?> to <?php  echo $row2['end_date'];  ?> ">
                                        <label for="booking_date">Booking Date </label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-transparent" id="tour_id" name="tour_id" value="<?php  echo $row2['tour_name']; ?>">
                                        <label for="select1">Destination</label>
                                    </div>
                                </div>

                                <div class="col-md-6"> 
                                    <div class="form-floating"> 
                                        <input type="number" class="form-control bg-transparent" id="no_of_people" name="no_of_people" placeholder="No. of People" value="1" min="1" oninput="updateTotalCost()"> 
                                        <label for="name">No. of People</label> 
                                    </div> 
                                </div> 

                                <div class="col-md-6"> 
                                    <div class="form-floating"> 
                                        <input type="text" class="form-control bg-transparent" id="tour_cost_per_person" value="<?php echo $row2['price']; ?>" readonly> 
                                        <label for="email">Tour Cost Per Person</label> 
                                    </div> 
                                </div> 

                                <div class="col-md-12"> 
                                    <div class="form-floating"> 
                                        <input type="text" class="form-control bg-transparent" id="total_cost" name="total_cost" value="<?php echo $row2['price']; ?>" readonly> 
                                        <label for="email">Total Cost</label> 
                                    </div> 
                                </div>

                                <script>
                                    function updateTotalCost() {
                                        var noOfPeople = document.getElementById("no_of_people").value;
                                        var tourCostPerPerson = document.getElementById("tour_cost_per_person").value;
                                        var totalCost = noOfPeople * tourCostPerPerson;
                                        document.getElementById("total_cost").value = totalCost;
                                    }
                                </script>
                                
                                <div class="col-12">
                                <?php if (isset($_SESSION['user_id'])): ?>

                                    <button class="btn btn-outline-light w-100 py-3" name="submit" type="submit" >Book Now</button>
                                    <?php else: ?>
                                    <button class="btn btn-outline-light w-100 py-3" name="submit" type="submit" onclick="location.href='login.php'">Please log in for BOOK NOW</button>
                                    <?php endif; ?>
                                    <?php
                                    if(isset($_POST['submit']))
                                    {
                                        
                                        $qry="insert into bookings values('','".$_SESSION['user_id']."','".$id."','".$_POST['booking_date']."','".$_POST['no_of_people']."','".$_POST['total_cost']."','0')";
                                        mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                        echo "Booked Successfully";
                                        header('location:payment.php');
                                    }
                                    ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Booking Start -->
        

<?php
include("layouts/footer2.php");
ob_flush();
?>