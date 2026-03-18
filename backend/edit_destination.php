<?php
ob_start();
include("connect.php");
include("layouts/head.php");
include("layouts/header.php");
include("layouts/sidebar.php");

$id=$_GET['id'];
$qry="select * from destination where dest_id='$id'";
$result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
$row=mysqli_fetch_array($result);
?>

<div class="content-body">

           <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                            <h4 class="card-title" style="text-align:center;" >Edit Destinations</h4>
                            <div class="col-lg-13 ml-auto text-right">
                                <a href="./table-destination.php">
                                    <button class="btn btn-primary text-right" >Back</button>
                                </a>
                            </div>
                            <br>
                                <div class="form-validation">
                                <form class="form-valide" action="#" method="post">
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-dest_name">Name of Destination:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-dest_name" name="dest_name" placeholder="Enter name of destinstion place.." required value="<?php  echo $row['dest_name']; ?> ">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-country">Destination's Country:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-country" name="country" placeholder="Enter country.." required value="<?php  echo $row['country']; ?> ">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-city">Destination's City:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-city" name="city" placeholder="Enter city.." required value="<?php  echo $row['city']; ?> ">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-description">Description: <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <textarea class="form-control" id="val-description" name="description" placeholder="Enter Description.." required rows="4" cols="25"><?php  echo $row['description']; ?></textarea>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <div class="col-lg-8 ml-auto">
                                                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                                <?php
                                                if(isset($_POST['submit']))
                                                {
                                                    
                                                    $qry="update destination set dest_name='".$_POST['dest_name']."',country='".$_POST['country']."',city='".$_POST['city']."',description='".$_POST['description']."' where dest_id='$id'";
                                                    mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                                    header('location:table-destination.php');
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
