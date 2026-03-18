<?php
ob_start();
include("connect.php");
include("layouts/head.php");
include("layouts/header.php");
include("layouts/sidebar.php");
?>

<div class="content-body">

            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                            <div class="col-lg-13 ml-auto text-right">
                                <a href="./table-tour.php">
                                    <button class="btn btn-primary " >Back</button>
                                </a>
                            </div>
                            <br>
                                <div class="form-validation">
                                    <form class="form-valide" action="#" method="post">
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-dest_name">Tour Type:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-tour_type" name="tour_type" placeholder="Enter type of tour.." required>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-tour_name">Name of tour:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-tour_name" name="tour_name" placeholder="Enter name of your tour.." required>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-dest_id">Destination:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <select class="form-control" name="dest_id" id="dest_id" required >
                                            <option value='' selected disabled>Select Destination</option>
                                            <?php 
                                        
                                            
                                            $qry = "select * from destination";
                                            $result=mysqli_query($conn,$qry);
                                            while ($destination = mysqli_fetch_array($result,MYSQLI_ASSOC)):; 
                                            ?>
                                            <option value='<?php echo $destination['dest_id'];?>'><?php echo $destination['dest_name']; ?></option>
                                            <?php
                                            endwhile; 
                                            ?>
                                            </select>
                                            </div>
                                            
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-duration">Duration: <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-duration" name="duration" placeholder="Enter duration.." required>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-price">Price:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-price" name="price" placeholder="Enter price.." required>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-start_date">Starting Date:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-start_date" name="start_date" placeholder="Enter starting date of tour.." required>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-end_date">Ending Date:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-end_date" name="end_date" placeholder="Enter ending date of tour.." required>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <div class="col-lg-8 ml-auto">
                                                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                                <?php
                                                if(isset($_POST['submit']))
                                                {
                                                    
                                                    $qry="insert into tours values('','".$_POST['tour_type']."','".$_POST['tour_name']."','".$_POST['dest_id']."','".$_POST['duration']."','".$_POST['price']."','".$_POST['start_date']."','".$_POST['end_date']."')";
                                                    mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                                    echo "Inserted Successfully";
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
            </div>
            <!-- #/ container -->
        </div>
<?php
ob_flush();
include("layouts/footer.php");
?>
