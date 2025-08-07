<?php require_once "controllerUserData.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="login_style2.css">
    <link rel="shortcut icon" href="img/logo.png">
</head>
<body>

     <div class="header" style="padding: 10px 20px 5px 20px; text-align: center; background-color: #795B30;"> 

         <h3 class="title" id="exampleModalLabel" style="text-align: left; color: white; ">Forgot Password</h3>

          <hr> 

          <a href="Login-home.php" style="float: right; padding: 20px; color: #fff; font-size: 25px; margin-top: -65px;">< <span>Back</span></a>

        <hr class="hr2">



    <div class="container">
        <div class="row">
            <div class="col-md-4 offset-md-4 form" style="background-color: #fff;">
                <form action="forgot-password.php" method="POST" autocomplete="off">
                    <h5 class="text-center" style="color: #333; margin-bottom: 30px;">Enter your email address</h5>
                    <?php
                        if(count($errors) > 0){
                            ?>
                            <div class="alert alert-danger text-center">
                                <?php 
                                    foreach($errors as $error){
                                        echo $error;
                                    }
                                ?>
                            </div>
                            <?php
                        }
                    ?>
                    <div class="form-group">
                        <input class="form-control" type="email" name="email" placeholder="Enter email address" required value="<?php echo $email ?>">

                         <input class="form-control" type="hidden" name="sender" value="gsample219@gmail.com">
                    </div>
                    <div class="form-group">
                        <input class="form-control button" type="submit" name="check-email" id="check-email" value="Continue">
                    </div>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>