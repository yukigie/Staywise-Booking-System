<?php require_once "controllerUserData.php"; ?>
<?php 
$email = $_SESSION['email'];
// if($email == false){
//   header('Location: login-user.php');
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Code Verification</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="login_style2.css">
    <link rel="shortcut icon" href="img/logo.png">
</head>
<body>

        <div class="header" style="padding: 10px 20px 5px 20px; text-align: center; background-color: #795B30;"> 

         <h3 class="title" id="exampleModalLabel" style="text-align: left; color: white; ">Code Verification</h3>

          <hr> 

          <a href="Login-home.php" style="float: right; padding: 20px; color: #fff; font-size: 25px; margin-top: -65px;">< <span>Back</span></a>

        <hr class="hr2">



    <div class="container">
     
        <div class="row">
            <div class="col-md-4 offset-md-4 form" style="background-color: #fff;">
                <form action="reset-code.php" method="POST" autocomplete="off">
                    <h5 class="text-center" style="color: #333; margin-bottom: 30px;">Enter OTP</h5>
                    <?php 
                    if(isset($_SESSION['info'])){
                        ?>
                        <div class="alert alert-success text-center" style="padding: 0.4rem 0.4rem">
                            <?php echo $_SESSION['info']; ?>
                        </div>
                        <?php
                    }
                    ?>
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
                    <div class="form-group">
                        <input class="form-control" type="number" name="otp" placeholder="Enter code" required>
                    </div>
                    <div class="form-group">
                        <input class="form-control button" type="submit" name="check-reset-otp" value="Submit">
                    </div>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>