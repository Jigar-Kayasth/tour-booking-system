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
                                <a href="./table-offers.php">
                                    <button class="btn btn-primary" >Back</button>
                                </a>
                            </div>
                            <br>
                                <div class="form-validation">
                                    <form class="form-valide" action="#" method="post">
                                        
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-tour_id">Tour:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            
                                            <select class="form-control" name="tour_id" id="tour_id" required>
                                            <option value='' selected disabled>Select Tour</option>
                                            <?php 
                                        
                                            $qry = "select * from tours";
                                            $result=mysqli_query($conn,$qry);
                                            while ($tour = mysqli_fetch_array($result,MYSQLI_ASSOC)):; 
                                            ?>
                                            <option value='<?php echo $tour['tour_id'];?>'><?php echo $tour['tour_name']; ?></option>
                                            <?php
                                            endwhile; 
                                            ?>
                                            </select>
                                            </div>
                                            
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-offer_description">Offer Description: <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <textarea class="form-control" id="val-offer_description" name="offer_description" placeholder="Enter Offer's Description.."  rows="4" cols="25" required></textarea>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-discount_percentage">Discount Percentage:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-discount_percentage" name="discount_percentage" placeholder="Enter discount percentage.." required>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <div class="col-lg-8 ml-auto">
                                                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                                <?php
                                                if(isset($_POST['submit']))
                                                {                                                    
                                                    $qry="insert into specialoffers values('','".$_POST['tour_id']."','".$_POST['offer_description']."','".$_POST['discount_percentage']."')";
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