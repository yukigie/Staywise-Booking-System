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

      move_uploaded_file($tmpName, 'property_img/' . $newImageName); 
      move_uploaded_file($tmpName1, 'property_img/' . $newImageName1); 
      move_uploaded_file($tmpName2, 'property_img/' . $newImageName2); 
      move_uploaded_file($tmpName3, 'property_img/' . $newImageName3); 
      move_uploaded_file($tmpName4, 'property_img/' . $newImageName4); 
      move_uploaded_file($tmpName5, 'property_img/' . $newImageName5); 
      move_uploaded_file($tmpName6, 'property_img/' . $newImageName6); 
      move_uploaded_file($tmpName7, 'property_img/' . $newImageName7); 
		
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


 <!-- Navigation -->

    <?php include 'Owner_Nav.php';?>


<!-- Home Section -->

	<section class="home" style="margin-top: -80px;">
		<div class="toggle-sidebar">
			<i class='bx bx-menu-alt-left' ></i>
		</div>

		<div class="head-title">
			<h5>Host Your Property</h5>
      <h6>Provide here the important details about the property</h6>
		</div>

		<div class="container_my-5" style="box-shadow: none;">

			<!-- Accordion for Property Details -->

		<form action="Owner_Property.php" method="POST" class="form_body" autocomplete="off" enctype="multipart/form-data">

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
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;">Description : </label>
                            <textarea name="Selling_Type" id="Selling_Type" class="form-control" required rows="6"></textarea>
                        </div>
                  </div>


                  <div class="col-lg-12" style="padding-bottom: 20px;">
                     <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Dos And Dont's : </label>
                            <textarea name="textarea" id="default" class="form-control Content">
                    <ul>
                      <li style="list-style-type: none;">
                        <img src="img/no_party.png" width="80" height="80">

                      <h5 style="display: inline; margin-top: 30px; position: absolute; margin-left: 10px;">No Party or Events</h5>


                      <img src="img/do_dish.png" width="80" height="80" style="margin-left: 180px;">

                      <h5 style="display: inline; margin-top: 30px; position: absolute; margin-left: 10px;">Please Do your Dishes</h5>

                      </li>

                      <li style="list-style-type: none; margin-top: -20px;">
                        <img src="img/no_noise1.png" width="80" height="80">

                      <h5 style="display: inline; margin-top: 10px; position: absolute; margin-left: 10px;">Please Respect the <br>Noise Curfew</h5>

                       <img src="img/do_aircon.png" width="80" height="80" style="margin-left: 180px;">

                      <h5 style="display: inline; margin-top: 30px; position: absolute; margin-left: 10px;">Please Turn Off the AC <br>when you go out</h5>

                      </li>

                      <li style="list-style-type: none; margin-top: -20px;">
                        <img src="img/no_guest.png" width="80" height="80">

                      <h5 style="display: inline; margin-top: 15px; position: absolute; margin-left: 10px;">No Unregistered <br>guests allowed</h5>

                       <img src="img/do_trash.png" width="80" height="80" style="margin-left: 180px;">

                      <h5 style="display: inline; margin-top: 30px; position: absolute; margin-left: 10px;">Please Take Out the <br>Trash when you go out</h5>

                      </li>

                      <li style="list-style-type: none; margin-top: -20px;">
                        <img src="img/no_drugs.png" width="80" height="90">

                      <h5 style="display: inline; margin-top: 15px; position: absolute; margin-left: 10px;">Please Respect the <br>Noise Curfew</h5>

                       <img src="img/do_time.png" width="80" height="80" style="margin-left: 180px;">

                      <h5 style="display: inline; margin-top: 30px; position: absolute; margin-left: 10px;">Please Respect Check-In & Check-Out Times</h5>
                      </li>
                  </ul>

                            </textarea>
                        </div>
                  </div>

                  <div class="col-lg-6" style="padding-bottom: 20px;">
			       <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Property Type : </label>
                            <select type="text" name="Property_Type" id="Property_Type" class="form-control" required>
                            	<option selected hidden value="Select">Select Type</option>
                            	<option value="Tiny Homes">Tiny Homes</option>
								<option value="Rooms">Rooms</option>
								<option value="Apartment Type">Apartment Type</option>
								<option value="Cabin">Cabin</option>
								<option value="Villa">Villa</option>
								<option value="Condo">Condo</option>
                <option value="Beach Front">Beach Front</option>
                <option value="Home">Home</option>
                <option value="Luxe">Luxe</option>
                <option value="Campers">Campers</option>
                <option value="Amazing Pools">Amazing Pools</option>
                <option value="Nature">Nature</option>
                            </select>
                        </div>
                  </div>


                  <div class="col-lg-6" style="padding-bottom: 20px;">
			       <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;">Maximum No. of Guest : </label>
                            <input type="number" name="BHK" id="BHK" class="form-control" min="1" required placeholder="Overall Number of Guest">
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
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Price Per Night : </label>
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
                            <select type="text" name="Country" id="Country" class="form-control country">
                            	<option selected value="Select" >Philippine</option>
                            </select>
                        </div>
                  </div>


                  <div class="col-lg-6" style="padding-bottom: 20px;">
                  <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;">State : </label>
                            <select type="text" name="State" id="State" class="form-control state">
                            	<option selected value="Select">Cavite</option>
                            </select>
                        </div>
                  </div>

                   <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;">City : </label>
                            <select type="text" name="City" id="City" class="form-control city" required>
                            	<option selected hidden value="Select" >Select City</option>
                              <option value="Alfonso">Alfonso</option>
                              <option value="Amadeo">Amadeo</option>
                              <option value="Bacoor">Bacoor</option>
                              <option value="Carmona">Carmona</option>
                              <option value="Cavite">Cavite</option>
                              <option value="Dasmarinas">Dasmarinas</option>
                              <option value="Gen. Emilio Aguinaldo">Gen. Emilio Aguinaldo</option>
                              <option value="Gen. Mariano Alvarez">Gen. Mariano Alvarez</option>
                              <option value="General Trias">General Trias</option>
                              <option value="Imus">Imus</option>
                              <option value="Indang">Indang</option>
                              <option value="Kawit">Kawit</option>
                              <option value="Magallanes (CE)">Magallanes (CE)</option>
                              <option value="Maragondon">Maragondon</option>
                              <option value="Mendez">Mendez</option>
                              <option value="Naic">Naic</option>
                              <option value="Noveleta">Noveleta</option>
                              <option value="Rosario (CE)">Rosario (CE)</option>
                              <option value="Silang">Silang</option>
                              <option value="Tagaytay">Tagaytay</option>
                              <option value="Tanza">Tanza</option>
                              <option value="Ternate">Ternate</option>
                              <option value="Trece Martires">Trece Martires</option>
                            </select>
                        </div>
                  </div>


                  <div class="col-lg-6" style="padding-bottom: 20px;">
                   <div class="form-group">
                            <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Complete Address : (Brgy, Street, Block & Lot) </label>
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

            $query = "SELECT * FROM usertable WHERE email='$email'";
            $query_run = mysqli_query($connection, $query);
            $check_data = mysqli_num_rows($query_run) > 0;

            if($check_data)
            {

                while($row = mysqli_fetch_assoc($query_run))
                {
        ?>

                             <label style="margin-bottom: 10px; font-weight: bold; color: #8C5F1D;"> Host Name : </label>

                            <input type="text" name="Company_Name" id="Company_Name" class="form-control" required value="<?php echo $row['name']; ?>">

                  
                  <?php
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

              <?php

            $query = "SELECT * FROM usertable WHERE email='$email'";
            $query_run = mysqli_query($connection, $query);
            $check_data = mysqli_num_rows($query_run) > 0;

            if($check_data)
            {

                while($row = mysqli_fetch_assoc($query_run))
                {
        ?>

                            <input type="hidden" name="Featured" id="Featured" class="form-control" required value="<?php echo $row['email']; ?>">


                  <?php
                }
            }
           
            ?>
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