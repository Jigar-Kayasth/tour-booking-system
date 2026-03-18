<?php
ob_start();
include("connect.php");
include("layouts/head.php");
include("layouts/header.php");
include("layouts/sidebar.php");
?>

<div class="content-body">

            <div class="login-form-bg h-100">
                <div class="container h-100">
                    <div class="row justify-content-center h-100">
                        <div class="col-xl-6">
                            <div class="form-input-content">
                                <div class="card login-form mb-0">
                                    <div class="card-body pt-5">
                                        <a class="text-center" href="index.php"> <h4>Change Password</h4></a>
                
                                        <form class="mt-5 mb-5 login-input" method="post">
                                            <div class="form-group">
                                                <input type="password" class="form-control" placeholder="Current Password" name="curr_pswd" required>
                                            </div>
                                            <div class="form-group">
                                                <input type="password" class="form-control" placeholder="New Password" name="new_password" required>
                                            </div>
                                            <div class="form-group">
                                                <input type="password" class="form-control" placeholder="Repeat Password" name="rpt_password" required>
                                            </div>
                                            <button class="btn login-form__btn submit w-100" name="submit">Update</button>
                                            <?php
                                                if(isset($_POST['submit']))
                                                {
                                                   
                                                    
                                                    $qry="select * from admin_login where admin_id='".$_SESSION['admin_id']."' and password='".$_POST['curr_pswd']."'";
                                                    $result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                                    $count=mysqli_num_rows($result);
                                                    $row=mysqli_fetch_array($result);
                                                    if($count > 0)
                                                    {
                                                        if ($_POST["new_password"]===$_POST["rpt_password"])
                                                        {
                                                            $qry2="update admin_login set password='".$_POST['new_password']."' where admin_id='".$_SESSION['admin_id']."'";
                                                            mysqli_query($conn,$qry2) or die(mysqli_error($conn));
                                                            echo "Password Changed sucessfully";
                                                        }
                                                        else
                                                            echo "New password and repeated password are incorrect";
                                                    }
                                                    else
                                                    echo " Invalid password";
                                                }
                                            ?>
                                        </form>
                                    </div>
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
