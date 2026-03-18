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
                                <a href="./table-destination.php">
                                    <button class="btn btn-primary " >Back</button>
                                </a>
                            </div>
                            <br>
                                <div class="form-validation">
                                    <form class="form-valide" action="#" method="post">
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-dest_name">Name of Destination:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-dest_name" name="dest_name" placeholder="Enter name of destinstion place.." required>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-country">Destination's Country:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-country" name="country" placeholder="Enter country.." required>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-city">Destination's City:<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="val-city" name="city" placeholder="Enter city.." required>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-description">Description: <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <textarea class="form-control" id="val-description" name="description" placeholder="Enter Description.."  rows="4" cols="25" required></textarea>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <div class="col-lg-8 ml-auto">
                                                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                                <?php
                                                if(isset($_POST['submit']))
                                                {
                                                    
                                                    $qry="insert into destination values('','".$_POST['dest_name']."','".$_POST['country']."','".$_POST['city']."','".$_POST['description']."')";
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
