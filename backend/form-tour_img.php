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
                                <a href="./table-tour_img.php">
                                    <button class="btn btn-primary" >Back</button>
                                </a>
                            </div>
                            <br>
                                <div class="form-validation">
                                    <form class="form-valide" action="#" method="post" enctype="multipart/form-data">
                                        
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-tour_id">Tour:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            
                                            <select class="form-control" name="tour_id" id="tour_id" required >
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
                                            <label class="col-lg-4 col-form-label" for="val-image_url">Image URL: <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <input type="file" class="form-control" id="val-image_url" name="image_url" accept="image/png, image/jpeg" required>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-image_description">Description:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <textarea class="form-control" id="val-image_description" name="image_description" placeholder="Enter Image Description.."  rows="4" cols="25" required></textarea>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <div class="col-lg-8 ml-auto">
                                                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                                <?php
                                                if(isset($_POST['submit']))
                                                {
                                                    $newname= $_FILES['image_url']["name"];
                                                    $target= 'gallery/'.$newname;
                                                    move_uploaded_file($_FILES['image_url']["tmp_name"], $target);                                                    
                                                    $qry="insert into tour_img values('','".$_POST['tour_id']."','".$newname."','".$_POST['image_description']."')";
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