<?php
ob_start();
include("connect.php");
include("layouts/head.php");
include("layouts/header.php");
include("layouts/sidebar.php");

$id=$_GET['id'];
$qry="select * from gallery where img_id='$id'";
$result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
$row=mysqli_fetch_array($result);
?>

<div class="content-body">

            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                            <h4 class="card-title" style="text-align:center;" >Edit Gallery</h4>
                            <div class="col-lg-13 ml-auto text-right">
                                <a href="./table-gallery.php">
                                    <button class="btn btn-primary text-right" >Back</button>
                                </a>
                            </div>
                            <br>
                                <div class="form-validation">
                                <form class="form-valide" action="#" method="post" enctype="multipart/form-data">

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-img_name">Image Name: <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <input type="file" class="form-control" id="val-img_name" name="img_name" required accept="image/png, image/jpeg" >
                                            <img src="gallery/<?php echo $row['img_name']; ?>" width="50" height="50">
                                        </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <div class="col-lg-8 ml-auto">
                                                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                                <?php
                                                if(isset($_POST['submit']))
                                                {
                                                    if($_FILES["img_name"]["name"]!= "") {
                                                        $newname = $_FILES["img_name"]["name"]; 
                                                        $target = 'gallery/'.$newname;
                                                        move_uploaded_file( $_FILES['img_name']['tmp_name'], $target);
                                                        $qry="update gallery set tour_id='".$_POST['tour_id']."',img_name='".$newname."' where img_id='$id'";
                                                    } 
                                                    mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                                    header('location:table-gallery.php');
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
