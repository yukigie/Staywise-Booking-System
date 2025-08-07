<?php

require 'db_con.php';

session_start();

   $ID = $_SESSION['ID'];
   $_SESSION['ID'] = $ID;

   $email = $_SESSION['email'];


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

    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

	<title>Stay Wise</title>

	<style type="text/css">
		* {
			font-family: Arial, Helvetica, sans-family;"
		}
	</style>

</head>
<body>

	<?php

			if($_SERVER['REQUEST_METHOD']=='POST'){
		if (isset($_POST['identifier'])) {

		    $ID=$_POST['ID'];

		    $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE Property_ID='$ID'");

		  while($row=mysqli_fetch_assoc($res)){

		    $_SESSION['ID'] = $ID;
		    header('location:Property_Details.php');

		    }

		  }
		}


	// if(isset($_POST['send-btn']))
 //    {   
 //        $inquire = $_POST['inquire'];


 //   	// inserting a data that doesn't exist in the table
		
	// do {

 //        $query = "INSERT INTO chatbot_entry (`queries`,`replies`) VALUES ('$inquire','Type Your Reply Here')";

 //         $query_run = mysqli_query($connection, $query);

        
 //    } while (false);
 //  }



			if($_SERVER['REQUEST_METHOD']=='POST'){
		if (isset($_POST['search-btn'])) {

		    $House_Type=$_POST['House_Type'];
		    $guests=$_POST['guests'];
		    $search=$_POST['search'];

		  if ($House_Type == "" && $guests == "" && $search == "") {

			   	echo "<script> alert('Please Select a Type, Number of Guest or City within the Search Box.'); 
			   	location.replace('Homepage.php') </script>";

		  	} else {


		  if ($House_Type == "") {

		    $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE BHK='$guests' || City='$search'");

		     $res1 = mysqli_query($connection, "INSERT INTO `dashboard_items` (`Web_Views`,`Prop_Views`,`House_Type`,`Apartment_Type`,`Flat_Type`,`Building_Type`,`Office_Type`,`Villa_Type`) VALUES (0,1,0,0,0,0,0,0)");

			    if ($guests == "") {

			    $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE Property_Type='$House_Type' || City='$search'");

			   }

			   else if ($search == "") {

			    $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE Property_Type='$House_Type' || BHK='$guests'");

			   }


		   } else {

		   	 $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE Property_Type='$House_Type' || BHK='$guests' || City='$search'");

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
		    $_SESSION['guests'] = $guests;
		    $_SESSION['search'] = $search;
		    header('location:Filtered_Properties.php');

		    }

		  }
		}
	}

?>

<!-- First/Top Navigation bar -->

<header style="height: 65px; padding-top: 20px; position: fixed;">

	<a href="Homepage.php"><img src="img/logo1.png" width="160" height="160" style="margin-top: -20px; margin-left: -20px;"></a>

		<input type="checkbox" id="menu-bar">
		<label for="menu-bar">menu</label>

	<nav class="navbar">

		<a href="Owner_Appointments.php"><button style="margin-right: 20px; margin-bottom: 20px; background-color: transparent; border: none;">Switch To Hosting </button></a>

		<div class="dropdown" id="dropdownicon">
			  <button class="btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
			    <span class="ph--user-fill"></span>
			  </button>
			  <ul class="dropdown-menu dropdown-menu">
			    <li><a class="dropdown-item" href="Profile.php">Profile</a></li>
			    <li><a class="dropdown-item" href="Chat_message.php">Messages</a></li>
			    <li><a class="dropdown-item" href="Notifications.php" onclick="removeRedDot()">Notifications</a></li>
			    <li><a class="dropdown-item" href="Upcoming.php">Appointment</a></li>
			    <li><a class="dropdown-item" href="Favorite.php">Favorites</a></li>
			    <li><hr class="dropdown-divider"></li>
			    <li><a class="dropdown-item" href="Owner_Appointments.php">Switch To Hosting</a></li>
			    <li><a class="dropdown-item" href="About.php">About</a></li>
			    <li><a class="dropdown-item" href="Login-home.php">Sign Out</a></li>
			  </ul>
			</div>

	</nav>
</header>


<!-- Second/Bottom Navigation bar -->

<div class="Bottom-Nav" style="top: 64px;">
	
	
	<input type="checkbox" id="menu-bar1">
	<label for="menu-bar1">menu</label>

	<nav class="navbar1">
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Tiny Homes">
        <button type="submit"><span class="mingcute--house-fill"></span>Tiny Homes</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Rooms">
        <button type="submit"><span class="material-symbols--meeting-room"></span>Rooms</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Apartment Type">
        <button type="submit"><span class="mdi--house-city"></span>Apartment Type</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Cabin">
        <button type="submit"><span class="material-symbols--cabin"></span>Cabin</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Villa">
        <button type="submit"><span class="material-symbols-light--villa"></span>Villa</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Condo">
        <button type="submit"><span class="ri--building-4-fill"></span>Condo</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Beach Front">
        <button type="submit"><span class="majesticons--beach"></span>Beach Front</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Home">
        <button type="submit"><span class="solar--home-bold"></span>Home</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Luxe">
        <button type="submit"><span class="mingcute--house-2-line"></span>Luxe</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Campers">
        <button type="submit"><span class="material-symbols--camping"></span>Campers</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Amazing Pools">
        <button type="submit"><span class="cbi--roomspool"></span>Amazing Pools</button>
    </form>
    <form method="POST" action="Properties.php" style="display: inline;">
        <input type="hidden" name="property_type" value="Nature">
        <button type="submit"><span class="material-symbols--nature-people"></span>Nature</button>
    </form>
</nav>


</div>


<!-- Searching Bars -->

<div class="search-bars">
	<center>

	<form action="Homepage.php" method="post" id="search-form" autocomplete="off">

	<span>
		<select class="card-slide" id="House_Type" name="House_Type" style="margin-right: 10px;">
			<option selected disabled value="Select Type"></option>
			<option value="Tiny Homes">Tiny Homes</option>
			<option value="Rooms">Rooms</option>
			<option value="Apartment Type">Apartment Type</option>
			<option value="Cabin">Cabin</option>
			<option value="Villa">Villa</option>
			<option value="Condo">Condo</option>

			<option value="Beach Front">Beach Front</option>
			<option value="Home">Home</option>
			<option value="Luxe">Luxe</option>
			<option value="Amazing Pools">Amazing Pools</option>
			<option value="Nature">Nature</option>
		</select>
		<label for="knock" id="lbltype"><span style="margin-right: 5px;"><i class="fa fa-home" aria-hidden="true"></i></span>Type</label>
	</span>

		<!--  <input type="number" id="guests" name="guests" placeholder="Guests" min="1" style="width: 20%;"> -->

		 <span>
		    <input class="card-slide" type="number" id="guests" name="guests" placeholder="How many are you?" autocomplete="off" /><label for="knock" id="lblguest"><span style="margin-right: 5px;"><i class="fa fa-users" aria-hidden="true"></i></span>Guest</label>
		 </span>


		<span>
		    <input class="card-slide" id="search" name="search" type="text" placeholder="Enter City Around Cavite" autocomplete="off" /><label for="knock" id="lblsearch"><span style="margin-right: 5px;"><i class="fa fa-map-marker" aria-hidden="true"></i></i></span>City</label>
		 </span>

		<button class="search-btn" id="search-btn" name="search-btn" role="button"><span class="text">Search Property</span></button>

	</form>

	</center>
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

		<form action="Homepage.php" method="post" id="schedule-form" autocomplete="off">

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
							<span class="card-text">&nbsp;<?php echo $row['City']; ?>, <?php echo $row['Address']; ?></span>
						</i>

						<a href="" id="star-icon"><i class="fa fa-star" aria-hidden="true" style="float: right; margin-top: -30px; font-size: 25px; color: #9D9D9D;"></i></a>


						<!-- JS Code for changing the star color and submit a form -->

						<script>
							document.addEventListener("DOMContentLoaded", function() {
							  var icon = document.querySelector("#star-icon i");
							  var clicked = localStorage.getItem("iconClicked"); // Check if icon has been clicked before

							  if (clicked === "true") {
							    icon.style.color = "#A8742A"; // Set icon color to #A8742A if it was clicked before
							  }

							  document.getElementById("star-icon").addEventListener("click", function(event) {
							    event.preventDefault(); // Prevent default link behavior
							    
							    if (!clicked || clicked === "false") {
							      icon.style.color = "#A8742A"; // Change icon color to #A8742A
							      localStorage.setItem("iconClicked", "true"); // Set clicked state in local storage


							      // Submit form
							    var form = document.createElement("form");
							    form.method = "POST";
							    form.action = "Add_favorite.php"; // Replace with your form action URL
							    document.body.appendChild(form);
							    form.submit();


							    } else {
							      icon.style.color = "#9D9D9D"; // Change icon color back to gray
							      localStorage.setItem("iconClicked", "false"); // Set clicked state to false


							      // Submit form
							    var form = document.createElement("form");
							    form.method = "POST";
							    form.action = "Delete_Favorite.php"; // Replace with your form action URL
							    document.body.appendChild(form);
							    form.submit();
							    
							    }

							  });
							});
						</script>

					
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
		</form>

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
		<script>
			// Function to remove red dot indicator
				function removeRedDot() {
				    // Remove red dot element
				    var redDot = document.querySelector(".red-dot");
				    if (redDot) {
				        redDot.remove();
				    }

				    // Remove flag indicating active notification from browser storage
				    localStorage.removeItem("notificationActive");
				}

				// Event listener for form submission
				document.addEventListener("DOMContentLoaded", function() {
				    // Check if notification was previously active
				    if (localStorage.getItem("notificationActive")) {
				        addRedDot(); // Add red dot indicator if notification was active
				    }

				    var form = document.getElementById("your-form-id"); // Replace "your-form-id" with the ID of your form
				    form.addEventListener("submit", function(event) {
				        event.preventDefault(); // Prevent default form submission behavior
				        addRedDot(); // Call function to add red dot indicator
				    });

				    // Event listener for notification dropdown option
				    var notificationOption = document.querySelector("#dropdownicon .dropdown-menu a[href='Notifications.php']");
				    if (notificationOption) {
				        notificationOption.addEventListener("click", function() {
				            removeRedDot(); // Call function to remove red dot indicator
				        });
				    }
				});
		    </script>



</body>
</html>