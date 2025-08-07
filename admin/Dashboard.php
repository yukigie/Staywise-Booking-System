<?php

require 'db_con.php';
require_once "controllerUserData.php";
?>
<?php 
$email = $_SESSION['email'];
$password = $_SESSION['password'];
if($email != false && $password != false){
    $sql = "SELECT * FROM usertable WHERE email = '$email'";
    $run_Sql = mysqli_query($con, $sql);
    if($run_Sql){
        $fetch_info = mysqli_fetch_assoc($run_Sql);
        $status = $fetch_info['status'];
        $code = $fetch_info['code'];
        if($status == "verified"){
            if($code != 0){
                header('Location: reset-code.php');
            }
        }else{
            header('Location: user-otp.php');
        }
    }
}else{
    header('Location: login-user.php');
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="img/logo.png">
    <link rel="stylesheet" type="text/css" href="admin_style3.css">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

	<link rel="shortcut icon" type="text/css" href="#">

	<title>Gracey Homes - Admin Page</title>

</head>
<body style="background: #FFFF;">

	<div class="header">

<!-- Logo -->
	<a href="#" class="logo-box">
		<i class='bx bxs-home' ></i>
		<div class="logo">StayWise Cavite</div>
	</a>

	<button type="button" class="btn" style="color: #fff; padding: 20px; padding-bottom: 35px;"><a href="logout-user.php" style="text-decoration: none; color: #fff; font-size: 25px;"><i class="fa fa-power-off" aria-hidden="true"></i></a></button>

	</div>

<!-- Sidebar -->
<div class="sidebar">

<!-- List Menu -->
	<ul class="sidebar-list">
<!-- Non Dropdown List Item -->
		<label>Main</label>
		<li>
			<div class="title">
				<a href="Dashboard.php" class="link">
					<i class='bx bxs-dashboard' ></i>
					<span class="name">Dashboard</span>
				</a>
				<!-- <i class='bx bxs-chevron-down' ></i> -->
			</div>

			<div class="submenu">
				<a href="Dashboard.php" class="link submenu-title">Dashboard</a>
				<!-- Submenu Links  -->
			</div>

		</li>

		<!-- Dropdown List Item -->
		<label>Accounts</label>
		<li class="dropdown">
			<div class="title">
				<a href="#" class="link">
					<i class='bx bxs-user' ></i>
					<span class="name">All Users</span>
				</a>
				<i class='bx bxs-chevron-down' ></i>
			</div>

			<div class="submenu">
				<a href="#" class="link submenu-title">All Users</a>
				<a href="admin.php" class="link">Users</a>

			</div>

		</li>

		<!-- Dropdown List Item -->
		<label>Location</label>
		<li class="dropdown">
			<div class="title">
				<a href="#" class="link">
					<i class='bx bxs-map' ></i>
					<span class="name">State & City</span>
				</a>
				<i class='bx bxs-chevron-down' ></i>
			</div>

			<div class="submenu">
				<a href="#" class="link submenu-title">State & City</a>
				<a href="State.php" class="link">State</a>
				<a href="City.php" class="link">City</a>

			</div>

		</li>

		<!-- Dropdown List Item -->
		<label>Property Management</label>
		<li class="dropdown">
			<div class="title">
				<a href="#" class="link">
					<i class='bx bxs-map-alt' ></i>
					<span class="name">Property</span>
				</a>
				<i class='bx bxs-chevron-down' ></i>
			</div>

			<div class="submenu">
				<a href="#" class="link submenu-title">Property</a>
				<a href="Company.php" class="link">Add Company</a>
				<a href="Property.php" class="link">Add Property</a>
				<a href="View_Property.php" class="link">View Property</a>

			</div>

		</li>

		<!-- Dropdown List Item -->
		<label>Query</label>
		<li class="dropdown">
			<div class="title">
				<a href="#" class="link">
					<i class='bx bxs-message-rounded' ></i>
					<span class="name">Inquiries</span>
				</a>
				<i class='bx bxs-chevron-down' ></i>
			</div>

			<div class="submenu">
				<a href="#" class="link submenu-title">Inquiries</a>
				<a href="Appointments.php" class="link">Appointments</a>
				<a href="Contact_List.php" class="link">Contact List</a>
				<a href="Feebacks.php" class="link">Feedback</a>

			</div>

		</li>

		<!-- Dropdown List Item -->
		<label>About</label>
		<li class="dropdown">
			<div class="title">
				<a href="#" class="link">
					<i class='bx bxs-info-circle' ></i>
					<span class="name">About Page</span>
				</a>
				<i class='bx bxs-chevron-down' ></i>
			</div>

			<div class="submenu">
				<a href="#" class="link submenu-title">About Page</a>
				<a href="Add_about.php" class="link">Add About Content</a>
				<a href="Socials.php" class="link">Add Contact Info.</a>
				<a href="Chatbot.php" class="link">Update Chatbot</a>

			</div>

		</li>
	</ul>

</div>


<!-- Home Section -->

	<section class="home">
		<div class="toggle-sidebar">
			<i class='bx bx-menu-alt-left' ></i>
		</div>

		<div class="head-title">
			<h2>Dashboard</h2>
			<h6>Dashboard / State & City / State</h6>
		</div>

		<div class="container_my-5">

		   <div class="row" style="padding: 20px; padding-top: 10px;">

		   	<i class="fa fa-home" aria-hidden="true" style="position: absolute; margin-left: -25px; font-size: 28px; margin-top: -3px; opacity: .7;"></i>
		   	<h5 style="padding-bottom: 15px; opacity: .7; margin-bottom: 15px; font-size: 18px; margin-top: 4px;">&nbsp;Property Availability</h5>

		      <div class="col-lg-4 col-sm-12">
		        <div class="card  mb-4">
		  <div class="card-header p-3 pt-2">
		    <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: #A37739; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-home" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">All Properties</p>

		      <?php

	
								$dash_category_query = "SELECT * FROM tbl_property";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($category_total = mysqli_num_rows($dash_category_query_run))
								{
									echo '<h4 class="mb-0"> '.$category_total.' </h4>';
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		    <a href="View_Property.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		<i class="fa fa-mouse-pointer" aria-hidden="true" style="position: absolute; margin-left: -17px; font-size: 22px; margin-top: -3px; opacity: .7;"></i>
		
		<h5 style="padding-bottom: 15px; opacity: .7; margin-bottom: 15px; font-size: 18px; margin-top: 4px;">&nbsp;Views & Inquiries</h5>


		        <div class="card  mb-4">
		  <div class="card-header p-3 pt-2">
		      <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: #A37739; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-eye" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">Website Views</p>
		      

		      <?php

	
								$dash_category_query = "SELECT SUM(Web_Views) AS value_sum FROM dashboard_items";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($dash_category_query_run->num_rows > 0)
								{
									
									while($row = $dash_category_query_run->fetch_assoc()) {
								        echo "<h4 class='mb-0'>" .$row["value_sum"]. "</h4>";
								    }
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		     <a href="Front_Web/Homepage.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		      </div>

		  <div class="col-lg-4 col-sm-12" >
		        <div class="card" style="margin-bottom: 75px;">
		  <div class="card-header p-3 pt-2">
		      <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: #444; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-home" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">Property For Rent</p>
		      

		       <?php

	
								$dash_category_query = "SELECT * FROM tbl_property WHERE Status='For Rent'";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($category_total = mysqli_num_rows($dash_category_query_run))
								{
									echo '<h4 class="mb-0"> '.$category_total.' </h4>';
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		     <a href="View_Property.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		        <div class="card  mb-2">
		  <div class="card-header p-3 pt-2">
		     <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: #444; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-eye" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">Property Views</p>
		      

		      <?php

	
								$dash_category_query = "SELECT SUM(Prop_Views) AS value_sum FROM dashboard_items";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($dash_category_query_run->num_rows > 0)
								{
									
									while($row = $dash_category_query_run->fetch_assoc()) {
								        echo "<h4 class='mb-0'>" .$row["value_sum"]. "</h4>";
								    }
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		     <a href="View_Property.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		      </div>


		       <div class="col-lg-4 col-sm-12">
		        <div class="card" style="margin-bottom: 75px;">
		  <div class="card-header p-3 pt-2">
		     <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: #BB9155; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-home" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">Property For Sale</p>
		      

		      <?php

	
								$dash_category_query = "SELECT * FROM tbl_property WHERE Status='For Sale'";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($category_total = mysqli_num_rows($dash_category_query_run))
								{
									echo '<h4 class="mb-0"> '.$category_total.' </h4>';
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		     <a href="View_Property.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		        <div class="card  mb-2">
		  <div class="card-header p-3 pt-2">
		    <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: #BB9155; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-calendar" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">Appointments</p>
		      

		      <?php

	
								$dash_category_query = "SELECT * FROM schedule_list";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($category_total = mysqli_num_rows($dash_category_query_run))
								{
									echo '<h4 class="mb-0"> '.$category_total.' </h4>';
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>


		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		     <a href="Appointments.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		      </div>


	<!-- Property Types DASHBOARD CARDS -->


	 	<i class="fa fa-search" aria-hidden="true" style="position: relative; margin-left: -25px; font-size: 23px; margin-top: -3px; opacity: .7;"></i>
		   	<h5 style="padding-bottom: 15px; opacity: .7; margin-bottom: 15px; font-size: 18px; margin-top: 4px;">&nbsp;Searched Properties (Type)</h5>

		      <div class="col-lg-4 col-sm-12">
		        <div class="card  mb-4">
		  <div class="card-header p-3 pt-2">
		     <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: gray; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-home" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">House Type</p>
		      

		      <?php

	
								$dash_category_query = "SELECT SUM(House_Type) AS value_sum FROM dashboard_items";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($dash_category_query_run->num_rows > 0)
								{
									
									while($row = $dash_category_query_run->fetch_assoc()) {
								        echo "<h4 class='mb-0'>" .$row["value_sum"]. "</h4>";
								    }
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		    <a href="View_Property.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		<h5 style="padding-bottom: 15px; opacity: .7; margin-bottom: 15px; font-size: 18px; margin-top: 4px;">&nbsp;For Accommodations Properties</h5>


		        <div class="card  mb-4">
		  <div class="card-header p-3 pt-2">
		      <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: gray; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-building" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">Building Type</p>
		      

		      <?php

	
								$dash_category_query = "SELECT SUM(Building_Type) AS value_sum FROM dashboard_items";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($dash_category_query_run->num_rows > 0)
								{
									
									while($row = $dash_category_query_run->fetch_assoc()) {
								        echo "<h4 class='mb-0'>" .$row["value_sum"]. "</h4>";
								    }
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		     <a href="View_Property.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		      </div>


		         <div class="col-lg-4 col-sm-12">
		        <div class="card" style="margin-bottom: 75px;">
		  <div class="card-header p-3 pt-2">
		     <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: gray; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-home" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">Apartment Type</p>
		     

		     <?php

	
								$dash_category_query = "SELECT SUM(Apartment_Type) AS value_sum FROM dashboard_items";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($dash_category_query_run->num_rows > 0)
								{
									
									while($row = $dash_category_query_run->fetch_assoc()) {
								        echo "<h4 class='mb-0'>" .$row["value_sum"]. "</h4>";
								    }
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		     <a href="View_Property.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		        <div class="card  mb-2">
		  <div class="card-header p-3 pt-2">
		    <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: gray; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-building" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">Office Type</p>
		      

		      <?php

	
								$dash_category_query = "SELECT SUM(Office_Type) AS value_sum FROM dashboard_items";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($dash_category_query_run->num_rows > 0)
								{
									
									while($row = $dash_category_query_run->fetch_assoc()) {
								        echo "<h4 class='mb-0'>" .$row["value_sum"]. "</h4>";
								    }
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		     <a href="View_Property.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		      </div>


		      <div class="col-lg-4 col-sm-12">
		        <div class="card" style="margin-bottom: 75px;">
		  <div class="card-header p-3 pt-2">
		     <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: gray; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-home" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">Flat Type</p>
		      

		      <?php

	
								$dash_category_query = "SELECT SUM(Flat_Type) AS value_sum FROM dashboard_items";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($dash_category_query_run->num_rows > 0)
								{
									
									while($row = $dash_category_query_run->fetch_assoc()) {
								        echo "<h4 class='mb-0'>" .$row["value_sum"]. "</h4>";
								    }
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		     <a href="View_Property.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		        <div class="card  mb-2">
		  <div class="card-header p-3 pt-2">
		    <div class="icon icon-lg icon-shape text-center border-radius-xxl mt-n4 position-absolute" style="border-radius: 8px; margin-top: -25px; background-color: gray; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.10) 0px 15px 12px;">
		      <i class="fa fa-building" aria-hidden="true" style="padding: 17px 23px 17px 23px; font-size: 20px; color: white;"></i>
		    </div>
		    <div class="text-end pt-1">
		      <p class="text-sm mb-0 text-capitalize">Villa Type</p>
		      

		      <?php

	
								$dash_category_query = "SELECT SUM(Villa_Type) AS value_sum FROM dashboard_items";
								$dash_category_query_run = mysqli_query($connection, $dash_category_query);

								if($dash_category_query_run->num_rows > 0)
								{
									
									while($row = $dash_category_query_run->fetch_assoc()) {
								        echo "<h4 class='mb-0'>" .$row["value_sum"]. "</h4>";
								    }
								}
								else
								{
									echo '<h4 class="mb-0"> No Data </h4>';
								}

								$connection->close();

							?>

		    </div>
		  </div>

		  <hr class="dark horizontal my-0">
		  <div class="card-footer p-3">
		     <a href="View_Property.php" style="text-decoration: underline 1.1px; color: #333;"><p class="mb-0"><span class="text-sm font-weight-bolder" style="margin-right: 5px; color: #37A2DC;"><i class="fa fa-external-link" aria-hidden="true"></i></span>View Here</p></a>
		  </div>
		</div>

		      </div>




		    </div>

		</div>

	</section>





<!-- JS LINKS -->
<script src="js/main.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>



<script>

	// DROPDOWN FOR SUBMENU
	const listItems = document.querySelectorAll(".sidebar-list li");

	listItems.forEach(item => {
		item.addEventListener("click", () => {
			let isActive = item.classList.contains("active");

			listItems.forEach((el) => {
				el.classList.remove("active")
			});

			if (isActive) item.classList.remove("active");
			else item.classList.add("active");
		});
	});
	
	// TOGGLE SIDEBAR
	const toggleSidebar = document.querySelector(".toggle-sidebar");
	const logo = document.querySelector(".logo-box");
	const sidebar = document.querySelector(".sidebar");

	toggleSidebar.addEventListener("click", () => {
		sidebar.classList.toggle("close");
	});

	logo.addEventListener("click", () => {
		sidebar.classList.toggle("close");
	});
</script>


</body>
</html>