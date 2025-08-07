<?php require_once "controllerUserData.php"; ?>
<?php
if($_SESSION['info'] == false){
    header('Location: login-user.php');  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="login_style2.css">
</head>
<body>

      <div class="header" style="padding: 10px 20px 5px 20px; text-align: center; background-color: #795B30;"> 

         <h3 class="title" id="exampleModalLabel" style="text-align: left; color: white; ">Password Succesfully Change!</h3>

          <hr> 

          
        <hr class="hr2">


    <div class="container">
        <div class="row">
            <div class="col-md-4 offset-md-4 form login-form" style="background-color: #fff;">
            <?php 
            if(isset($_SESSION['info'])){
                ?>
                <div class="alert alert-success text-center">
                <?php echo $_SESSION['info']; ?>
                </div>
                <?php
            }
            ?>
                <form action="login-user.php" method="POST">
                    <div class="form-group">
                        <input class="form-control button" type="submit" name="login-now" value="Login Now">
                    </div>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>