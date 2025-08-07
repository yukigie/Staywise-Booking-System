<?php

require 'db_con.php';

session_start();

$ID = $_SESSION['ID'];

$email1 = $_SESSION['email'];


?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="img/logo.png">
    <link rel="stylesheet" type="text/css" href="style1.css">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
   

	<title>Property Details</title>

</head>
<body style="background: #FFFF;">

        <?php

            if($_SERVER['REQUEST_METHOD']=='POST'){
        if (isset($_POST['identifier'])) {

            $ID=$_POST['ID'];

            $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE Property_ID='$ID'");

          while($row=mysqli_fetch_assoc($res)){

            $_SESSION['ID'] = $ID;
            header('location:Searched_Property.php');

            }

          }
        }


    // Fetch unavailable dates from the schedule_list table
        $sql = "SELECT start_datetime, end_datetime FROM schedule_list WHERE id='$ID' AND status='Upcoming'";
        $result = $connection->query($sql);

        $unavailableDates = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $unavailableDates[] = [
                    'start' => $row['start_datetime'],
                    'end' => $row['end_datetime']
                 ];
    }
}



?>

<?php

    $query = "SELECT * FROM tbl_property WHERE Property_ID ='$ID'";
        $query_run = mysqli_query($connection, $query);
         $check_data = mysqli_num_rows($query_run) > 0;

        if($check_data)
            {

        while($row = mysqli_fetch_assoc($query_run))
            {
    ?>



  <!-- Confirmation Modal (Appointment MODAL) -->

    <div class="modal fade" id="staticBackdrop" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" data-backdrop="static"
        aria-hidden="true" style="padding-top: 0px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal">
                <div class="modal-header" style="padding: 10px 30px 10px; text-align: center; background-color: darkgreen;">

                    <h4 class="modal-title" id="exampleModalLabel">Confirm  Appointment</h4>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; background-color: transparent; border: none;">
                        <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                    </button>

                </div>

                  <div class="modal-body">


                    <h3>Property Details</h3>

                     <img src="property_img/<?php echo $row['Image']; ?>" style="width:650px; height: 400px; display: block; margin-top: 50px;">

                     <h4 style="padding: 20px; display: block;">
                        <i class="fa fa-home" aria-hidden="true" style="color: gray; font-size: 30px;"></i>&emsp;<?php echo $row['Title']; ?>
                    </h4>

                     <h5 style="padding: 25px; padding-top: 5px; font-weight: 400; display: block;">
                        <i class="fa fa-map-marker" aria-hidden="true" style="color: gray; font-size: 30px;"></i>&emsp;&nbsp;&nbsp;<?php echo $row['City']; ?>, <?php echo $row['Address']; ?>
                    </h5>

                    <h5 style="padding: 23px; padding-top: 5px; font-weight: 400; display: block;">
                        <i class="fa fa-info-circle" aria-hidden="true" style="color: gray; font-size: 30px;"></i>&emsp;&nbsp;Description
                    </h5>

                    <h6 style="padding: 0px 23px 23px 80px; font-weight: 400; display: block;"><?php echo $row['Content']; ?></h6>

                    <input type="checkbox" style="width: 40px; box-shadow: none; display: inline;">

                    <p style="display: inline; font-size: 13px;">Please review the details of the property carefully to ensure accuracy before submitting.</p>

                    

                     <div class="footer" style="padding: 60px 30px 10px 30px; float: right;">

                     <button type="button" class="btn" data-toggle="modal" data-target="#appointmodal" data-dismiss="modal" aria-label="Close">Back</button>

                     <button type="Submit" class="btn btn-secondary" form="PlainForm1" style="background-color: darkgreen;" onclick="validation_appointment()">Submit Appointment</button>

                     
                     </div>

                    </div>

                     <style>
                        #staticBackdrop .modal-header {
                          background-color: darkgreen;
                        }
                        #staticBackdrop h3 {
                          float: left;
                        }

                        #staticBackdrop .side-img .side-img1{
                          width: 10px
                          height: 10px;
                        }

                       
                    </style>
                     

            </div>
        </div>
    </div>

    
	<!-- Computation Modal (Bootstrap MODAL) -->

    <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="padding-top: 30px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal">
                <div class="modal-header" style="padding: 10px 30px 30px; text-align: center;">

                	<h2 class="modal-title" id="exampleModalLabel">EMI Calculator</h2>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; background-color: transparent; border: none;">
                        <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                    </button>

                    <hr> 
                    <hr class="hr2">
                </div>

                <form action="#" method="POST" autocomplete="off" id="PlainForm" style="padding-bottom: 10px;">

                    <div class="modal-body content-center" style="text-align: center;">

                        <input type="hidden" name="view_id" id="view_id">

                      <div class="row">

                    <div class="col-md-6" style="
                    border-right: solid 2px #ccc; padding-top: 20px;">
                        <h3>Term</h3>
                        <div class="form-group">
                            <input type="text" class="form-control" disabled="true" value="Amount" style="color: #A8742A; font-weight: bold; font-size: 22px;">
                        </div>
                    </div>

                     <div class="col-md-6" style="border-left: solid 2px #ccc; padding-top: 20px;">
                        <h3>Amount</h3>
                        <div class="form-group">
                            <input type="text" id="amount_value" class="form-control" disabled="true" value="Value Here" style="color: #A8742A; font-weight: bold; font-size: 22px;">
                        </div>
                    </div>   

                   <div class="col-md-6" style="border-right: solid 2px #ccc;">
                        <div class="form-group" style="margin-top: 20px;">
                            <input type="text" class="form-control" disabled="true" value="Total Duration (Monthly)" style="font-weight: 600;">
                        </div>
                    </div>

                     <div class="col-md-6" style="border-left: solid 2px #ccc;">
                        <div class="form-group" style="margin-top: 20px;">
                            <input type="text" id="Duration" class="form-control" disabled="true" value="Value Here" style="font-size: 21px; font-weight: 500;">
                        </div>
                    </div> 

                    
                    <div class="col-md-6" style="border-right: solid 2px #ccc;">
                        <div class="form-group" style="margin-top: 15px;">
                            <input type="text" class="form-control" disabled="true" value="Interest Rate" style="font-weight: 600;">
                        </div>
                    </div>

                     <div class="col-md-6" style="border-left: solid 2px #ccc;">
                        <div class="form-group" style="margin-top: 15px;">
                            <input type="text" id="Rate" class="form-control" disabled="true" value="Value Here" style="font-size: 21px; font-weight: 500;">
                        </div>
                    </div> 

                    <div class="col-md-6" style="border-right: solid 2px #ccc;">
                        <div class="form-group" style="margin-top: 15px;">
                            <input type="text" class="form-control" disabled="true" value="Total Interest" style="font-weight: 600;">
                        </div>
                    </div>

                     <div class="col-md-6" style="border-left: solid 2px #ccc;">
                        <div class="form-group" style="margin-top: 15px;">
                            <div class="total-interest">
                                <div class="value" style="font-size: 21px; font-weight: 500;">0</div>
                              </div>
                        </div>
                    </div> 

                    <div class="col-md-6" style="border-right: solid 2px #ccc;">
                        <div class="form-group" style="margin-top: 15px;">
                            <input type="text" name="amount" id="amount" class="form-control" disabled="true" value="Total Amount" style="font-weight: 600;">
                        </div>
                    </div>

                     <div class="col-md-6" style="border-left: solid 2px #ccc;">
                        <div class="form-group" style="margin-top: 15px;">
                            <div class="total-amount">
                                <div class="value" style="font-size: 21px; font-weight: 500;">0</div>
                              </div>
                        </div>
                    </div> 

                    <div class="col-md-6" style="border-right: solid 2px #ccc; padding-bottom: 20px;">
                        <div class="form-group" style="margin-top: 15px;">
                            <input type="text" name="amount" id="amount" class="form-control" disabled="true" value="Pay Per Month (EMI)" style="font-weight: 600;">
                        </div>
                    </div>

                     <div class="col-md-6" style="border-left: solid 2px #ccc; padding-bottom: 20px;">
                        <div class="form-group" style="margin-top: 15px;">
                            <div class="loan-emi">
                                <div class="value" style="font-size: 21px; font-weight: 500;">0</div>
                              </div>
                        </div>
                    </div> 


                    </div>

                    
                       <button type="button" class="doneclose" name="updatedata" data-dismiss="modal">Close</button>

                    </div>


                    </div>
                     

                </form>

            </div>
        </div>
    </div>

       
    <!-- Appointment Modal (Bootstrap MODAL) -->

    <div class="modal fade" id="appointmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="padding-top: 0px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal" style="width: 120%; margin-left: -40px; margin-top: -90px;">
                <div class="modal-header" style="padding: 5px 30px 30px; text-align: center; background-color: #795B30;">

                    <h4 class="modal-title" id="exampleModalLabel">Set Appointment</h4>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; background-color: transparent; border: none;">
                        <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                    </button>

                    <hr> 
                    <hr class="hr2">
                </div>

              
                    <div class="modal-body content-center" style="text-align: center; padding: 1px 1px 1px 1px;">

                  <form action="save_schedule1.php" method="POST" autocomplete="off" id="PlainForm1" name="PlainForm1" onsubmit="return validation_appointment()">


                    <div class="row" style="box-shadow: none; background-color: #fff;">

                    
                    <input type="hidden" name="Prop_ID" id="Prop_ID" value="<?php echo $row['Property_ID']; ?>">
                    <input type="hidden" name="title" id="title" value="<?php echo $row['Title']; ?>">
                    <input type="hidden" name="address" id="address" value="<?php echo $row['Address']; ?>">
                    <input type="hidden" name="status" id="status" value="Pending">
                    <input type="hidden" name="city" id="city" value="<?php echo $row['City']; ?>">
                    <input type="hidden" name="ownermail" id="ownermail" style="text-transform: lowercase;" value="<?php echo $row['Featured']; ?>">
                    

                     <div class="col-lg-12" style="padding-bottom: 1px; text-align: left;">
                    <div class="alert alert-warning" style="padding: 10px; padding-bottom: 0px;">
                      * <strong>Important Notice</strong>
                            <p style="display: block; font-size: 14px; text-transform: none;">
                <i class="fa fa-check" aria-hidden="true"></i> No Cancellations: Please note that once a booking reservation is made, it cannot be canceled.
<br>
                <i class="fa fa-check" aria-hidden="true"></i>Check-In Time: The check-in time is strictly set at 7 AM on the day of your booking.
                Thank you for your understanding and cooperation.</p>
                    </div>
                </div>

                <h5 style="margin-bottom: 15px; margin-top: -8px; color: #333; float: left;">Confirm Reservation Details</h5>

                    <div class="col-lg-6" style="padding-top: 1px;">
                        <div class="form-group">
                            <input type="text" name="first_name" id="first_name" class="form-control" style=" font-size: 17px;" placeholder="* Enter First Name" required>
                        </div>
                    </div>

                     <div class="col-lg-6" style="padding-top: 1px;">
                        <div class="form-group">
                            <input type="text" name="last_name" id="last_name" class="form-control" style=" font-size: 17px;" placeholder="* Enter Last Name" required>
                        </div>
                    </div>   

                     <div class="col-lg-6" style="padding-top: 25px;">
                        <div class="form-group">
                            <input type="text" name="email" id="email" class="form-control" style=" font-size: 17px; text-transform: lowercase;" value="<?php echo $email1; ?>" required>  
                        </div>
                    </div>

                    <div class="col-lg-6" style="padding-top: 25px;">
                        <div class="form-group">
                            <input type="text" name="phone" id="phone" class="form-control" style=" font-size: 17px;" placeholder="* Enter Phone Number" required>
                        </div>
                    </div>

                     <div class="row" style="margin-top: 35px; margin-left: 1px; border: 2px solid #97D9FD; padding: 10px; padding-bottom: 20px; border-radius: 5px; box-shadow: none; background-color: #fff;">
                        <div class="head" style="position: absolute; background-color: #fff; margin-top: -30px; padding: 5px 8px 5px 8px; width: 270px; ">
                            <label style="opacity: .8;">Selected Check-In & Check-Out</label>
                        </div>

                    <div class="col-lg-6">
                        <div class="form-group" style="margin-top: 15px;">
                        <label style="float: left;">* Check-In Date</label>
                            <input type="text" name="start_datetime" id="start_datetime"  class="form-control" style=" font-size: 17px;" readonly>
                             </div>                            
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group" style="margin-top: 15px;">
                            <label style="float: left;">Check-Out Date</label>
                            <input type="text" name="end_datetime" id="end_datetime" class="form-control" style=" font-size: 17px;" readonly>
                        </div>
                        
                    </div>

                    <div class="col-lg-12">
                        <div class="form-group" style="margin-top: 15px;">

                        <label style="float: left; font-size: 22px;"><i class="fa fa-users" aria-hidden="true"></i> Guest:</label>

                            <input type="number" name="guestTotal1" id="guestTotal1" style="margin-left: -295px; margin-top: -10px; border: none; box-shadow: none; font-size: 22px;" readonly>

                    </div>                            
                    </div>
                    <style>
                        #appointmodal input {
                          box-shadow: 0 0 1px 0 #333;
                        }

                        #appointmodal input:focus {
                          border-radius: 5px;
                          border-color: #97D9FD;
                          box-shadow: 0 0 2px 2px #97D9FD;
                        }
                        #appointmodal .btn {
                          float: right; 
                          background-color: #795B30;
                          border-color: transparent;
                          margin: 20px;
                          color: #fff;
                        }
                        #appointmodal .btn:hover {
                          background-color: #333333;
                          
                        }
                    </style>

                    </div>


                    <div class="col-lg-12" style="padding-top: 25px;">
                       <div class="form-group">
                            <textarea type="text" name="description" id="description" class="form-control" style=" font-size: 17px;" placeholder="Additional Message Here....." rows="5"></textarea>
                        </div>
                    </div>   



                    </div>

                        <button class="btn" type="Submit">Submit</button>

                </form>

                    </div>


                    </div>
                     


            </div>
        </div>
    </div>

<!-- Navigation -->

	<?php include 'Navigation.php';
          require('db_con.php');?>

<div class="img-header" style="font-family: 'Inter';">

	<div class="contents" style="background: rgba(51,51,51,.7);">
		<h1>PROPERTY DETAILS</h1>
		<h5><a href="Homepage.php">HOME</a> &nbsp;> &nbsp;<span>PROPERTY DETAILS</span></h5>
	</div>
</div>

<!-- Property details card -->

<div class="container2" style="position: relative; margin-left: 1%; font-family: Arial, Helvetica, sans-family; padding: 60px 40px 50px 40px; background-color: #fff;">
    <style>
        .container2 .card:hover {
            transform: scale(1);
            box-shadow: 0 0 10px rgba(0,0,0,0);
        }
    </style>

       
	<div class="row justify content-center">

		<div class="col-lg-7">
                <div class="card" style="width: 50rem;">

                <div class="card-body text-left" style="padding-bottom: 20px; z-index: 10;">

                     <div class="gallery" style="margin: -16px 0px 0px -16px;">
                    <div class="img-container">
                        <img id="imageBox" src="property_img/<?php echo $row['Image']; ?>">
                    </div>

                    <div class="small-img">
                        
                         <img src="property_img/<?php echo $row['Image']; ?>" onclick="myFunction(this)">
                         <img src="property_img/<?php echo $row['Image_1']; ?>" onclick="myFunction(this)">
                         <img src="property_img/<?php echo $row['Image_2']; ?>" onclick="myFunction(this)">
                         <img src="property_img/<?php echo $row['Image_3']; ?>" onclick="myFunction(this)">
                         <img src="property_img/<?php echo $row['Image_4']; ?>" onclick="myFunction(this)">

                    </div>
                </div>

                <script>
                    function myFunction(smallImg) 
                    {
                        var fullImg = document.getElementById("imageBox");
                        fullImg.src = smallImg.src;
                    }
                </script>

                    <label style="font-size: 20px;"><?php echo $row['Property_Type']; ?></label>

                    <?php 
                        $value = $row['Price'];

                        // Format the integer value with commas
                        $formattedValue = number_format($value);

                        echo "<h4 style='display: inline-block; color: #A8742A; font-weight: bold; float: right; font-size: 30px;'>$formattedValue</h4>";

                     ?>

                      <label id="PriceNight" style="font-size: 20px; visibility: hidden;"><?php echo $row['Price']; ?></label>

                    <p style="position: relative; margin-top: -10px; float: right; font-size: 18px;">Hosted&nbsp;by.&nbsp;<?php echo $row['Company_Name']; ?></p>

                    <h4 class="card-title" style="font-size: 30px;"><?php echo $row['Title']; ?></h4>

                        <i class="fa fa-map-marker" aria-hidden="true">
                            <span class="card-text" style="font-size: 17px;"><?php echo $row['City']; ?>,&nbsp;<?php echo $row['Address']; ?></span>
                        </i>
                        
                    
                </div>

                <div class="details text-left">
                        <div class="row">
                        
                        <div class="col-md-3">
                            <label><?php echo $row['Bedroom']; ?></label>
                        </div>
                        <div class="col-md-3">
                            <label><?php echo $row['Bathroom']; ?></label>
                        </div>
                        <div class="col-md-3">
                            <label><?php echo $row['Kitchen']; ?></label>
                        </div>
                        <div class="col-md-3">
                            <label id="maxguest"><?php echo $row['BHK']; ?></label>
                        </div>
                    </div>

                    <div class="row">
                        
                        <div class="col-md-3">
                            <p>Beds</p>
                        </div>
                        <div class="col-md-3">
                            <p>Baths</p>
                        </div>
                        <div class="col-md-3">
                            <p>Kitchen</p>
                        </div>
                        <div class="col-md-3">
                            <p>Guest</p>
                        </div>
                    </div>
                </div>

          
                <div class="descritpion">
                    
                    <h1>Description</h1>

                    <h6><?php echo $row['Selling_Type']; ?></h6>

                </div>

                  
                <div class="summary">

                    <h1>Property Summary</h1>

                    <table>
                      <tr>
                        <td>Max Guests:</td>
                        <td style="font-weight: bold;"><?php echo $row['BHK']; ?> Guests</td>
                        <td>Property Type:</td>
                        <td style="font-weight: bold;"><?php echo $row['Property_Type']; ?></td>
                      </tr>
                      <tr class="SecondRow">
                        <td>Floor:</td>
                        <td style="font-weight: bold;"><?php echo $row['Floor']; ?> Floor</td>
                        <td>Total Floor:</td>
                        <td style="font-weight: bold;"><?php echo $row['Total_Floor']; ?> Floor</td>
                      </tr>
                      <tr>
                        <td>City:</td>
                        <td style="font-weight: bold;"><?php echo $row['City']; ?></td>
                        <td>State:</td>
                        <td style="font-weight: bold;"><?php echo $row['State']; ?></td>
                      </tr>
                    </table>
                    
                </div>

              
                <div class="Features">
                    
                    <h3>What This Place Will Offers</h3>

            <div class="row">
                <div class="col-lg-12 col-sm-12">
                    <h5><?php echo $row['Features']; ?></h5>
                </div>
            </div>

       
        </div>

        <div class="collapsible">

            <h3>Other Features</h3>

            <input type="radio" name="collapse" id="collapsible-head">

            <label for="collapsible-head" class="collapsible-label">Dos And Dont's</label>

            <div class="collapsible-text" style="padding: 0; text-align: left; height: 90%;">

                <h1 style="margin-left: -70px;"><?php echo $row['Content']; ?></h1>

            </div>


            <input type="radio" name="collapse" id="collapsible-head1">

            <label for="collapsible-head1" class="collapsible-label1">Basement Floor</label>

            <div class="collapsible-text1 content-center">

                <img src="property_img/<?php echo $row['Basement_Floor']; ?>">

            </div>


            <input type="radio" name="collapse" id="collapsible-head2">

            <label for="collapsible-head2" class="collapsible-label2">Ground Floor</label>

            <div class="collapsible-text2 content-center">

                <img src="property_img/<?php echo $row['Ground_Floor']; ?>">

            </div>

        </div>

        <div class="quick-contact">
            
            <h1 class="top-title">Quick Contact</h1>
                <hr style="width: 27%;"> <hr class="hr2" style="margin-bottom: 30px;">
            <div class="row">
                <div class="col-lg-3">
                    <i class="fa fa-user" aria-hidden="true"></i>
                </div>
                <?php

            $query = "SELECT * FROM usertable AS p JOIN tbl_property AS f ON p.email = f.Featured WHERE p.email=f.Featured AND f.Property_ID ='$ID'";

            $query_run = mysqli_query($connection, $query);
            $check_data = mysqli_num_rows($query_run) > 0;

            if($check_data)
            {

                while($row = mysqli_fetch_assoc($query_run))
                {
        ?>

                <div class="col-lg-9">
                    <p class="uname" id="uname"><?php echo $row['name']; ?></p>
                    <p class="cont" style="margin-top: -15px;">+699217424169</p>
                    <p class="email" style="text-transform: lowercase; margin-top: -15px;"><?php echo $row['email']; ?></p>


                  <?php
                }
            }
           
            ?>


                    <div class="con-icons">
                        <a href="#"><i class="fa fa-facebook-square" aria-hidden="true"></i></a>
                        <a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                        <a href="#"><i class="fa fa-telegram" aria-hidden="true"></i></a>
                        <a href="#"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>

            </div>
        </div>


		<div class="col-lg-5 col-md-12" style="padding-left: 50px;">
			<div class="computation">
				<h1 class="top-title">Book Your Stay Here!</h1>
				<hr> <hr class="hr2">

	    <div class="row">

            <div class="col-lg-6 col-md-12">

                <label>Check In</label>
                <div class="inputWithIcon inputIconBg" style="margin-top: -20px;">
                  <input type="text" class="loan-amount" id="check-in" placeholder="Check In Date" value="" style="width: 90%;" onchange="upEndDateTime()">
                  <i class="fa fa-calendar fa-lg fa-fw" aria-hidden="true"></i>
                </div>
            </div>

                  <?php
                }
            }
           
            ?>

            <div class="col-lg-6 col-md-12">

                <label>Check Out</label>
                <div class="inputWithIcon inputIconBg" style="margin-top: -20px;">
                  <input type="text" class="loan-tenure" id="check-out" value="" placeholder="Check Out Date" style="width: 90%;">
                  <i class="fa fa-calendar fa-lg fa-fw" aria-hidden="true"></i>
                </div>
            </div>

            <div class="col-lg-12 col-md-12">

                  <div class="guest-dropdown">
                <label for="guestSelect" style="padding: 10px 10px 10px 0px;">Guests</label>

                <div id="guestSelect" class="guest-select" onclick="togGuestDropdown()"><i class="fa fa-users" aria-hidden="true" style="margin-right: 10px; font-size: 21px; color: #aaa;"></i>Select Guests</div>

                <div id="guestDropdown" class="guest-dropdown-content">
                    <div class="guest-input">
                        <label for="adults"><span><i class="fa fa-male" aria-hidden="true"></i></span>Adults</label>
                        <input type="number" id="adults" name="adults" value="1" min="1">
                    </div>
                    <div class="guest-input">
                        <label for="children"><span><i class="fa fa-child" aria-hidden="true"></i></span>Children</label>
                        <input type="number" id="children" name="children" value="0" min="0">
                    </div>
                    <div class="guest-input">
                        <label for="infants"><span class="fa-solid--baby"></span>Infants</label>
                        <input type="number" id="infants" name="infants" value="0" min="0">
                    </div>
                    <button type="button" onclick="applyGuestSelection()">Apply</button>

                    <span style="margin-left: 10px;">Total Guest: </span>
                    <input type="text" id="guestTotal" name="guestTotal" value="1" style="box-shadow: none; font-size: 25px; font-weight: 700; border: none;" readonly>

                </div>
            </div>

               
            </div>

            </div>

                <button class="calculate-btn" id="Appointment-btn" onclick="updateEndDateTime()"><span class="text">Reserve Now!</span></button>

                <p style="margin-top: 10px; text-align: center;">You won't be charge yet</p>


            <div class="compute" style="margin-top: 40px; padding-left: 10px;">

                <h5 id="NightTotal" style="display: inline-block;">Per Night Total Here</h5>

                <h5 id="NumOfNights" style="display: inline-block;"> × 5 Nights</h5>

                <h5 id="total" style="display: inline-block; float: right; font-weight: 600;"></h5>

                <h5 id="" style="">Cleaning Fee <span style="float: right; font-weight: 600;">1,500</span></h5>

                <h5 id="" style="">StayWise Service fee <span style="float: right; font-weight: 600;">1,000</span></h5>

                <hr style="width: 100%; height: 2px; margin-top: 20px; color: #000; opacity: .3">

                <h5 id="NumOfNights" style="display: inline-block; font-weight: 600;"> Total before taxes</h5>

                <h5 id="Alltotal" style="display: inline-block; float: right; font-weight: 600;"></h5>

            </div>

			</div>

            <h1 class="top-title" style="margin-top: 80px; font-size: 30px;">Recent Properties</h1>
                <hr> <hr class="hr2">

            <?php

                $query = "SELECT * FROM tbl_property ORDER BY Property_ID DESC LIMIT 5";
                $query_run = mysqli_query($connection, $query);
                $check_data = mysqli_num_rows($query_run) > 0;

                if($check_data)
                {

                    while($row = mysqli_fetch_assoc($query_run))
                    {
        ?>

        <form action="#" method="post" id="schedule-form" autocomplete="off">

            <div class="row g-0 position-relative mt-4 recent">
              <div class="col-md-6 mb-md-0 p-md-2">
                <img src="property_img/<?php echo $row['Image']; ?>" width = 168 height = 100>
              </div>
                  <div class="col-md-6 p-2 ps-md-0">

                    <input type="hidden" name="ID" id="ID" value="<?php echo $row['Property_ID']; ?>">

                    <h5 class="mt-0"><?php echo $row['Title']; ?></h5>
                    <i class="fa fa-map-marker" aria-hidden="true">
                            <span class="card-text">&nbsp;<?php echo $row['State']; ?>,&nbsp;<?php echo $row['City']; ?></span>
                        </i>
                    <button class="stretched-link" name="identifier" id="identifier" style="">Click Here</button>
                  </div>
            </div>
        </form>

        <?php
            }
        }
       
        ?>

 <h1 class="top-title" style="margin-top: 80px; font-size: 30px;">Rates & Reviews</h1>
                <hr> <hr class="hr2">

            <?php

                $query = "SELECT * FROM review_table ORDER BY review_id DESC LIMIT 10";
                $query_run = mysqli_query($connection, $query);
                $check_data = mysqli_num_rows($query_run) > 0;

                if($check_data)
                {

                    while($row = mysqli_fetch_assoc($query_run))
                    {
        ?>

            <div class="row g-0 position-relative mt-4 recent" style="box-shadow: none; padding-left: 20px;">
                  <div class="col-md-6 p-2 ps-md-0">
                    <h6 class="mt-0">@<?php echo $row['user_name']; ?></h6>
                    <i class="fa fa-commenting" aria-hidden="true">
                            <span class="card-text">&nbsp;<?php echo $row['user_review']; ?></span>
                        </i>

                    <button class="stretched-link" name="identifier" id="identifier" style="" disabled><?php echo $row['user_rating']; ?>.0 <i class="fa fa-star" aria-hidden="true" style="display: inline;"></i></button>
                   
                  </div>
            </div>

        <?php
            }
        }
       
        ?>

        <style>
            .recent {
                box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;
                background-color: #fff;
            }
            .recent:hover {
                background-color: rgba(162,162,162,.2);
            }
            .recent i {
                display: block; 
                padding-bottom: 20px; 
                padding-top: 10px;
            }
            .recent button {
                color: #A8742A; 
                text-decoration: none; 
                font-weight: bolder; 
                border: none; 
                background-color: 
                transparent;
            }
            .recent button:hover {
                text-decoration: underline; 
            }

            .guest-dropdown input[type="text"], .guest-dropdown select, .guest-select, .guest-dropdown input[type="number"] {
                        padding: 10px;
                        margin-bottom: 10px;
                        border: 1px solid #ddd;
                        border-radius: 4px;
                    }

                    .guest-dropdown {
                        position: relative;
                    }

                    .guest-select {
                        cursor: pointer;
                        width: 95.5%;
                        margin-left: 10px;
                        background-color: #fff;
                        box-shadow: 0 4px 3px rgba(0,0,0,.5);
                    }

                    .guest-dropdown-content {
                        display: none;
                        width: 95.5%;
                        margin-left: 10px;
                        position: absolute;
                        top: 95px;
                        left: 0;
                        background-color: #fff;
                        box-shadow: 0 0 10px rgba(0,0,0,0.1);
                        padding: 20px;
                        border-radius: 4px;
                        z-index: 11;
                    }

                    .guest-dropdown-content .guest-input {
                        display: flex;
                        justify-content: space-between;
                        margin-bottom: 10px;
                    }

                    .guest-dropdown-content .guest-input input {
                        box-shadow: none;
                    }

                    .guest-dropdown-content .guest-input span {
                        margin-right: 10px;
                    }

                    .guest-dropdown-content button {
                        padding: 10px;
                        border: none;
                        background-color: #A8742A;
                        color: #fff;
                        border-radius: 4px;
                        cursor: pointer;
                    }

                    .guest-dropdown-content button:hover {
                        background-color: #333;
                    }

                    .fa-solid--baby {
                      display: inline-block;
                      width: 0.75em;
                      height: 1em;
                      --svg: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 384 512'%3E%3Cpath fill='%23000' d='M192 160c44.2 0 80-35.8 80-80S236.2 0 192 0s-80 35.8-80 80s35.8 80 80 80m-53.4 248.8l25.6-32l-61.5-51.2L56.8 383c-11.4 14.2-11.7 34.4-.8 49l48 64c7.9 10.5 19.9 16 32 16c8.3 0 16.8-2.6 24-8c17.7-13.2 21.2-38.3 8-56zm142.7-83.2l-61.5 51.2l25.6 32L216 448c-13.2 17.7-9.7 42.8 8 56c7.2 5.4 15.6 8 24 8c12.2 0 24.2-5.5 32-16l48-64c10.9-14.6 10.6-34.8-.8-49zM376.7 145c-12.7-18.1-37.6-22.4-55.7-9.8l-40.6 28.5c-52.7 37-124.2 37-176.8 0L63 135.3C44.9 122.6 20 127 7.3 145C-5.4 163.1-1 188 17 200.7l40.6 28.5c17 11.9 35.4 20.9 54.4 27.9V288h160v-30.8c19-7 37.4-16 54.4-27.9l40.6-28.5c18.1-12.8 22.4-37.7 9.7-55.8'/%3E%3C/svg%3E");
                      background-color: currentColor;
                      -webkit-mask-image: var(--svg);
                      mask-image: var(--svg);
                      -webkit-mask-repeat: no-repeat;
                      mask-repeat: no-repeat;
                      -webkit-mask-size: 100% 100%;
                      mask-size: 100% 100%;
                    }

        </style>

		</div>

	</div>

     <!--  for buyers aacount -->

            <?php

            $query = "SELECT * FROM usertable WHERE email='$email1'";
            
            $query_run = mysqli_query($connection, $query);
            $check_data = mysqli_num_rows($query_run) > 0;

            if($check_data)
            {

                while($row = mysqli_fetch_assoc($query_run))
                {
        ?>

                <div class="col-lg-9">
                    <p class="uname1" id="uname1" style="display: none;"><?php echo $row['name']; ?></p>


                  <?php
                }
            }
           
            ?>
	
</div>

<!-- scripts -->
 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
    <script src="js/reserve_calculator.js"></script>
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<!-- Disabling The Range of Unavailable Dates (JS FUNCTION) -->


    <script>
               $(document).ready(function() {
            const unavailableDates = <?php echo json_encode($unavailableDates); ?>;

            function disableUnavailableDates(date) {
                for (let range of unavailableDates) {
                    let start = new Date(range.start);
                    let end = new Date(range.end);

                    if (date >= start && date <= end) {
                        return [false, '', 'Unavailable'];
                    }
                }
                return [true, '', ''];
            }

            function calculateTotal() {
                var checkInDate = new Date($('#check-in').val());
                var checkOutDate = new Date($('#check-out').val());
                var cleaningFee = 1500; // Example cleaning fee
                var taxRate = 1000; // Example tax rate

                var timeDiff = Math.abs(checkOutDate.getTime() - checkInDate.getTime());
                var numOfNights = Math.ceil(timeDiff / (1000 * 3600 * 24));

                var basePricePerNight = parseInt($('#PriceNight').text()); // Get base price per night from element
                var initialPrice = basePricePerNight * numOfNights;
                var totalPrice = initialPrice;
                totalPrice += cleaningFee;
                totalPrice += taxRate;

                $('#NightTotal').text(basePricePerNight.toLocaleString() + " ×");
                $('#NumOfNights').text(numOfNights + " Nights");
                $('#total').text(initialPrice.toLocaleString());
                $('#Alltotal').text(totalPrice.toLocaleString());
            }

            // Initialize datepickers
            $('#check-in').datepicker({
                minDate: new Date(),
                beforeShowDay: disableUnavailableDates,
                onSelect: function(dateText) {
                    let minDate = new Date(dateText);
                    minDate.setDate(minDate.getDate() + 1);
                    $('#check-out').datepicker('option', 'minDate', minDate);
                    calculateTotal();
                }
            });

            $('#check-out').datepicker({
                minDate: new Date(),
                beforeShowDay: disableUnavailableDates,
                onSelect: calculateTotal
            });

            // Get current date
            var currentDate = new Date();
            // Set default check-in date to current date
            var checkInDate = currentDate.toISOString().split('T')[0];
            $('#check-in').val(checkInDate);

            // Set default check-out date to five days ahead
            var checkOutDate = new Date(currentDate);
            checkOutDate.setDate(checkOutDate.getDate() + 5);
            var checkOutDateString = checkOutDate.toISOString().split('T')[0];
            $('#check-out').val(checkOutDateString);

            // Calculate total when page is loaded
            calculateTotal();
        });
    </script>

<!-- Passing A Data (JS FUNCTION) -->

    <script>
            function updateEndDateTime() {
            // Get the value of start_datetime
            var startDateTimeValue = document.getElementById("check-in").value;
            var endDateTimeValue = document.getElementById("check-out").value;
            var GuestTotal = document.getElementById("guestTotal").value;
            var fullname = document.getElementById("uname1").textContent;
            var firstNameInput = document.getElementById("first_name");
            var lastNameInput = document.getElementById("last_name");

            const names = fullname.split(' ');

            // Update end_datetime only if the checkbox is checked
            if (document.getElementById("Appointment-btn").click) {
            // Set the value of end_datetime to start_datetime
            document.getElementById("start_datetime").value = startDateTimeValue;
            document.getElementById("end_datetime").value = endDateTimeValue;
            document.getElementById("guestTotal1").value = GuestTotal;


        if (names.length > 1) {
            firstNameInput.value = names[0];
            lastNameInput.value = names.slice(1).join(' ');
        } else {
            firstNameInput.value = names[0];
            lastNameInput.value = '';
        }

    } else {
        // Clear the value of end_datetime when the checkbox is unchecked
        document.getElementById("start_datetime").value = "";
        document.getElementById("end_datetime").value = "";
        document.getElementById("guestTotal1").value = "";
     }
        }
    </script>




    <!-- Appointment Modal (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('#Appointment-btn').on('click', function () {

                $('#appointmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });
    </script>

     <!-- Guest Dropdown (JS FUNCTION) -->

    <script>

        function togGuestDropdown() {
            var dropdown = document.getElementById('guestDropdown');
            if (dropdown.style.display === 'inline') {
                dropdown.style.display = 'none';
            } else {
                dropdown.style.display = 'inline';
            }
        }

        function updateGuestTotal() {

            var maxGuests = parseInt(document.getElementById('maxguest').textContent);

            var adults1 = parseInt(document.getElementById('adults').value) || 0;
            var children1 = parseInt(document.getElementById('children').value) || 0;
            var infants1 = parseInt(document.getElementById('infants').value) || 0;
            var totalGuests = adults1 + children1 + infants1;

            if (totalGuests > maxGuests) {
        alert('Total guests exceed the maximum limit.');
        return;
            }

           document.getElementById('guestTotal').value = totalGuests;

            document.getElementById('selectGuestText').textContent = `Adults (${adults}), Children (${children}), Infants (${infants})`;
            document.getElementById('guestDropdown').style.display = 'none';

            
        }

        function applyGuestSelection() {
            var adults = document.getElementById('adults').value;
            var children = document.getElementById('children').value;
            var infants = document.getElementById('infants').value;
            
            var guestSelectText = `Adults (${adults}), Children (${children}), Infants (${infants})`;
            document.getElementById('guestSelect').textContent = guestSelectText;
            
            document.getElementById('guestDropdown').style.display = 'none';
        }

        // Attach event listeners to update total guests
        document.getElementById('adults').addEventListener('input', updateGuestTotal);
        document.getElementById('children').addEventListener('input', updateGuestTotal);
        document.getElementById('infants').addEventListener('input', updateGuestTotal);

        // Close the dropdown if the user clicks outside of it
        window.onclick = function(event) {
            if (!event.target.matches('.guest-select')) {
                var dropdowns = document.getElementsByClassName("guest-dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }


    </script>


    <script>
        function validation_appointment(){
            var email=document.forms['PlainForm1']['email'];
            var phonenum=document.forms['PlainForm1']['phone'];
            var fname=document.forms['PlainForm1']['first_name'];
            var llname=document.forms['PlainForm1']['last_name'];

            var sdate = new Date(document.forms['PlainForm1']['start_datetime']);

            var lname = new Date(document.getElementById("end_datetime").value);

            var vemail=/^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var letters=/^[a-zA-Z ]*$/;
            var pnum=/[0-9]/;
            var plet=/([a-z].*[A-Z])/;
            var currentDate = new Date();


            //DATE VALIDATION
            if(sdate.value==''){
                alert('Please Choose Your Prefer Local Date & Time. Please Click the Back Button to Confirm.'); 
                return false;
            }
            else if(sdate.value <= currentDate){
                alert('Please Choose The Right Local Date & Time. Please Click the Back Button to Confirm.'); 
                return false;
            }

            //DATE VALIDATION
            if(lname.value==''){
                alert('Please Choose Your Additional Local Date & Time. Please Click the Back Button to Confirm.'); 
                return false;
            }
            else if(lname <= currentDate){
                alert('Please Choose The Right Additional Local Date & Time. Please Click the Back Button to Confirm.'); 
                return false;
            }

             //BUYERS DESCRIPTION
            if(fname.value==''){
                alert('First Name must be filled. Please Click the Back Button to Confirm.'); 
                return false;
            }

            if(llname.value==''){
                alert('Last Name must be filled. Please Click the Back Button to Confirm.'); 
                return false;
            }


            //EMAIL
            if(email.value==''){

                alert('Email must be filled. Please Click the Back Button to Confirm.'); 
                return false;
            }
            else if(!email.value.match(vemail)){
                alert('Input valid Email Address. Please Click the Back Button to Confirm.'); 
                return false;                
            }

            
            //CONTACT NUMBER
            if(phonenum.value==''){
                alert('Phone Number must be filled. Please Click the Back Button to Confirm.'); 
                return false;
            }
            else if(phonenum.value.length!=11){
                alert('Contact Number only consist of 11 numeric character. Please Click the Back Button to Confirm.'); 
                return false;              
            }
            else if(!phonenum.value.match(pnum)){
                alert('"Contact Number only consist of 11 numeric character. Please Click the Back Button to Confirm.'); 
                return false;                 
            }

            
           
            return true;

        }

    </script>

</body>
</html>