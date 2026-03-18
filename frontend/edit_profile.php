<?php
ob_start();
session_start();
include("layouts/head.php");
include("layouts/header2.php");
include("connect.php");
$qry="select * from users where user_id='".$_SESSION['user_id']."'";
$result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
$row=mysqli_fetch_array($result);
?>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white animated slideInDown">Profile..</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                                <li class="breadcrumb-item text-white active" aria-current="page">Profile</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->


    <!-- Edit Profile Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Profile</h6>
                <h1 class="mb-5">Edit Your Profile Here!!</h1>
            </div>
            <div class="row g-4 justify-content-center">
                
                <div class="col-lg-4 col-md-12 wow fadeInUp" data-wow-delay="0.5s" >
                    <form method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" value="<?php  echo $row['name']; ?>">
                                    <label for="name">Your Name</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" value="<?php  echo $row['email']; ?> ">
                                    <label for="email">Your Email</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="contact_number" name="contact_number" placeholder="Your Contact No.." value="<?php  echo $row['contact_number']; ?> ">
                                    <label for="contact_number">Your Contact No.</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave your address here" id="address" name="address" style="height: 100px"><?php  echo $row['address']; ?></textarea>
                                    <label for="address">Your Address</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" name="submit" type="submit">Edit</button>
                                <?php
                                    if(isset($_POST['submit']))
                                    {
                                        
                                        $qry="update users set name='".$_POST['name']."',email='".$_POST['email']."',contact_number='".$_POST['contact_number']."',address='".$_POST['address']."' where user_id='".$_SESSION['user_id']."'";
                                        mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                        echo "Updated Successfully";
                                        header('Location: edit_profile.php');
                                    }
                                ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Profile End -->

<?php
include("layouts/footer2.php");
ob_flush();
?>