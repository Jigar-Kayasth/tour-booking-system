<div class="header">    
            <div class="header-content clearfix">
                
                <div class="nav-control">
                    <div class="hamburger">
                        <span class="toggle-icon"><i class="icon-menu"></i></span>
                    </div>
                </div>
                
                <div class="header-right">
                    <ul class="clearfix">
                        
                        <li class="icons ">
                            <a class="log-user">
                                <span><?php session_start(); echo $_SESSION['name']; ?></span> 
                            </a>
                        </li>
                        <?php 
                        if($_SESSION['name']==null)
                        {
                            header('location:index.php');
                        }
                        ?>
                        <li class="icons dropdown">
                            <div class="user-img c-pointer position-relative"   data-toggle="dropdown">
                                <span class="activity active"></span>
                                <img src="images/user/1.png" height="40" width="40" alt="">
                            </div>
                            <div class="drop-down dropdown-profile animated fadeIn dropdown-menu">
                                <div class="dropdown-content-body">
                                    <ul>
                                        <li><a href="changepassword.php"><i class="icon-key"></i> <span>Change Password</span></a></li>

                                        <hr class="my-2">
                                        <li>
                                            <a href="logout.php" target="self"><i class="icon-lock"></i> <span>Log Out</span></a>
                                        </li>
                                        
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>