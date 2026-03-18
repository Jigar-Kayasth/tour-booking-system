<?php
ob_start();
include("connect.php");
include("layouts/head.php");
include("layouts/header.php");
include("layouts/sidebar.php");
$id=$_GET['id'];
$qry="select * from tours where tour_id='$id'";
$result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
$row=mysqli_fetch_array($result);
?>

<div class="content-body">

            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                            <h4 class="card-title" style="text-align:center;" >Edit Tours</h4>
                            <div class="col-lg-13 ml-auto text-right">
                                <a href="./table-tour.php">
                                    <button class="btn btn-primary text-right" >Back</button>
                                </a>
                            </div>
                            <br>
                                <div class="form-validation">
                                    <form class="form-valide" action="#" method="post">
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-dest_name">Tour Type:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-tour_type" name="tour_type" placeholder="Enter type of tour.." required value="<?php  echo $row['tour_type']; ?>" >
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-tour_name">Name of tour:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-tour_name" name="tour_name" placeholder="Enter name of your tour.." required value="<?php  echo $row['tour_name']; ?>">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-dest_id">Destination:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <select class="form-control" name="dest_id" id="dest_id" required >
                                            <?php
                                            $qry2 = "select * from destination";
                                            $result2=mysqli_query($conn,$qry2);

                                                while ($destination = mysqli_fetch_array($result2,MYSQLI_ASSOC)):; 
                                            ?>
                                                <option value='<?php echo $destination['dest_id'];?>'<?php if($destination['dest_id'] == $row['dest_id']) echo 'selected'; ?> ><?php echo $destination['dest_name']; ?></option>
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
                                                <input type="text" class="form-control" id="val-duration" name="duration" placeholder="Enter duration.." required value="<?php  echo $row['duration']; ?>">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-price">Price:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-price" name="price" placeholder="Enter price.." required value="<?php  echo $row['price']; ?>">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-start_date">Starting Date:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-start_date" name="start_date" placeholder="Enter starting date of tour.." required value="<?php  echo $row['start_date']; ?>">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-end_date">Ending Date:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-end_date" name="end_date" placeholder="Enter ending date of tour.." required value="<?php  echo $row['end_date']; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <div class="col-lg-8 ml-auto">
                                                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                                <?php
                                                if(isset($_POST['submit']))
                                                {
                                                    
                                                    $qry="update tours set tour_type='".$_POST['tour_type']."',tour_name='".$_POST['tour_name']."',dest_id='".$_POST['dest_id']."',duration='".$_POST['duration']."',price='".$_POST['price']."',start_date='".$_POST['start_date']."',end_date='".$_POST['end_date']."' where tour_id='$id'";
                                                    mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                                    header('location:table-tour.php');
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
include("layouts/footer.php");
ob_flush();
?>
