<?php
ob_start();
include("connect.php");

include("layouts/head.php");
include("layouts/header.php");
?>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white animated slideInDown">Login Page</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item text-white active" aria-current="page">Login page</li>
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
                <h6 class="section-title bg-white text-center text-primary px-3">Log In Page</h6>
                
            </div>
            <div class="row g-4 justify-content-center">
                
                <div class="col-lg-4 col-md-12 wow fadeInUp" data-wow-delay="0.5s" >
                    <form method="post">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required>
                                    <label for="email">Your Email</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                                    <label for="password">Password</label>
                                </div>
                            </div>

                           <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" name="submit" type="submit">Login</button>
                                <?php
                                   if(isset($_POST['submit']))
                                   {
                                    
                                    $qry="select * from users where email='".$_POST['email']."' and password='".$_POST['password']."'";
                                    $result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                    $count=mysqli_num_rows($result);
                                    $row=mysqli_fetch_array($result);
                                    if($count > 0)
                                    {
                                        session_start();
                                        $_SESSION['user_id']=$row['user_id'];
                                        $_SESSION['username']=$row['name'];
                                        header('location:index.php');
                                    }
                                    else
                                        echo "Invalid email or password";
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
ob_flush();
include("layouts/footer.php");
?>