<?php
ob_start();
include("layouts/head.php");
include("connect.php");
include("layouts/header.php");
?>

<style>
        .invalid-feedback {
            color: red;
            display: none; /* Initially hide the error message */
        }
    </style>
    <script> 
        function validateForm() {
            let name = document.forms["registration"]["name"].value;
            let email = document.forms["registration"]["email"].value;
            let password = document.forms["registration"]["password"].value;
            let contact = document.forms["registration"]["contact_number"].value;
            let address = document.forms["registration"]["address"].value;

            let errorElement = document.getElementById("nameError");
            let emailidElement = document.getElementById("emailidError");
            let passwordElement = document.getElementById("passwordError");
            let contactElement = document.getElementById("contactError");
            let addressElement = document.getElementById("addressError");
            

            if (name.trim() === "")
            {
                            errorElement.style.display = "block"; // Display the error message
                            return false;
            } 
            else 
            {
                            errorElement.style.display = "none"; // Hide the error message if the input is valid
            }
            if (email.trim() === "")
            {
                        emailidElement.style.display = "block"; // Display the error message
                            return false;
            } 
            else if (!isValidEmail(email.trim())) 
            {
                        emailidElement.innerHTML = "Please enter a valid email address.";
                        emailidElement.style.display = "block";
                        return false;
                    } 
            else 
            {
                        emailidElement.style.display = "none"; // Hide the error message if the input is valid
            }
            if (password.trim() === "")
            {
                        passwordElement.style.display = "block"; // Display the error message
                            return false;
            } 
            else 
            {
                        passwordElement.style.display = "none"; // Hide the error message if the input is valid
            }
            if (contact.trim() === "")
            {
                        contactElement.style.display = "block"; // Display the error message
                            return false;
            } 
            else if (!/^\d{10}$/.test(contact.trim())) 
            {
                        contactElement.innerHTML = "Please enter a valid 10-digit contact number.";
                        contactElement.style.display = "block";
                        return false;
                    }
            else 
            {
                        contactElement.style.display = "none"; // Hide the error message if the input is valid
            }
            if (address.trim() === "")
            {
                            addressElement.style.display = "block"; // Display the error message
                            return false;
            } 
            else 
            {
                            addressElement.style.display = "none"; // Hide the error message if the input is valid
            }
        }
        function isValidEmail(email)
        {
            // Regular expression for a simple email validation with '.' and '@' symbols
            const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            return emailRegex.test(email);
        }
    </script>


        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white animated slideInDown">Registeration Page</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                                <li class="breadcrumb-item text-white active" aria-current="page">Register</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->


    <!-- Registeration form Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Registeration Page</h6>
                <h1 class="mb-5">Register Yourself Here!!</h1>
            </div>
            <div class="row g-4 justify-content-center">
                
                <div class="col-lg-4 col-md-12 wow fadeInUp" data-wow-delay="0.5s" >
                    <form name="registration" method="post" onsubmit="return validateForm()" >
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name">
                                    <label for="name">Your Name</label>
                                    <div class="invalid-feedback" id="nameError">Please Enter Valid Name.</div>

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" name="email" placeholder="Your Email">
                                    <label for="email">Your Email</label>
                                    <div class="invalid-feedback" id="emailidError">Please Enter valid emailid.</div>

                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="password" class="form-control" name="password" placeholder="Enter your password">
                                    <label for="password">Password</label>
                                    <div class="invalid-feedback" id="passwordError">Please Enter password.</div>

                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="contact_number" placeholder="Your Contact No..">
                                    <label for="contact_number">Your Contact No.</label>
                                    <div class="invalid-feedback" id="contactError">Please Enter contact no.</div>

                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave your address here" name="address" style="height: 100px"></textarea>
                                    <label for="address">Your Address</label>
                                    <div class="invalid-feedback" id="addressError">Please Enter valid address.</div>

                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" name="submit" type="submit">Register</button>
                                <?php
                                    if(isset($_POST['submit']))
                                    {
                                        $qry="insert into users values('','".$_POST['name']."','".$_POST['email']."','".$_POST['password']."','".$_POST['contact_number']."','".$_POST['address']."')";
                                        mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                        echo "Registered Successfully";
                                        header('location:login.php');
                                    }
                                ?>
                            </div>
                        </div>
                    </form>
                    <div class="text-center" data-wow-delay="0.1s">
                        <a class="small" href="login.php">Already have a account? Log In!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Registeration form End -->
     
<?php
include("layouts/footer.php");
ob_flush();
?>