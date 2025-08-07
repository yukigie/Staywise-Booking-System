<?php require_once "controllerUserData.php"; ?>
<?php 
$email = $_SESSION['email'];
if($email == false){
  header('Location: login-user.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create a New Password</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="login_style.css">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4 offset-md-4 form" style="background-color: #686868;">
                <form action="new-password.php" method="POST" autocomplete="off" onsubmit="return validatePassword()">
                    <h2 class="text-center" style="color: white;">New Password</h2>
                    <?php 
                    if(isset($_SESSION['info'])){
                        ?>
                        <div class="alert alert-success text-center">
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
                        <input class="form-control" type="password" name="password" id="password" placeholder="Create new password" required>
                        <span id="passwordError" style="color: red;"></span><br>
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="password" name="cpassword" id="cpassword" placeholder="Confirm your password" required>
                        <span id="cpasswordError" style="color: red;"></span><br>
                    </div>
                    <div class="form-group">
                        <input class="form-control button" type="submit" name="change-password" value="Change">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function validatePassword() {
            var password = document.getElementById("password").value;
            var cpassword = document.getElementById("cpassword").value;
            var passwordError = document.getElementById("passwordError");
            var cpasswordError = document.getElementById("cpasswordError");

            // Regular expression for password validation
            var regex = /^(?=.*[0-9])(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;

            // Clear previous error messages
            passwordError.textContent = "";
            cpasswordError.textContent = "";

            if (!regex.test(password)) {
                passwordError.textContent = "Password must be at least 8 characters long and contain at least one number and one special character.";
                return false;
            }

            if (password !== cpassword) {
                cpasswordError.textContent = "Passwords do not match!";
                return false;
            }

            return true;
        }
    </script>
</body>
</html>