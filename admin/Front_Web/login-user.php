<?php require_once "controllerUserData.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="login_style2.css">
    <link rel="shortcut icon" href="img/logo.png">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4 offset-md-2 form login-form" style="background: url(img/bglogin1.png); background-size:cover; background-position: center;">
                <form action="login-user.php" method="POST" autocomplete="">
                    <h4 class="text-center">Login Your Account</h4>
                   
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Email Address" required autocomplete="off" value="<?php echo $email ?>">
                    </div>
                    <div class="form-group">
                        <label style="margin-top: 20PX;">Password</label>
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                    <div class="link forget-pass text-left"><a href="forgot-password.php">Forgot password?</a></div>
                    <div class="form-group">
                        <input class="form-control button" type="submit" name="login" value="Login">
                    </div>

                     <?php
                    if(count($errors) > 0){
                        ?>
                        <div class="alert alert-danger text-center">
                            <?php
                            foreach($errors as $showerror){
                                echo $showerror;
                            }
                            ?>
                        </div>
                        <?php
                    }
                    ?>
                    
                    <div class="link login-link text-center">Doesn't have an account yet? <a href="signup-user.php">Create here</a></div>
                </form>
            </div>

            <div class="col-md-4" style="margin-left: -15px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                <img src="img/house.jpg">
            </div>

        </div>
    </div>
    
</body>
</html>