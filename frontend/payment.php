<?php
ob_start();
session_start();
include("layouts/head.php");
include("layouts/header2.php");
include("connect.php");

$book="select max(booking_id) as max_id from bookings";
$res=mysqli_query($conn,$book) or die(mysqli_error($conn));
$row2=mysqli_fetch_array($res);
$max_id = $row2['max_id'];

$qry = "select bookings.booking_id,users.name,users.user_id,destination.dest_name,bookings.booking_date,bookings.no_of_people,bookings.total_cost
        from bookings 
        INNER JOIN users on bookings.user_id=users.user_id 
        INNER JOIN tours on bookings.tour_id=tours.tour_id 
        INNER JOIN destination on tours.dest_id=destination.dest_id 
        where bookings.booking_id=$max_id";
$result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
$row=mysqli_fetch_array($result);
?>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white animated slideInDown">Payment..</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item text-white active" aria-current="page">Payment</li>
                            </ol>
                        </nav>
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
                <h6 class="section-title bg-white text-center text-primary px-3">Booking details</h6>
                
            </div>
            <div class="row g-4 justify-content-center">
                
                <div class="col-lg-4 col-md-12 wow fadeInUp" data-wow-delay="0.5s" >
                   
                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" disabled name="name" 
                                    value="<?php echo $row['name']; ?>">
                                    <label for="name"> Name</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="dest_name" disabled name="dest_name" 
                                    value="<?php  echo $row['dest_name']; ?> ">
                                    <label for="dest_name"> Destination name</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="booking_date" disabled name="booking_date" 
                                    value="<?php  echo $row['booking_date']; ?> ">
                                    <label for="booking_date"> Booking Date</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="no_of_people" disabled name="no_of_people"
                                     value="<?php  echo $row['no_of_people']; ?> ">
                                    <label for="no_of_people"> No of people</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="amount" disabled name="amount" 
                                    value="<?php  echo $row['total_cost']; ?> ">
                                    <label for="amount"> Total Amount</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="payment_date" disabled name="payment_date"
                                     value="<?php echo date('l, F d, Y');?>">
                                    <label for="payment_date">Payment date</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="hidden" class="form-control" id="booking_id"  name="booking_id" value="<?php echo $max_id; ?>">
                                </div>
                            </div>                 
                            
                            <?php
                                $total=$row['total_cost'];
                                $dte=date('l, F d, Y');
                            ?>
                            <div class="col-12">
                                <form method="post" action="payment.php" >
                                <script src="https://checkout.razorpay.com/v1/checkout.js"
                                            data-payment_button_id="pl_MbsFupBYTxKeE6"
                                            data-key="rzp_test_AiqFmg5tcRGYua" 
                                            data-amount="<?php echo $total. "00" ?>"
                                            data-prefill.name="Capital Shop"
                                            data-prefill.email="support@razorpay.com">
                                    </script>
                                    <input type="hidden" value="1" name="payment">    
                                </form>
                                <?php
                                    if (isset($_POST['payment'])) {
                                    
                                    $qry = "insert into payments values('','$max_id','".$row['total_cost']."','$dte','Online','1')";
                                    $result=mysqli_query($conn, $qry) or die(mysqli_error($conn));
                                    
                                    // Redirect to the order confirmation page
                                    header('Location: thank.php');
                                    exit;
                                    }
                                ?>
                            </div>
                        </div>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->

<?php
include("layouts/footer2.php");
ob_flush();
?>