<?php require_once "controllerUserData.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup Form</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="login_style2.css">
    <link rel="shortcut icon" href="img/logo.png">
</head>
<body>

      <div class="header" style="padding: 10px 20px 5px 20px; text-align: center; background-color: #795B30;"> 

         <h3 class="title" id="exampleModalLabel" style="text-align: left; color: white;">Create Account</h3>
         
        <hr> 

          <a href="Login-home.php" style="float: right; padding: 20px; color: #fff; font-size: 25px; margin-top: -65px;">< <span>Back</span></a>

        <hr class="hr2">

      </div>


       

    <div class="container">
        <div class="row">
            <div class="col-md-4 offset-md-4 form" style="background-color: #fff;">
                <form action="signup-user.php" method="POST" autocomplete="">
                    <h5 class="text-center" style="color: #333; margin-bottom: 30px;">Sign Up Here!</h5>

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
                        <input class="form-control" type="text" name="name" placeholder="Full Name" required value="<?php echo $name ?>" autocomplete="off">
                         <input class="form-control" type="hidden" name="sender" value="gsample219@gmail.com">
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="email" name="email" placeholder="Email Address" required value="<?php echo $email ?>" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="password" name="password" placeholder="Password" required>
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="password" name="cpassword" placeholder="Confirm password" required>
                    </div>
                    <div class="form-group">
                        <input class="form-control button" type="submit" id="signup" name="signup" value="Signup">
                    </div>
                    <div class="link login-link text-center">Already a member? <a href="login-user.php">Login here</a></div>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>