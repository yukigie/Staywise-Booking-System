<?php

require 'db_con.php';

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

	<link rel="shortcut icon" type="text/css" href="#">

	<title>Gracey Homes - Admin Page</title>

</head>
<body style="background: #FFFF; overflow-x: hidden;">


	<!-- PHP INSERT DELETE AND UPDATE -->

<?php

	if(isset($_POST['insertdata']))
    {   
        $Title = $_POST['Title'];
        $Content = $_POST['textarea'];
        $Property_Type = $_POST['Property_Type'];
        $BHK = $_POST['BHK'];
        $Selling_Type = $_POST['Selling_Type'];
        $Bedroom = $_POST['Bedroom'];
        $Bathroom = $_POST['Bathroom'];
        $Balcony = $_POST['Balcony'];
        $Kitchen = $_POST['Kitchen'];
        $Hall = $_POST['Hall'];
        $Floor = $_POST['Floor'];
        $Total_Floor = $_POST['Total_Floor'];
        $Price = $_POST['Price'];
        $Features = $_POST['textarea1'];
        $Area_Size = $_POST['Area_Size'];
        $Country = $_POST['Country'];
        $State = $_POST['State'];
        $City = $_POST['City'];
        $Address = $_POST['Address'];
        $Company_Name = $_POST['Company_Name'];
        $Status = $_POST['Status'];
        $Featured = $_POST['Featured'];


        // To check any duplication within the data
        $check=mysqli_query($connection,"SELECT * FROM tbl_property WHERE Title='$Title'");
    	$checkrows=mysqli_num_rows($check);

    if($checkrows>0) {
       echo '<script>swal({
								  title: "Already Exist!",
								  text: "The Property You Entered Is Already On The List!",
								  icon: "warning",
								  button: "Done",
								});</script>';
   } else {  

   	// inserting a data that doesn't exist in the table

   	 //inserting image to database
  if ($_FILES["Image"]["error"] === 4){
    echo 
    "<script> alert('Image Does Not Exist'); </script>";
  }
  else{
    $fileName = $_FILES["Image"]["name"];
    $fileSize = $_FILES["Image"]["size"];
    $tmpName = $_FILES["Image"]["tmp_name"];

    $fileName1 = $_FILES["Image_1"]["name"];
    $fileSize1 = $_FILES["Image_1"]["size"];
    $tmpName1 = $_FILES["Image_1"]["tmp_name"];

    $fileName2 = $_FILES["Image_2"]["name"];
    $fileSize2 = $_FILES["Image_2"]["size"];
    $tmpName2 = $_FILES["Image_2"]["tmp_name"];

    $fileName3 = $_FILES["Image_3"]["name"];
    $fileSize3 = $_FILES["Image_3"]["size"];
    $tmpName3 = $_FILES["Image_3"]["tmp_name"];

    $fileName4 = $_FILES["Image_4"]["name"];
    $fileSize4 = $_FILES["Image_4"]["size"];
    $tmpName4 = $_FILES["Image_4"]["tmp_name"];

    $fileName5 = $_FILES["Floor_Plan"]["name"];
    $fileSize5 = $_FILES["Floor_Plan"]["size"];
    $tmpName5 = $_FILES["Floor_Plan"]["tmp_name"];

    $fileName6 = $_FILES["Basement_Floor"]["name"];
    $fileSize6 = $_FILES["Basement_Floor"]["size"];
    $tmpName6 = $_FILES["Basement_Floor"]["tmp_name"];

    $fileName7 = $_FILES["Ground_Floor"]["name"];
    $fileSize7 = $_FILES["Ground_Floor"]["size"];
    $tmpName7 = $_FILES["Ground_Floor"]["tmp_name"];


    $validImageExtension = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
    $imageExtension = explode('.', $fileName);
    $imageExtension = strtolower(end($imageExtension));

    $validImageExtension1 = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
    $imageExtension1 = explode('.', $fileName1);
    $imageExtension1 = strtolower(end($imageExtension1));

    $validImageExtension2 = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
    $imageExtension2 = explode('.', $fileName2);
    $imageExtension2 = strtolower(end($imageExtension2));

    $validImageExtension3 = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
    $imageExtension3 = explode('.', $fileName3);
    $imageExtension3 = strtolower(end($imageExtension3));

    $validImageExtension4 = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
    $imageExtension4 = explode('.', $fileName4);
    $imageExtension4 = strtolower(end($imageExtension4));

    $validImageExtension5 = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
    $imageExtension5 = explode('.', $fileName5);
    $imageExtension5 = strtolower(end($imageExtension5));

    $validImageExtension6 = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
    $imageExtension6 = explode('.', $fileName6);
    $imageExtension6 = strtolower(end($imageExtension6));

    $validImageExtension7 = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
    $imageExtension7 = explode('.', $fileName7);
    $imageExtension7 = strtolower(end($imageExtension7));

    if (!in_array($imageExtension, $validImageExtension) || !in_array($imageExtension1, $validImageExtension1) || !in_array($imageExtension2, $validImageExtension2) || !in_array($imageExtension3, $validImageExtension3) || !in_array($imageExtension4, $validImageExtension4) || !in_array($imageExtension5, $validImageExtension5) || !in_array($imageExtension6, $validImageExtension6) || !in_array($imageExtension7, $validImageExtension7)){

      echo 
      "<script> alert('Invalid Image Extension'); </script>";
    }
    else if ($fileSize > 10000000 || $fileSize1 > 10000000 || $fileSize2 > 10000000 || $fileSize3 > 10000000 || $fileSize4 > 10000000){
      echo 
      "<script> alert('Image Size is Too Large'); </script>";
    }
    else{
      $newImageName = uniqid();
      $newImageName .= '.' . $imageExtension; 

      $newImageName1 = uniqid();
      $newImageName1 .= '.' . $imageExtension1; 

      $newImageName2 = uniqid();
      $newImageName2 .= '.' . $imageExtension2; 

      $newImageName3 = uniqid();
      $newImageName3 .= '.' . $imageExtension3; 

      $newImageName4 = uniqid();
      $newImageName4 .= '.' . $imageExtension4; 

      $newImageName5 = uniqid();
      $newImageName5 .= '.' . $imageExtension5; 

      $newImageName6 = uniqid();
      $newImageName6 .= '.' . $imageExtension6; 

      $newImageName7 = uniqid();
      $newImageName7 .= '.' . $imageExtension7; 

      move_uploaded_file($tmpName, 'Front_Web/property_img/' . $newImageName); 
      move_uploaded_file($tmpName1, 'Front_Web/property_img/' . $newImageName1); 
      move_uploaded_file($tmpName2, 'Front_Web/property_img/' . $newImageName2); 
      move_uploaded_file($tmpName3, 'Front_Web/property_img/' . $newImageName3); 
      move_uploaded_file($tmpName4, 'Front_Web/property_img/' . $newImageName4); 
      move_uploaded_file($tmpName5, 'Front_Web/property_img/' . $newImageName5); 
      move_uploaded_file($tmpName6, 'Front_Web/property_img/' . $newImageName6); 
      move_uploaded_file($tmpName7, 'Front_Web/property_img/' . $newImageName7); 
		
	do {

        $query = "INSERT INTO tbl_property (`Title`,`Content`,`Property_Type`,`BHK`,`Selling_Type`,`Bedroom`,`Bathroom`,`Balcony`,`Kitchen`,`Hall`,`Floor`,`Total_Floor`,`Price`,`Area_Size`,`Country`,`State`,`City`,`Address`,`Features`,`Image`,`Image_1`,`Image_2`,`Image_3`,`Image_4`,`Company_Name`,`Status`,`Floor_Plan`,`Basement_Floor`,`Ground_Floor`,`Featured`,`date`) VALUES ('$Title','$Content','$Property_Type','$BHK','$Selling_Type','$Bedroom','$Bathroom','$Balcony','$Kitchen','$Hall','$Floor','$Total_Floor','$Price','$Area_Size','$Country','$State','$City','$Address','$Features','$newImageName','$newImageName1','$newImageName2','$newImageName3','$newImageName4','$Company_Name','$Status','$newImageName5','$newImageName6','$newImageName7','$Featured',NOW())";

         $query_run = mysqli_query($connection, $query);

        if($query_run)
        {
        	mysqli_close($connection);
            echo '<script>swal({
								  title: "Succesfully Added!",
								  text: "A New Property Has Been Succesfully Added!",
								  icon: "success",
								  button: "Done",
								});</script>';
           
        }
        else
        {
            echo '<script> alert("Data Not Saved"); </script>';
        }
        
    } while (false);
  }
}
	}
}

?>


<!-- Header -->
	<div class="header">

<!-- Logo -->
	<a href="#" class="logo-box">
		<i class='bx bxs-home' ></i>
		<div class="logo">StayWise Cavite</div>
	</a>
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
        <a href="admin.php" class="link">Admin</a>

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
			<h2>Add Property</h2>
			<h6>Dashboard / Property / Add Property</h6>
		</div>

		<div class="container_my-5" style="box-shadow: none;">

			<!-- Accordion for Property Details -->

		<form action="Property.php" method="POST" class="form_body" autocomplete="off" enctype="multipart/form-data">

			<div class="accordion" id="accordionPanelsStayOpenExample" style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">
			  <div class="accordion-item">
			    <h2 class="accordion-header" id="panelsStayOpen-headingOne">
			      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
			        Property Detail
			      </button>
			    </h2>

			    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
			      <div class="accordion-body">

			     <div class="row justify content-center">

			     <div class="col-lg-12" style="padding-bottom: 20px;">
			       <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Title : </label>
                            <input type="text" name="Title" id="Title" class="form-control"
                                placeholder="Enter Title" required>
                        </div>
                  </div>


                  <div class="col-lg-12" style="padding-bottom: 20px;">
                     <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Content : </label>
                            <textarea name="textarea" id="default" class="form-control Content"></textarea>
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
			       <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Property Type : </label>
                            <select type="text" name="Property_Type" id="Property_Type" class="form-control" required>
                            	<option selected hidden value="Select">Select Type</option>
                            	<option value="Apartment">Apartment</option>
								<option value="Flat">Flat</option>
								<option value="Building">Building</option>
								<option value="House">House</option>
								<option value="Villa">Villa</option>
								<option value="Office">Office</option>
                            </select>
                        </div>
                  </div>


                  <div class="col-lg-6" style="padding-bottom: 20px;">
			       <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;">BHK : </label>
                            <select type="text" name="BHK" id="BHK" class="form-control" required>
                            	<option selected hidden value="Select" >Select BHK</option>
                            	<option>1</option>
                            	<option>2</option>
                            	<option>3</option>
                            	<option>4</option>
                            	<option>5</option>
                            	<option>6+</option>
                            </select>
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
			       <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;">Selling Type : </label>
                            <select type="text" name="Selling_Type" id="Selling_Type" class="form-control" required>
                            	<option selected hidden value="Select" >Select Status</option>
                            	<option>Short Sale</option>
                            	<option>Foreclosure</option>
                            	<option>Conventional</option>
                            </select>
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Bedroom : </label>
                            <input type="number" name="Bedroom" id="Bedroom" class="form-control"
                                placeholder="Enter Bedroom (only no. 0 to 10)" max="10" min="0" required>
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Bathroom : </label>
                            <input type="number" name="Bathroom" id="Bathroom" class="form-control"
                                placeholder="Enter Bathroom (only no. 0 to 10)" max="10" min="0" required>
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Balcony : </label>
                            <input type="number" name="Balcony" id="Balcony" class="form-control"
                                placeholder="Enter Balcony (only no. 0 to 10)" max="10" min="0" required>
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Kitchen : </label>
                            <input type="number" name="Kitchen" id="Kitchen" class="form-control"
                                placeholder="Enter Kitchen (only no. 0 to 10)" max="10" min="0" required>
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Hall : </label>
                            <input type="number" name="Hall" id="Hall" class="form-control"
                                placeholder="Enter Hall (only no. 0 to 10)" max="10" min="0" required>
                        </div>
                  </div>

                </div>

			      </div>
			    </div>
			  </div>
			  <div class="accordion-item">
			    <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
			      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
			        Price & Location
			      </button>
			    </h2>
			    <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingTwo">
			      <div class="accordion-body">

			      <div class="row justify content-center">

			      <div class="col-lg-6" style="padding-bottom: 20px;">
			       <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Floor : </label>
                            <input type="number" name="Floor" id="Floor" class="form-control"
                                placeholder="Enter Floor (only no. 1 and up)" min="1" required>
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
			      <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Total Floor : </label>
                            <input type="number" name="Total_Floor" id="Total_Floor" class="form-control"
                                placeholder="Enter Floor (only no. 1 and up)" min="1" required>
                        </div>
                  </div>


                   <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Price : </label>
                            <input type="text" name="Price" id="Price" class="form-control"
                                placeholder="Enter Price" required>
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Area Size : </label>
                            <input type="text" name="Area_Size" id="Area_Size" class="form-control"
                                placeholder="Enter Area Size (Ex. 10sqrt)" required>
                        </div>
                  </div>

                   <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;">Country : </label>
                            <select type="text" name="Country" id="Country" class="form-control country" onchange="loadStates()">
                            	<option selected hidden value="Select" >Select Country</option>
                            </select>
                        </div>
                  </div>


                  <div class="col-lg-6" style="padding-bottom: 20px;">
                  <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;">State : </label>
                            <select type="text" name="State" id="State" class="form-control state" onchange="loadCities()" required>
                            	<option selected hidden value="Select" >Select State</option>
                            </select>
                        </div>
                  </div>

                   <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;">City : </label>
                            <select type="text" name="City" id="City" class="form-control city" required>
                            	<option selected hidden value="Select" >Select City</option>
                            </select>
                        </div>
                  </div>


                  <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Address : </label>
                            <input type="text" name="Address" id="Address" class="form-control"
                                placeholder="Enter Address" required>
                        </div>
                  </div>

                   <div class="col-lg-12" style="padding-bottom: 20px; padding-top: 20px;">
                   	<div class="alert alert-danger">
					  * <strong>Important</strong> Please Do Not Remove Below Content Only Change<strong> Yes </strong> Or<strong> No </strong> or Details and Do Not Add More Details
					</div>

                     <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Features : </label>
                            <textarea name="textarea1" id="default" class="form-control Features">
                        
                            	<ul style="list-style-type:none; display: inline-grid;">
								  <li style="margin-bottom: 10px; color: #333333;">Property Age: <span style="color: #A8742A; font-weight: 600;">10 Years</span></li>
								  <li style="margin-bottom: 10px; color: #333333;">Swimming Pool: <span style="color: #A8742A; font-weight: 600;">No</span></li>
								  <li style="margin-bottom: 10px; color: #333333;">Parking: <span style="color: #A8742A; font-weight: 600;">Yes</span></li>
								  <li style="margin-bottom: 15px; color: #333333;">Gym: <span style="color: #A8742A; font-weight: 600;">No</span></li>

								  <li style="margin-bottom: 10px; color: #333333;">3rd Party: <span style="color: #A8742A; font-weight: 600;">No</span></li>
								  <li style="margin-bottom: 10px; color: #333333;">Elevator: <span style="color: #A8742A; font-weight: 600;">No</span></li>
								  <li style="margin-bottom: 10px; color: #333333;">CCTV: <span style="color: #A8742A; font-weight: 600;">Yes</span></li>
								  <li style="margin-bottom: 10px; color: #333333;">Water Supply: <span style="color: #A8742A; font-weight: 600;">Ground Water/Tank</span></li>
								</ul>

								<ul style="list-style-type:none; display: inline-grid;">
								  <li style="margin-bottom: 10px; color: #333333;">Type: <span style="color: #A8742A; font-weight: 600;">Apartment</span></li>
								  <li style="margin-bottom: 10px; color: #333333;">Security: <span style="color: #A8742A; font-weight: 600;">No</span></li>
								  <li style="margin-bottom: 10px; color: #333333;">Dining Capacity: <span style="color: #A8742A; font-weight: 600;">10 People</span></li>
								  <li style="margin-bottom: 10px; color: #333333;">Church/Temple: <span style="color: #A8742A; font-weight: 600;">Yes</span></li>
								</ul>

                            </textarea>
                        </div>
                  </div>


			         </div>

			      </div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h2 class="accordion-header" id="panelsStayOpen-headingThree">
			      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
			        Image & Status
			      </button>
			    </h2>
			    <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingThree">
			      <div class="accordion-body">

			       <div class="row justify content-center">

			      <form action="" method="POST" class="form_body" autocomplete="off">

			      <div class="col-lg-6" style="padding-bottom: 20px;">
			      <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Image : </label>
                            <input type="file" name="Image" id="Image" accept=".jpg, .jpeg, .png, .JPG, .JPEG, .PNG" required class="form-control">
                        </div>
                  </div>

                   <div class="col-lg-6" style="padding-bottom: 20px;">
			      <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Image 1 : </label>
                            <input type="file" name="Image_1" id="Image_1" accept=".jpg, .jpeg, .png, .JPG, .JPEG, .PNG" required class="form-control">
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
			      <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Image 2 : </label>
                            <input type="file" name="Image_2" id="Image_2" accept=".jpg, .jpeg, .png, .JPG, .JPEG, .PNG" required class="form-control">
                        </div>
                  </div>

                   <div class="col-lg-6" style="padding-bottom: 20px;">
			      <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Image 3 : </label>
                            <input type="file" name="Image_3" id="Image_3" accept=".jpg, .jpeg, .png, .JPG, .JPEG, .PNG" required class="form-control">
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
			      <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Image 4 : </label>
                            <input type="file" name="Image_4" id="Image_4" accept=".jpg, .jpeg, .png, .JPG, .JPEG, .PNG" required class="form-control">
                        </div>
                  </div>

                   <div class="col-lg-6" style="padding-bottom: 20px;">
      			       <?php

                              require 'db_con.php';

                                $sql = "SELECT * FROM tbl_company WHERE Company_ID";


                                if($result = mysqli_query($connection, $sql)) {
                                    if(mysqli_num_rows($result) > 0) {

                                    echo "

                                    <div class='form-group'>
                                        <label for='StateName' style='margin-bottom: 10px; margin-bottom: 10px; font-weight: bold; color: #8C5F1D;'> Company Name: </label>
                                    <select name='Company_Name' id='Company_Name' class='form-control'>";

                                        while($rows = mysqli_fetch_assoc($result)){
                                            echo "<option>".$rows["Company_Name"]."</option>";

                                    }
                                echo "</select>
                                </div>";
                                }
                            }

                             ?>
                  </div>


                  <div class="col-lg-6" style="padding-bottom: 20px;">
			      <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Status : </label>
                            <select type="text" name="Status" id="Status" class="form-control" required>
                            	<option selected hidden value="Select">Select Status</option>
                            	<option>For Sale</option>
                              <option>For Rent</option>
                            </select>
                        </div>
                  </div>

                   <div class="col-lg-6" style="padding-bottom: 20px;">
			      <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Floor Plan Image : </label>
                            <input type="file" name="Floor_Plan" id="Floor_Plan" accept=".jpg, .jpeg, .png, .JPG, .JPEG, .PNG" class="form-control">
                        </div>
                  </div>

                   <div class="col-lg-6" style="padding-bottom: 20px;">
			      <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Basement Floor Plan Image: </label>
                            <input type="file" name="Basement_Floor" accept=".jpg, .jpeg, .png, .JPG, .JPEG, .PNG" id="Basement_Floor" class="form-control">
                        </div>
                  </div>

                   <div class="col-lg-6" style="padding-bottom: 20px;">
			      <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Ground Floor Plan Image : </label>
                            <input type="file" name="Ground_Floor" id="Ground_Floor" accept=".jpg, .jpeg, .png, .JPG, .JPEG, .PNG" class="form-control">
                        </div>
                  </div>

                   <div class="col-lg-12" style="padding-bottom: 20px;">
			      <div class="form-group" style="width: 50%;">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Is Featured? </label>
                            <select type="text" name="Featured" id="Featured" class="form-control" required>
                            	<option selected hidden value="Select">Select</option>
                            	<option>Yes</option>
                            	<option>No</option>
                            </select>
                        </div>

                    <button type="submit" class="btn btn-primary addbtn" name="insertdata" >Submit Property</button>
                  </div>

            
              </div>

			      </div>
			    </div>
			  </div>
			</div>

		 </form>


	</div>

	</section>





<!-- JS LINKS -->
<script src="js/main.js"></script>
<script src="js/location.js"></script>
<script src="tinymce/tinymce.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>


<!-- Datatable Searchbox (JS FUNCTION) -->
<script>
        $(document).ready(function () {

            $('#myTable').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [5, 25, 50, -1],
                    [5, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search here.....",
                }
            });

        });
    </script>

<!-- UPDATE POP UP FORM (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('.editbtn').on('click', function () {

                $('#EditModal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#update_id').val(data[0]);
                $('#StateName_UP').val(data[1]);
                $('#CityName_UP').val(data[2]);
            });
        });
    </script>


<!-- DELETE POP UP FORM (JS FUNCTION) -->

     <script>
        $(document).ready(function () {

            $('.deletebtn').on('click', function () {

                $('#DeleteModal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#delete_id').val(data[0]);

            });
        });
    </script>

 

<!-- // DROPDOWN FOR SUBMENU (JS FUNCTION) -->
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



<!-- // Rich textbox Editor For Content (JS FUNCTION) -->
<script>
	tinymce.init({
    selector: 'textarea#default',
    width: 1130,
    height: 450,
    plugins:[
        'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'prewiew', 'anchor', 'pagebreak',
        'searchreplace', 'wordcount', 'visualblocks', 'code', 'fullscreen', 'insertdatetime', 'media', 
        'table', 'emoticons', 'template', 'codesample'
    ],
    toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify |' + 
    'bullist numlist outdent indent | link image | print preview media fullscreen | ' +
    'forecolor backcolor emoticons',
    menu: {
        favs: {title: 'menu', items: 'code visualaid | searchreplace | emoticons'}
    },
    menubar: 'favs file edit view insert format tools table',
    content_style: 'body{font-family:Helvetica,Arial,sans-serif; font-size:16px}'
});
</script>

<!-- // Rich textbox Editor For Features (JS FUNCTION) -->
<script>
	tinymce.init({
    selector: 'textarea1#default',
    width: 1130,
    height: 450,
    plugins:[
        'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'prewiew', 'anchor', 'pagebreak',
        'searchreplace', 'wordcount', 'visualblocks', 'code', 'fullscreen', 'insertdatetime', 'media', 
        'table', 'emoticons', 'template', 'codesample'
    ],
    toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify |' + 
    'bullist numlist outdent indent | link image | print preview media fullscreen | ' +
    'forecolor backcolor emoticons',
    menu: {
        favs: {title: 'menu', items: 'code visualaid | searchreplace | emoticons'}
    },
    menubar: 'favs file edit view insert format tools table',
    content_style: 'body{font-family:Helvetica,Arial,sans-serif; font-size:16px}'
});
</script>


</body>
</html>