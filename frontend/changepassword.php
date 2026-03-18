<?php
ob_start();
session_start();
include("layouts/head.php");
include("connect.php");
include("layouts/header2.php");
?>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white animated slideInDown">Change Password</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Profile</a></li>
                                <li class="breadcrumb-item text-white active" aria-current="page">Change Password</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->


    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Change Password</h6>
                <h1 class="mb-5">Change Your Password Here!!</h1>
            </div>
            <div class="row g-4 justify-content-center">
                
                <div class="col-lg-4 col-md-12 wow fadeInUp" data-wow-delay="0.5s" >
                    <form method="post">
                        <div class="row g-3">
                            
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="password" class="form-control" id="curr_password" name="curr_password" placeholder="Enter your current password">
                                    <label for="curr_password">Password</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter your new password">
                                    <label for="new_password">New Password</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="password" class="form-control" id="rpt_password" name="rpt_password" placeholder="Repeat your new password">
                                    <label for="rpt_password">Repeat Password</label>
                                </div>
                            </div>                           

                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" name="submit" type="submit">Update</button>
                                <?php
                                     if(isset($_POST['submit']))
                                     {
                                        
                                         
                                         $qry="select * from users where user_id='".$_SESSION['user_id']."' and password='".$_POST['curr_password']."'";
                                         $result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                         $count=mysqli_num_rows($result);
                                         $row=mysqli_fetch_array($result);
                                         if($count > 0)
                                         {
                                             if ($_POST["new_password"]===$_POST["rpt_password"])
                                             {
                                                 $qry2="update users set password='".$_POST['new_password']."' where user_id='".$_SESSION['user_id']."'";
                                                 mysqli_query($conn,$qry2) or die(mysqli_error($conn));
                                                 echo "Password Changed sucessfully";
                                                 header('location:login.php');
                                             }
                                             else
                                                 echo "New password and repeated password are incorrect";
                                         }
                                         else
                                         echo " Invalid password";
                                     }
                                ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->

<?php
include("layouts/footer2.php");
ob_flush();
?>