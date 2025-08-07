<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width initial-scale=1.0">
<title> LOGIN </title>
<link rel="stylesheet" href="style.css">

</head>
<body>
<div class="wrapper">
<div class="form-box login">
<h2>Login Your Account</h2>
<form action="login.php" method="POST">
	<div class="input-box">
    <input type="text" required>
    <label>Username/Email</label>
    </div>
<div class="input-box">
    <input type="Password" required>
    <label>Password</label>
</div>
<div class="forget-link">
    <a href="password-reset.php" class="forget-link"> Forget Password? </a> </div>
    <div>
</div>


    
<button type="submit" name = "login_now_btn"class="btn btn-success" >Login Now</button>

    </form>
</div>  
    <div class="info-text login">
    </div>
</div>
</body>
</html>