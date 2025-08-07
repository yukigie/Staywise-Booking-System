<?php

require 'db_con.php';
require_once "controllerUserData.php";

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="img/logo1.png">
    <link rel="stylesheet" type="text/css" href="style.css">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">

    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>

	<title>StayWise - Cavite</title>

	<style type="text/css">
		* {
			font-family: Arial, Helvetica, sans-family;"
		}
	</style>

</head>
<body>

	<?php


			if($_SERVER['REQUEST_METHOD']=='POST'){
		if (isset($_POST['search-btn'])) {

		    $House_Type=$_POST['House_Type'];
		    $Status=$_POST['Status'];
		    $search=$_POST['search'];

		  if ($House_Type == "" && $Status == "" && $search == "") {

			   	echo "<script> alert('Please Log in Or Create an Account First.'); 
			   	location.replace('Login-home.php') </script>";

		  	} else {


		  if ($House_Type == "") {

		    $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE Status='$Status' || City='$search'");

		     $res1 = mysqli_query($connection, "INSERT INTO `dashboard_items` (`Web_Views`,`Prop_Views`,`House_Type`,`Apartment_Type`,`Flat_Type`,`Building_Type`,`Office_Type`,`Villa_Type`) VALUES (0,1,0,0,0,0,0,0)");

			    if ($Status == "") {

			    $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE Property_Type='$House_Type' || City='$search'");

			   }

			   else if ($search == "") {

			    $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE Property_Type='$House_Type' || Status='$Status'");

			   }


		   } else {

		   	 $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE Property_Type='$House_Type' || Status='$Status' || City='$search'");

		   	 if ($House_Type == "House") {

		   	 	$res1 = mysqli_query($connection, "INSERT INTO `dashboard_items` (`Web_Views`,`Prop_Views`,`House_Type`,`Apartment_Type`,`Flat_Type`,`Building_Type`,`Office_Type`,`Villa_Type`) VALUES (0,1,1,0,0,0,0,0)");

		   	 }

		   	 else if ($House_Type == "Apartment") {

		   	 	$res1 = mysqli_query($connection, "INSERT INTO `dashboard_items` (`Web_Views`,`Prop_Views`,`House_Type`,`Apartment_Type`,`Flat_Type`,`Building_Type`,`Office_Type`,`Villa_Type`) VALUES (0,1,0,1,0,0,0,0)");

		   	 }

		   	 else if ($House_Type == "Flat") {

		   	 	$res1 = mysqli_query($connection, "INSERT INTO `dashboard_items` (`Web_Views`,`Prop_Views`,`House_Type`,`Apartment_Type`,`Flat_Type`,`Building_Type`,`Office_Type`,`Villa_Type`) VALUES (0,1,0,0,1,0,0,0)");

		   	 }

		   	 else if ($House_Type == "Building") {

		   	 	$res1 = mysqli_query($connection, "INSERT INTO `dashboard_items` (`Web_Views`,`Prop_Views`,`House_Type`,`Apartment_Type`,`Flat_Type`,`Building_Type`,`Office_Type`,`Villa_Type`) VALUES (0,1,0,0,0,1,0,0)");

		   	 }

		   	 else if ($House_Type == "Office") {

		   	 	$res1 = mysqli_query($connection, "INSERT INTO `dashboard_items` (`Web_Views`,`Prop_Views`,`House_Type`,`Apartment_Type`,`Flat_Type`,`Building_Type`,`Office_Type`,`Villa_Type`) VALUES (0,1,0,0,0,0,1,0)");

		   	 }

		   	 else if ($House_Type == "Villa") {

		   	 	$res1 = mysqli_query($connection, "INSERT INTO `dashboard_items` (`Web_Views`,`Prop_Views`,`House_Type`,`Apartment_Type`,`Flat_Type`,`Building_Type`,`Office_Type`,`Villa_Type`) VALUES (0,1,0,0,0,0,0,1)");

		   	 }

		   }

		  while($row=mysqli_fetch_assoc($res)){

		    $_SESSION['House_Type'] = $House_Type;
		    $_SESSION['Status'] = $Status;
		    $_SESSION['search'] = $search;

		    }

		  }
		}
	}

?>

<!-- First/Top Navigation bar -->

<header style="height: 65px; padding-top: 20px; position: fixed;">

	<img src="img/logo1.png" width="120" height="120">

		<input type="checkbox" id="menu-bar">
		<label for="menu-bar">menu</label>

	<nav class="navbar">
		<div class="dropdown" id="dropdownicon">
			  <button class="btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
			    <span class="ph--user-fill"></span>
			  </button>
			  <ul class="dropdown-menu dropdown-menu">
			    <li><a class="dropdown-item" href="#" id="loginbtn">Log In</a></li>
			    <li><a class="dropdown-item" href="signup-user.php" id="signinbtn">Sign up</a></li>
			    <li><hr class="dropdown-divider"></li>
			    <li><a class="dropdown-item" href="#" id="loginbtn1">Host Your Home</a></li>
			    <li><a class="dropdown-item" href="About.php">About</a></li>
			  </ul>
			</div>

	</nav>
</header>


<!-- Second/Bottom Navigation bar -->

<div class="Bottom-Nav" style="top: 64px;">
	
	
	<input type="checkbox" id="menu-bar1">
	<label for="menu-bar1">menu</label>

	<nav class="navbar1">
		
		<button id="sbtn"><span class="mingcute--house-fill"></span>Tiny Homes</button>
		<button id="sbtn"><span class="material-symbols--meeting-room"></span>Rooms</button>
		<button id="sbtn"><span class="mdi--house-city"></span>Apartment Type</button>
		<button id="sbtn"><span class="material-symbols--cabin"></span>Cabin</button>
		<button id="sbtn"><span class="material-symbols-light--villa"></span>Villa</button>
		<button id="sbtn"><span class="ri--building-4-fill"></span>Condo</button>
		<button id="sbtn"><span class="majesticons--beach"></span>Beach Front</button>
		<button id="sbtn"><span class="solar--home-bold"></span>Home</button>

		<button id="sbtn"><span class="mingcute--house-2-line"></span>Luxe</button>
		<button id="sbtn"><span class="material-symbols--camping"></span>Campers</button>
		<button id="sbtn"><span class="cbi--roomspool"></span>Amazing Pools</button>
		<button id="sbtn"><span class="material-symbols--nature-people"></span>Nature</button>
		
	</nav>

</div>


<!-- Searching Bars -->

<div class="search-bars">
	<center>

		
		<button class="search-btn" id="search-btn" name="search-btn" role="button"><span class="text"><b>Start Your Wise Choice Here</b></span></button>

	</center>
</div>



  <!-- Login Modal (Bootstrap MODAL) -->

    <div class="modal fade" id="appointmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="padding-top: 0px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal">
                <div class="modal-header" style="padding: 5px 30px 30px; text-align: center; background-color: #795B30;">

                    <h4 class="modal-title" id="exampleModalLabel">Welcome To StayWise!</h4>

                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: white; background-color: transparent; border: none;">
                        <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                    </button>

                    <hr> 
                    <hr class="hr2">
                </div>

              
                    <div class="modal-body content-center" style="text-align: center; padding: 1px 1px 1px 1px;">

                  <form action="Login-home.php" method="POST" autocomplete="off" id="PlainForm1" name="PlainForm1">


                    <div class="row" style="box-shadow: none; background-color: #fff;">

                    
                    <input type="hidden" name="title" id="title" value="<?php echo $row['Title']; ?>">

                <h5 style="margin-bottom: 30px; margin-top: 20px; color: #333; float: left;">Please Login First to proceed</h5>

                  <?php
                    if(count($errors) > 0){
                        ?>
                        <div class="alert alert-danger text-center" style="text-transform: none;">
                            <?php
                            foreach($errors as $showerror){
                                echo $showerror;
                            }
                            ?>
                        </div>
                        <?php
                    }
                    ?>

                    <div class="col-lg-12" style="padding-top: 1px;">
                        <div class="form-group">
                            <input type="text" name="email" id="email" class="form-control" style=" font-size: 17px;" placeholder="* Enter Email Address" required>


                        </div>
                    </div>

                     <div class="col-lg-12" style="padding-top: 20px;">
                        <div class="form-group">
                            <input type="Password" name="password" id="password" class="form-control" style=" font-size: 17px;" placeholder="* Enter Password" required>
                        </div>
                    </div> 

                    <div class="link forget-pass" style="margin-top: 20px;"><a href="forgot-password.php">Forgot password?</a></div>  
               
                
                    <style>
                        #appointmodal input {
                          box-shadow: 0 0 1px 0 #333;
                          text-transform: none;
                        }

                        #appointmodal input:focus {
                          border-radius: 5px;
                          border-color: #97D9FD;
                          box-shadow: 0 0 2px 2px #97D9FD;
                        }
                        #appointmodal .btn {
                          width: 100%;
                          background-color: #795B30;
                          border-color: transparent;
                          margin-top: 30px;
                          color: #fff;
                        }
                        #appointmodal .btn:hover {
                          background-color: #333333;
                          
                        }
                    </style>



                    </div>

                        <button type="submit" name="login" id="login" class="btn">Continue</button>

                </form>

                    </div>


                    </div>
                     


            </div>
        </div>



<!-- (What Do We Do) Cards -->

<center>
<div class="container" style="position: absolute; margin-top: 32%; margin-left: 7%;">
	<div class="row justify content-center">


		<h1 class="top-title">What We Do</h1>
		<hr>
		<hr class="hr2">

		<div class="col-lg-3 col-md-6">
			<div class="card" style="width: 19rem;">
				<img src="img/F1.jpg" width="300" height="200">
				<div class="card-body text-center">
					<h5 class="card-title">Accommodation Booking</h5>
						<p class="card-text">
							Our booking system allows users to seamlessly book accommodations for their stays.
						</p>
						<!-- <a href="#" class="btn btn-secondary"> Go Somewhere</a> -->
				</div>
			</div>
		</div>

		<div class="col-lg-3 col-md-6">
			<div class="card" style="width: 19rem;">
				<img src="img/F2.jpg" width="300" height="200">
				<div class="card-body text-center">
					<h5 class="card-title">Reservation Management</h5>
						<p class="card-text">
							Our system provides comprehensive reservation management tools for both users and hosts.
						</p>
						<!-- <a href="#" class="btn btn-secondary"> Go Somewhere</a> -->
				</div>
			</div>
		</div>

		<div class="col-lg-3 col-md-6">
			<div class="card" style="width: 19rem;">
				<img src="img/F3.jpg" width="300" height="200">
				<div class="card-body text-center">
					<h5 class="card-title">User and Host Reviews</h5>
						<p class="card-text">
							Our system includes a review feature that allows users to leave feedback on their stays and hosts to leave feedback on their guests.
						</p>
						<!-- <a href="#" class="btn btn-secondary"> Go Somewhere</a> -->
				</div>
			</div>
		</div>

		<div class="col-lg-3 col-md-6">
			<div class="card" style="width: 19rem;">
				<img src="img/F4.jpg" width="300" height="200">
				<div class="card-body text-center">
					<h5 class="card-title">Customer Support and Assistance </h5>
						<p class="card-text">
							We offer dedicated customer support to assist users and hosts with any issues or queries.
						</p>
						<!-- <a href="#" class="btn btn-secondary"> Go Somewhere</a> -->
				</div>
			</div>
		</div>

	</div>
	
</div>
</center>

	<button class="btn btn-primary" type="button" id="chatbotopen" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions">
		<i class="fa fa-comment" aria-hidden="true" data-bs-toggle="tooltip" data-bs-placement="top" title="Click For Any Concerns."></i>
	</button>

	<div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
	  <div class="offcanvas-header">
	    <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel">Ask Our Chatbot For Any Concerns</h5>
	    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
	  </div>
	  <div class="offcanvas-body">
	    <!-- CHATBOT PANEL AND DESIGN -->


               <div class="wrapper">
		        <div class="form">
		            <div class="bot-inbox inbox">
		                <div class="icon">
		                    <i class="fas fa-user"></i>
		                </div>
		                <div class="msg-header">
		                    <p>Hello there, how can I &nbsp;assist you?</p>
		                </div>
		            </div>

		            <div class="FAQS" style="width: 100%; text-align: center;">

		            	<?php

						        $query = "SELECT * FROM chatbot WHERE id=1";
						        $query_run = mysqli_query($connection, $query);

						        if($row = mysqli_fetch_assoc($query_run))
						        {

						           
				        ?>
		                	<button value="<?php echo $row['queries']; ?>" id="faq1" onclick="FAQS()"><?php echo $row['queries']; ?></button>
		             
		                 <?php

				            }
				           
				            ?>

				        <?php

						        $query = "SELECT * FROM chatbot WHERE id=2";
						        $query_run = mysqli_query($connection, $query);

						        if($row = mysqli_fetch_assoc($query_run))
						        {

						           
				        ?>
		                	<button value="<?php echo $row['queries']; ?>" id="faq2" onclick="FAQS1()"><?php echo $row['queries']; ?></button>
		             
		                 <?php

				            }
				           
				            ?>

				         <?php

						        $query = "SELECT * FROM chatbot WHERE id=3";
						        $query_run = mysqli_query($connection, $query);

						        if($row = mysqli_fetch_assoc($query_run))
						        {

						           
				        ?>
		                	<button value="<?php echo $row['queries']; ?>" id="faq3" onclick="FAQS2()"><?php echo $row['queries']; ?></button>
		             
		                 <?php

				            }
				           
				            ?>


				        <?php

						        $query = "SELECT * FROM chatbot WHERE id=4";
						        $query_run = mysqli_query($connection, $query);

						        if($row = mysqli_fetch_assoc($query_run))
						        {

						           
				        ?>
		                	<button value="<?php echo $row['queries']; ?>" id="faq4" onclick="FAQS3()"><?php echo $row['queries']; ?></button>
		             
		                 <?php

				            }
				           
				            ?>


				        <?php

						        $query = "SELECT * FROM chatbot WHERE id=5";
						        $query_run = mysqli_query($connection, $query);

						        if($row = mysqli_fetch_assoc($query_run))
						        {

						           
				        ?>
		                	<button value="<?php echo $row['queries']; ?>" id="faq5" onclick="FAQS4()"><?php echo $row['queries']; ?></button>
		             
		                 <?php

				            }
				           
				            ?>

		                </div>

		        </div>
		        <!-- <form action="Homepage.php" method="POST"> -->
		        <div class="typing-field">
		            <div class="input-data">
		                <input id="data" type="text" name="data" placeholder="Type something here..">
		                <button id="send-btn" name="send-btn">Send</button>
		            </div>
		        </div>
		       <!--  </form> -->
		    </div>

	  </div>
	</div>

	

<!-- (Recent Properties) Cards -->

<center>
<div class="container1" style="position: absolute; margin-left: 2%;">
	<div class="row justify content-center">

		<h1 class="top-title" style="padding-bottom: 65px;">Recent Properties</h1>
		<hr style="margin-left: 43%;">
		<hr class="hr2" style="margin-left: 45%;">


		<?php

		        $query = "SELECT * FROM tbl_property LIMIT 6";
		        $query_run = mysqli_query($connection, $query);
		        $check_data = mysqli_num_rows($query_run) > 0;

		        if($check_data)
		        {

		            while($row = mysqli_fetch_assoc($query_run))
		            {
        ?>

		<div class="col-lg-4 col-md-6">

			<button name="identifier" id="identifier" style="text-decoration: none; border: none; background-color: transparent;">


				<input type="hidden" name="ID" id="ID" value="<?php echo $row['Property_ID']; ?>">

				<div class="card" style="width: 23rem;">
				<div class="txt-img">
					<label><?php echo $row['Property_Type']; ?></label>
					<?php 
                        $value = $row['Price'];

                        // Format the integer value with commas
                        $formattedValue = number_format($value);

                        echo "<h5>$formattedValue</h5>";

                     ?>
					<p>Per Night</p>
				</div>
				<img src="property_img/<?php echo $row['Image']; ?>" width = 368 height = 235>

				<div class="card-body text-left">
					<h5 class="card-title"><?php echo $row['Title']; ?></h5>
						<i class="fa fa-map-marker" aria-hidden="true">
							<span class="card-text">&nbsp;<?php echo $row['Address']; ?></span>
						</i>
						
						<!-- <a href="#" class="btn btn-secondary"> Go Somewhere</a> -->
					
				</div>

				<div class="credits">
						<i class="fa fa-user" aria-hidden="true">
							<span class="card-text">&nbsp;<?php echo $row['Company_Name']; ?></span>
						</i>

						<i class="fa fa-calendar" aria-hidden="true" style="display: inline; float: right;">
							<span class="card-text">&nbsp;<?php echo $row['date']; ?></span>
						</i>

			
				</div>

			</div>


			</button>

		</div>



	 <?php
                }
            }
           
            ?>


	
	</div>
	
</div>
</center>

<!-- 
<div class="insights">

	<center>
		<div class="inner-insights">
			<div class="row justify content-center">

			<div class="col-lg-3">
				<i class="fa fa-home" aria-hidden="true"></i>
				<h1 style="color: #000; padding-bottom: 20px; font-weight: bold;">12</h1>
				<h4 style="color: #fff;  padding-bottom: 20px;">Property available</h4>
			</div>

			<div class="col-lg-3">
				<i class="fa fa-home" aria-hidden="true"></i>
				<h1 style="color: #000; padding-bottom: 20px; font-weight: bold;">12</h1>
				<h4 style="color: #fff;  padding-bottom: 20px;">Sale Property available</h4>
			</div>

			<div class="col-lg-3">
				<i class="fa fa-home" aria-hidden="true"></i>
				<h1 style="color: #000; padding-bottom: 20px; font-weight: bold;">12</h1>
				<h4 style="color: #fff;  padding-bottom: 20px;">rent Property available</h4>
			</div>

			<div class="col-lg-3">
				<i class="fa fa-users" aria-hidden="true"></i>
				<h1 style="color: #000; padding-bottom: 20px; font-weight: bold;">12</h1>
				<h4 style="color: #fff;">views</h4>
			</div>

		</div>

		</div>
	</div> -->

<!-- 	</center>

</div> -->

<div class="footer" style="height: 5%; width: 100%; position: absolute; margin-top: 140%;">

	<img src="img/footer.png" width="1533" height="150" style="filter: brightness(110%);">

	<?php

		        $query = "SELECT * FROM usertable WHERE email='$email'";
		        $query_run = mysqli_query($connection, $query);
		        $check_data = mysqli_num_rows($query_run) > 0;

		        if($check_data)
		        {

		            while($row = mysqli_fetch_assoc($query_run))
		            {
        ?>


				<input type="hidden" value="<?php echo $row['email']; ?>">


                  <?php
                }
            }
           
            ?>

</div>


<!-- JAVASCRIPT CODES -->

<!-- Login Modal (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('#loginbtn').on('click', function () {

                $('#appointmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });

        $(document).ready(function () {

            $('#loginbtn1').on('click', function () {

                $('#appointmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });

         $(document).ready(function () {

            $('#identifier').on('click', function () {

                $('#appointmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });

         $(document).ready(function () {

            $('#search-btn').on('click', function () {

                $('#appointmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });


         $(document).ready(function () {

            $('#sbtn').on('click', function () {

                $('#appointmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });

    </script>


<!-- CHATBOT JS CODES -->

<script>
        $(document).ready(function(){
            $("#send-btn").on("click", function(){
                $value = $("#data").val();
                $msg = '<div class="user-inbox inbox"><div class="msg-header"><p>'+ $value +'</p></div></div>';
                $(".form").append($msg);
                $("#data").val('');
                
                // start ajax code
                $.ajax({
                    url: 'message.php',
                    type: 'POST',
                    data: 'text='+$value,
                    success: function(result){
                        $replay = '<div class="bot-inbox inbox"><div class="icon"><i class="fas fa-user"></i></div><div class="msg-header"><p>'+ result +'</p></div></div>';
                        $(".form").append($replay);
                        // when chat goes down the scroll bar automatically comes to the bottom
                        $(".form").scrollTop($(".form")[0].scrollHeight);
                    }
                });
            });
        });
    </script>


    <script>
		        function FAQS() {
		            // Get the value of FAQS
		            var faq1 = document.getElementById("faq1").value;

		            // Update FAQS only if the checkbox is checked
		            if (document.getElementById("faq1").click) {
		                // Set the value of FAQS to FAQS
		                document.getElementById("data").value = faq1;
		            } else {
		                // Clear the value of FAQS when the checkbox is unchecked
		                document.getElementById("data").value = "";
		            }
		        }

		        function FAQS1() {
		            // Get the value of FAQS
		            var faq2 = document.getElementById("faq2").value;

		            // Update FAQS only if the checkbox is checked
		            if (document.getElementById("faq2").click) {
		                // Set the value of FAQS to FAQS
		                document.getElementById("data").value = faq2;
		            } else {
		                // Clear the value of FAQS when the checkbox is unchecked
		                document.getElementById("data").value = "";
		            }
		        }

		        function FAQS2() {
		            // Get the value of FAQS
		            var faq3 = document.getElementById("faq3").value;

		            // Update FAQS only if the checkbox is checked
		            if (document.getElementById("faq3").click) {
		                // Set the value of FAQS to FAQS
		                document.getElementById("data").value = faq3;
		            } else {
		                // Clear the value of FAQS when the checkbox is unchecked
		                document.getElementById("data").value = "";
		            }
		        }

		        function FAQS3() {
		            // Get the value of FAQS
		            var faq4 = document.getElementById("faq4").value;

		            // Update FAQS only if the checkbox is checked
		            if (document.getElementById("faq4").click) {
		                // Set the value of FAQS to FAQS
		                document.getElementById("data").value = faq4;
		            } else {
		                // Clear the value of FAQS when the checkbox is unchecked
		                document.getElementById("data").value = "";
		            }
		        }

		        function FAQS4() {
		            // Get the value of FAQS
		            var faq5 = document.getElementById("faq5").value;

		            // Update FAQS only if the checkbox is checked
		            if (document.getElementById("faq5").click) {
		                // Set the value of FAQS to FAQS
		                document.getElementById("data").value = faq5;
		            } else {
		                // Clear the value of FAQS when the checkbox is unchecked
		                document.getElementById("data").value = "";
		            }
		        }
		        
		    </script>


</body>
</html>