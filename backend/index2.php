<?php
ob_start();
include("connect.php");
include("layouts/head.php");
include("layouts/header.php");
include("layouts/sidebar.php");

$qry="SELECT COUNT(*) as user_count FROM users";
$result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $user_count = $row["user_count"];
    }
} else {
    $user_count = 0;
}

$qry2="SELECT COUNT(*) as booking_count FROM bookings";
$result2=mysqli_query($conn,$qry2) or die(mysqli_error($conn));
if ($result2->num_rows > 0) {
    while($row2 = $result2->fetch_assoc()) {
        $booking_count = $row2["booking_count"];
    }
} else {
    $booking_count = 0;
}

$qry3="SELECT COUNT(*) as dest_count FROM destination";
$result3=mysqli_query($conn,$qry3) or die(mysqli_error($conn));
if ($result3->num_rows > 0) {
    while($row3 = $result3->fetch_assoc()) {
        $dest_count = $row3["dest_count"];
    }
} else {
    $dest_count = 0;
}
?>
        <div class="content-body">

            <div class="container-fluid mt-3">
                <div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-1">
                            <div class="card-body">
                                <h3 class="card-title text-white">Total Destination</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?php echo $dest_count; ?></h2>
                                    <p class="text-white mb-0"><?php echo date('l, F d, Y');?></p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="icon-graph"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-2">
                            <div class="card-body">
                                <h3 class="card-title text-white">Total Bookings</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?php echo $booking_count; ?></h2>
                                    <p class="text-white mb-0"><?php echo date('l, F d, Y');?></p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="icon-notebook"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-3">
                            <div class="card-body">
                                <h3 class="card-title text-white">Our Users</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?php echo $user_count; ?></h2>
                                    <p class="text-white mb-0"><?php echo date('l, F d, Y');?></p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-users"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-4">
                            <div class="card-body">
                                <h3 class="card-title text-white">Customer Satisfaction</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white">99%</h2>
                                    <p class="text-white mb-0"><?php echo date('l, F d, Y');?></p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-heart"></i></span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
           
        </div>
<?php
include("layouts/footer.php");
ob_flush();
?>
   