<?php require_once "controllerUserData.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup Form</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="login_style.css">
    <link rel="shortcut icon" href="img/logo.png">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4 offset-md-4 form" style="background-color: #686868;">
                <form action="signup-user.php" method="POST" autocomplete="off" onsubmit="return validatePassword()">
                    <h2 class="text-center" style="color: white;">Create Account</h2>
                    <p class="text-center" style="color: white;">Create New Account Here</p>
                    <?php
                    if(count($errors) == 1){
                        ?>
                        <div class="alert alert-danger text-center">
                            <?php
                            foreach($errors as $showerror){
                                echo $showerror;
                            }
                            ?>
                        </div>
                        <?php
                    }elseif(count($errors) > 1){
                        ?>
                        <div class="alert alert-danger">
                            <?php
                            foreach($errors as $showerror){
                                ?>
                                <li><?php echo $showerror; ?></li>
                                <?php
                            }
                            ?>
                        </div>
                        <?php
                    }
                    ?>
                    <div class="form-group">
                        <input class="form-control" type="text" name="name" placeholder="Full Name" required value="<?php echo $name ?>">
                         <input class="form-control" type="hidden" name="sender" value="gsample219@gmail.com">
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="email" name="email" placeholder="Email Address" required value="<?php echo $email ?>">
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="password" name="password" placeholder="Password" required>
                    </div>
                    <span id="passwordError" style="color: red;"></span><br>
                    <div class="form-group">
                        <input class="form-control" type="password" name="cpassword" placeholder="Confirm password" required>
                    </div>
                     <span id="passwordError" style="color: red;"></span><br>
                    <div class="form-group">
                        <input class="form-control button" type="submit" id="signup" name="signup" value="Signup">
                    </div>
                    <div class="link login-link text-center">Already a member? <a href="login-user.php">Login here</a></div>
                </form>
            </div>
        </div>
    </div>


    <script>
        function validatePassword() {
            var password = document.getElementById("password").value;
            var cpassword = document.getElementById("cpassword").value;
            var passwordError = document.getElementById("passwordError");

            // Regular expression for password validation
            var regex = /^(?=.*[0-9])(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;

            if (!regex.test(password)) {
                passwordError.textContent = "Password must be at least 8 characters long and contain at least one number and one special character.";
                return false;
            }

            if (password !== cpassword) {
                passwordError.textContent = "Passwords do not match!";
                return false;
            }

            passwordError.textContent = "";
            return true;
        }
    </script>
    
</body>
</html>