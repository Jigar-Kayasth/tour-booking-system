<?php
ob_start();
session_start();
include("layouts/head.php");
include("layouts/header2.php");
include("connect.php");

?>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white animated slideInDown">My Bookings</h1>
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
                    
                    <div class="col-md-12">
                    <table class="table table-light table-striped">
                    <thead>
                        <tr>
                            <th class="p-3">Booking ID</th>
                            <th class="p-3">User Name</th>
                            <th class="p-3">Destinaton</th>
                            <th class="p-3">Booking Date</th>
                            <th class="p-3">No. of People</th>
                            <th class="p-3">Total Cost</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Delete</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                           
                            $qry="select bookings.booking_id,users.name,users.user_id,destination.dest_name,bookings.booking_date,bookings.no_of_people,bookings.total_cost,bookings.status from bookings INNER JOIN users on bookings.user_id=users.user_id INNER JOIN tours on bookings.tour_id=tours.tour_id INNER JOIN destination on tours.dest_id=destination.dest_id where bookings.user_id='".$_SESSION['user_id']."'";
                            $result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
                            while($row=mysqli_fetch_array($result))
                            {
                        ?>
                        <tr class="table-success">
                            <td class="p-3"><?php echo $row['booking_id']; ?></td>
                            <td class="p-3"><?php echo $row['name']; ?></td>
                            <td class="p-3"><?php echo $row['dest_name']; ?></td>
                            <td class="p-3"><?php echo $row['booking_date']; ?></td> 
                            <td class="p-3"><?php echo $row['no_of_people']; ?></td>
                            <td class="p-3"><?php echo $row['total_cost'];?></td>                             
                            <td class="p-3"><?php $status = ($row['status'] == 0)? 'Pending' : 'Confirmed'; echo $status; ?></td>
                            <td class="p-3"><a href="delete_mybookings.php?id=<?php echo $row['booking_id']; ?>" onclick="return confirm('Are you sure!!!');">Cancel Booking</a></td>

                        </tr>
                        <?php
                            }
                        ?>
                        
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="p-3">Booking ID</th>
                            <th class="p-3">User Name</th>
                            <th class="p-3">Destinaton</th>
                            <th class="p-3">Booking Date</th>
                            <th class="p-3">No. of People</th>
                            <th class="p-3">Total Cost</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Delete</th>
                        </tr>
                    </tfoot>
                    </table>    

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