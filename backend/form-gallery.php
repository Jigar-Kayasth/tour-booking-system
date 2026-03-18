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
                                <a href="./table-gallery.php">
                                    <button class="btn btn-primary" >Back</button>
                                </a>
                            </div>
                            <br>
                                <div class="form-validation">
                                    <form class="form-valide" action="#" method="post" enctype="multipart/form-data">
                                        
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-img_name">Image name: <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <input type="file" class="form-control" id="val-img_name" name="img_name" accept="image/png, image/jpeg" required>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <div class="col-lg-8 ml-auto">
                                                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                                <?php
                                                if(isset($_POST['submit']))
                                                {
                                                   
                                                    $newname= $_FILES['img_name']["name"];
                                                    $target= 'gallery/'.$newname;
                                                    move_uploaded_file($_FILES['img_name']["tmp_name"], $target);                                                    
                                                    $qry="insert into gallery values('','".$newname."')";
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