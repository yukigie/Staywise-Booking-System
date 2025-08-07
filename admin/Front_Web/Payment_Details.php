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
    <link rel="stylesheet" type="text/css" href="style1.css">

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>

	<title>Payment Details</title>

  <style>
    .calculate-btn {
      width: 100%;
      margin-left: 10px;
      cursor: not-allowed;
      opacity: 0.5;
    }


    :root {
      --omrs-color-ink-lowest-contrast: rgba(47, 60, 85, 0.18);
      --omrs-color-ink-low-contrast: rgba(60, 60, 67, 0.3);
      --omrs-color-ink-medium-contrast: rgba(19, 19, 21, 0.6);
      --omrs-color-interaction: #1e4bd1;
      --omrs-color-interaction-minus-two: rgba(73, 133, 224, 0.12);
      --omrs-color-danger: #b50706;
      --omrs-color-bg-low-contrast: #eff1f2;
      --omrs-color-ink-high-contrast: #121212;
      --omrs-color-bg-high-contrast: #ffffff;
      
    }
    /** END: Non Openmrs CSS **/
    div.omrs-input-group {
      margin-bottom: 1.5rem;
      position: relative;
      width: 20.4375rem;
    }

    /* Input */
    .omrs-input-underlined > input,
    .omrs-input-filled > input {
      border: none;
      border-bottom: 0.125rem solid var(--omrs-color-ink-medium-contrast);
      width: 100%;
      height: 3rem;
      font-size: 1.0625rem;
      padding-left: 0.875rem;
      line-height: 147.6%;
      padding-top: 0.825rem;
      padding-bottom: 0.5rem;
      box-shadow: none;
      position: relative;
      z-index: 2;
      background: transparent;
    }

    .omrs-input-underlined > input:focus,
    .omrs-input-filled > input:focus {
      outline: none;
    }

    .omrs-input-underlined > .omrs-input-label,
    .omrs-input-filled > .omrs-input-label {
      position: absolute;
      top: 0.9375rem;
      left: 0.875rem;
      line-height: 147.6%;
      color: var(--omrs-color-ink-medium-contrast);
      transition: top .2s, font-size .2s;
    }

    .omrs-placeholder {
      position: absolute;
      top: 0.9375rem;
      left: 0.875rem;
      line-height: 147.6%;
      color: var(--omrs-color-ink-medium-contrast);
      pointer-events: none;
      transition: opacity .2s, top .2s;
      opacity: 0;
      z-index: 1;
    }

    .omrs-input-filled > input:focus + .omrs-input-label,
    .omrs-input-filled > input:valid + .omrs-input-label,
    .omrs-input-filled > input:not(:placeholder-shown) + .omrs-input-label {
      top: 0;
      font-size: 0.9375rem;
      color: var(--omrs-color-interaction);
    }

    .omrs-input-filled > input:focus ~ .omrs-placeholder,
    .omrs-input-filled > input:not(:placeholder-shown) ~ .omrs-placeholder {
      opacity: 1;
      top: 2.5rem; /* Adjust based on your layout */
    }

    .omrs-input-underlined > svg,
    .omrs-input-filled > svg {
      position: absolute;
      top: 0.9375rem;
      right: 0.875rem;
      fill: var(--omrs-color-ink-medium-contrast);
    }

    .omrs-input-underlined > input:hover,
    .omrs-input-filled > input:hover {
      background: var(--omrs-color-interaction-minus-two);
      border-color: var(--omrs-color-ink-high-contrast);
    }

    .omrs-input-underlined:not(.omrs-input-danger) > input:focus,
    .omrs-input-filled:not(.omrs-input-danger) > input:focus {
      border-color: var(--omrs-color-interaction);
    }

    .omrs-input-underlined:not(.omrs-input-danger) > input:focus ~ svg,
    .omrs-input-filled:not(.omrs-input-danger) > input:focus ~ svg {
      fill: var(--omrs-color-ink-high-contrast);
    }

       /** DISABLED **/
    .omrs-input-underlined > input:disabled,
    .omrs-input-filled > input:disabled {
      background: var(--omrs-color-bg-low-contrast);
      cursor: not-allowed;
    }

    .omrs-input-underlined > input:disabled + .omrs-input-label,
    .omrs-input-filled > input:disabled + .omrs-input-label,
    .omrs-input-underlined > input:disabled ~ .omrs-input-helper,
    .omrs-input-filled > input:disabled ~ .omrs-input-helper {
      color: var(--omrs-color-ink-low-contrast);
    }

    .omrs-input-underlined > input:disabled ~ svg,
    .omrs-input-filled > input:disabled ~ svg {
      fill: var(--omrs-color-ink-low-contrast);
    }

    #appointmodal .modal-content {
        padding: 20px;
    }
    #appointmodal .modal-content p {
        text-transform: none;
    }
    #appointmodal #modalButton{
        color: #333;
        float: right;
    }
    #appointmodal #modalButton:hover {
        color: #fff;
    }
    #appointmodal i {
        color: green;
        font-size: 85px;
        margin-top: -10px;
        margin-bottom: 0px;
    }

    #paymentmodal .modal-content {
        padding: 20px;
    }
    #paymentmodal .modal-content p {
        text-transform: none;
    }
    #messagemodal #about-btn {
        padding: 10px 15px 10px 15px;
        border: none;
        background-color: #BB9155;
        color: #fff;
        margin-top: 20px;
        float: right;
        border-radius: 5px;
    }
    #messagemodal #about-btn:hover {
        background-color: #333;
    }

    .payment-cont #msgbtn {
        padding: 5px; 
        background-color: transparent; 
        border: 2px solid #BB9155; 
        color: #333; 
        border-radius: 8px;
    }
    .payment-cont #msgbtn:hover {
        background-color: lightgray; 
   }
   .payment-cont #msgbtn1 {
        padding: 5px; 
        background-color: transparent; 
        border: 2px solid #BB9155; 
        color: #333; 
        border-radius: 8px;
    }
    .payment-cont #msgbtn1:hover {
        background-color: lightgray; 
   }


  </style>



</head>
<body style="background: #FFFF; overflow-x: hidden;">


<!-- Navigation -->

	<?php include 'Navigation.php';?>


  <!-- Insert Details Modal (Bootstrap MODAL) -->

  <div id="review_modal" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
          <div class="modal-header">

             <?php

                $query = "SELECT * FROM schedule_list WHERE id = '$ID' AND email = '$email' AND status = 'Upcoming'";

                $query_run = mysqli_query($connection, $query);
                $check_data = mysqli_num_rows($query_run) > 0;

                if($check_data)
                {

                    while($row = mysqli_fetch_assoc($query_run))
                    {
        ?>

            <h5 class="modal-title"><?php echo $row['title']; ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">

             <input type="hidden" name="propname" id="propname" value="<?php echo $row['title']; ?>">
             <input type="hidden" name="email" style="text-transform: lowercase;" id="email" value="<?php echo $row['email']; ?>">

                <div class="form-group">
                  <p>Username</p>
                    <input type="text" name="user_name" id="user_name" class="form-control" style="box-shadow: none;" value="<?php echo $row['first_name']; ?>" />
                </div>
                <div class="form-group">
                  <p>Feedback</p>
                    <textarea name="user_review" id="user_review" class="form-control" placeholder="Type Review Here" rows="7"></textarea>
                </div>

                <center><label style="font-size: 18px; color: var(--yellow3);"> Please Rate Your Overall Experience Here </label></center>
                
            <h4 class="text-center mt-2 mb-4">
              <i class="fas fa-star star-light submit_star mr-1" id="submit_star_1" data-rating="1"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_2" data-rating="2"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_3" data-rating="3"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_4" data-rating="4"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_5" data-rating="5"></i>
            </h4>
            
            <div class="form-group text-center mt-4">
              <button type="button" class="btn btn-warning" id="save_review" onclick="Enablebtn()" style="background-color: #A8742A; color: white;">Submit</button>
            </div>


             <?php
                }
            }
           
            ?>

          </div>
      </div>
    </div>
</div>


<!-- Confirm Payment Modal (Bootstrap MODAL) -->

    <div class="modal fade" id="paymentmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="padding-top: 0px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal">
                
                 <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: #333; background-color: transparent; border: none; text-align: right; margin-top: -20px;">
                        <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                    </button>

              
                    <div class="modal-body content-center" style="text-align: center; padding: 1px 1px 1px 1px;">

                 

                <div class="form-group">
                  <p style="float: left; font-weight: 600;">Subject</p>
                    <input type="text" name="user_name" id="user_name" class="form-control" style="box-shadow: none;" placeholder="Type Subject Here" />
                </div>
                <div class="form-group">
                  <p style="float: left; font-weight: 600;">Message</p>
                    <textarea name="user_review" id="user_review" class="form-control" placeholder="Type Message Here" rows="7"></textarea>
                </div>
                 
                        <a href="#"><button class="search-btn" id="search-btn" name="search-btn" type="Submit" form="notif-form" style="float: right;"><span class="text" style="color: #333;">Send&nbsp;<i class="fa fa-arrow-right" aria-hidden="true"></i></span></button></a>


                    </div>


                    </div>
                     


            </div>
        </div>


<!-- Verfied Payment Modal (Bootstrap MODAL) -->

     <div class="modal fade" id="appointmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="padding-top: 0px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: #333; background-color: transparent; border: none; text-align: right; margin-top: -20px;">
                    <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                </button>
                <div class="modal-body content-center" style="text-align: center; padding: 1px 1px 1px 1px;">
                    <h5 id="modalMessage" style="margin-bottom: 30px; margin-top: 20px; color: #333;"></h5>

                    <i class="fa fa-check-circle" aria-hidden="true"></i>

                    <h6 id="modalMessage" style="margin-bottom: 30px; margin-top: 20px; color: #333;">Now Click the <span style="text-decoration: underline;">Confirm And Pay!</span> Button to proceed for your booking</h6>

                    <button class="search-btn" id="modalButton" name="modalButton" role="button" data-bs-dismiss="modal" onclick="Enablebtn()"><span class="text">Done</span></button>
                </div>
            </div>
        </div>
    </div>




  <div class="row">

    <div class="col-md-6" style="padding: 20px;">

    <a href="Upcoming.php" style="text-decoration: none; color: #333;"><h3 style="margin-top: 4%; margin-left: 20%; opacity: .8;">< Reservation Details</h3></a>

    <div class="container2" style="position: relative; margin-left: 2%; font-family: Arial, Helvetica, sans-family; padding: 60px 40px 50px 40px; background-color: #fff;">

      <h4 class="top-title">Your Trip <i class="fa fa-plane" aria-hidden="true"></i></h4>
        <hr> <hr class="hr2">

     <div class="row">

            <div class="col-lg-6 col-md-12">

               <?php

                $query = "SELECT * FROM schedule_list WHERE id = '$ID' AND email = '$email' AND status = 'Upcoming'";

                $query_run = mysqli_query($connection, $query);
                $check_data = mysqli_num_rows($query_run) > 0;

                if($check_data)
                {

                    while($row = mysqli_fetch_assoc($query_run))
                    {
        ?>

              <h6>Check In Date</h6>
                <div class="inputWithIcon inputIconBg" style="margin-top: -20px;">
                  <input type="text" class="loan-amount" id="check-in" placeholder="Property Price" value="<?php echo $row['start_datetime']; ?>" style="width: 90%;" Disabled>
                  <i class="fa fa-calendar fa-lg fa-fw" aria-hidden="true"></i>
                </div>
            </div>

            <div class="col-lg-6 col-md-12">
               <h6>Check Out Date</h6>
                <div class="inputWithIcon inputIconBg" style="margin-top: -20px; margin-bottom: 20px;">
                  <input type="text" class="loan-tenure" id="check-out" value="<?php echo $row['end_datetime']; ?>" placeholder="Duration Year" style="width: 90%;" Disabled>
                  <i class="fa fa-calendar fa-lg fa-fw" aria-hidden="true"></i>
                </div>
            </div>

          

            <div class="col-lg-12 col-md-12">

              <h6>Guest</h6>
                <div class="inputWithIcon inputIconBg" style="margin-top: -20px; display: none;">
                  <input type="text" class="interest-rate" id="interest_rate" value="<?php echo $row['end_datetime']; ?>" placeholder="Interest Rate" style="width: 95%;" Disabled>
                  <i class="fa fa-users fa-lg fa-fw" aria-hidden="true" style="margin-top: 23px;"></i>
                </div>

                 <div id="guestSelect" class="guest-select" style="margin-left: 11px; border: solid 1px gray; padding: 12px; width: 95%; border-radius: 5px; box-shadow: 0 4px 3px rgba(0,0,0,.5);"><i class="fa fa-users" aria-hidden="true" style="margin-right: 10px; font-size: 22px; color: #aaa;"></i><?php echo $row['Guest']; ?></div>

            </div>

             <?php
                }
            }
           
            ?>

            </div>

         
         <div class="payment-cont" style="margin-top: 30px;">

            <form style="padding: 10px;" method="POST" action="process_payment1.php" id="paymentForm" autocomplete="off">

        <h5 class="top-title" style="display: inline-block;">Give Us Your Feedback</h5>
        <hr class="hr2" style="margin-top: 5px;">
        <div class="req-msg" style="padding: 10px;">
            <h6 style="font-weight: 700;">Rate Your StayWise Experience Here.</h6>
            <p>Leaving feedback after your stay helps both hosts and future guests. Your reviews guide hosts in improving their services and assist future guests in making informed decisions. By sharing your experience, you contribute to a better, more reliable StayWise community.</p>

            <button type="button" id="msgbtn">Submit your Feedback</button>

            <button type="button" id="msgbtn1" style="display: block; margin-top: 20px;">Message Host</button>
        </div>
    </form>
            
          </div>

          </div>


    </div>

       <!-- Searched Property card -->


    <div class="col-md-6" style="padding: 20px;">

<div class="container2" style="position: relative; margin-left: 2%; font-family: Arial, Helvetica, sans-family; padding: 60px 40px 50px 40px; background-color: #fff;">
  <div class="row justify content-center">

           <?php

                $query = "SELECT * FROM tbl_property WHERE Property_ID = '$ID'";

                $query_run = mysqli_query($connection, $query);
                $check_data = mysqli_num_rows($query_run) > 0;

                if($check_data)
                {

                    while($row = mysqli_fetch_assoc($query_run))
                    {
        ?>

    <div class="col-lg-4">

        <form action="Favorite.php" method="post" autocomplete="off">
      <button name="identifier" id="identifier" style="text-decoration: none; border: none; background-color: transparent;">

                <input type="hidden" name="ID" id="ID" value="<?php echo $row['Property_ID']; ?>">

                <input type="hidden" name="Ownermail" id="Ownermail" value="<?php echo $row['Featured']; ?>">

        <div class="card" style="width: 23rem;">
        <div class="txt-img">
          <label><?php echo $row['Property_Type']; ?></label>
                     <p style="float: left; margin-top: 9.5rem; margin-bottom: 5px; display: inline-block;">Per Night</p>
                    <h5 style="float: left; margin-left: -3.3rem;" id="PriceNight"><?php echo $row['Price']; ?></h5>
                   
        </div>
        <img src="property_img/<?php echo $row['Image']; ?>" width = 368 height = 235>

        <div class="card-body text-left">
          <h4 class="card-title"><?php echo $row['Title']; ?></h4>
            <i class="fa fa-map-marker" aria-hidden="true">
              <span class="card-text">&nbsp;<?php echo $row['Address']; ?></span>
            </i>
          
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
        </form>
    </div></button>



                  <?php
                }
            }
           
            ?>


           
  </div>

   <div class="computation" style="margin-top: -20px">
        <h4 class="top-title">Price Details</h4>
        <hr> <hr class="hr2">

             <div class="compute" style="margin-top: 40px; padding-left: 10px;">


               <h5 id="NightTotal" style="display: inline-block;">Per Night Total Here</h5>

                <h5 id="NumOfNights" style="display: inline-block;"> × 5 Nights</h5>

                <h5 id="total" style="display: inline-block; float: right; font-weight: 600;"></h5>

                <h5 style="">Cleaning Fee <span style="float: right; font-weight: 600;" id="cleanFee">1,500</span></h5>

                <h5 style="">StayWise Service fee <span style="float: right; font-weight: 600;" id="serveFee" >1,000</span></h5>

                <hr style="width: 100%; height: 2px; margin-top: 20px; color: #000; opacity: .3">

                <h5 id="NumOfNights" style="display: inline-block; font-weight: 600;"> Total</h5>

                <h5 id="Alltotal" style="display: inline-block; float: right; font-weight: 600;"></h5>

                <input type="text" name="nightfee" id="nightfee" style="display: none;">
                <input type="text" name="cleaningfee" id="cleaningfee" style="display: none;">
                <input type="text" name="servicefee" id="servicefee" style="display: none;">

            </div>

            <form action="Pending.php" id="notif-form" method="POST">

                <input type="hidden" name="indate" id="indate">
                <input type="hidden" name="owneremail" id="owneremail" style="text-transform: lowercase;">

         
          <button class="calculate-btn" onclick="addRedDot()" id="paybtn" name="paybtn" type="Submit" disabled><span class="text">End Reservation</span></button>

         </form>
         
      <!--  </form> -->

    </div>
  
</div>
  </div>

	

<!-- scripts -->
 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
  <script src="js/reserve_calculator5.js"></script>

  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="script.js"></script>


  <script>
    function togglePlaceholder(input) {
      const placeholder = input.nextElementSibling.nextElementSibling;
      if (input.value) {
        placeholder.style.opacity = '0';
      } else {
        placeholder.style.opacity = '1';
      }
    }
  </script>

  <!-- Insert Message Modal (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('#msgbtn1').on('click', function () {

                $('#paymentmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });

    </script>

   <!--  Payment Verification Modal (JS FUNCTION) -->

   <script>
        $(document).ready(function() {
          $('#paymentForm').on('submit', function(event) {
              event.preventDefault();

              // Clear previous error highlights
              $('input').css('border-color', '');

              $.ajax({
                  url: 'process_payment1.php',
                  type: 'POST',
                  dataType: 'json',
                  data: $(this).serialize(),
                  success: function(response) {
                      if (response.success) {
                          $('#modalMessage').text('Payment Details Verified');
                          $('#appointmodal').modal('show');
                          $('#notice').text('*You Can Now Click This Button To Proceed');
                      } else {
                          $.each(response.errors, function(key, value) {
                              $('#' + key).css('border-color', 'red');
                          });
                      }
                  },
                  error: function() {
                      alert('Error processing the request. Please try again.');
                  }
              });
          });

           // Trigger modal on about-btn click if payment is verified
            $('#about-btn').on('click', function() {
                $('#paymentForm').submit();
            });

      });

    </script>


    <!-- Changing disable into enable button for payment -->

    <script>

      function Enablebtn() {
    // Perform any additional actions here if necessary

        // Enable the button
        document.getElementById("paybtn").disabled = false;

        var checkdate = document.getElementById("check-in").value;
        var nightfees = document.getElementById("total").textContent;
        var cleanfee = document.getElementById("cleanFee").textContent;
        var servefee = document.getElementById("serveFee").textContent;
         var owner = document.getElementById("Ownermail").value;

        // Convert the text content to an integer
        var intNight = parseInt(nightfees.replace(/,/g, ''), 10);
        var intClean = parseInt(cleanfee.replace(/,/g, ''), 10);
        var intService = parseInt(servefee.replace(/,/g, ''), 10);


        // Update end_datetime only if the checkbox is checked
        if (document.getElementById("modalButton").click) {
            // Set the value of end_datetime to start_datetime
            document.getElementById("indate").value = checkdate;
            document.getElementById("nightfee").value = intNight;
             document.getElementById("cleaningfee").value = intClean;
            document.getElementById("servicefee").value = intService;
            document.getElementById("owneremail").value = owner;
        } else {
            // Clear the value of end_datetime when the checkbox is unchecked
            document.getElementById("start_datetime").value = "";
            document.getElementById("end_datetime").value = "";
        }
    }

    </script>


    <script>
    var rating_data = 0;

    $('#msgbtn').click(function(){

        $('#review_modal').modal('show');

    });

    $(document).on('mouseenter', '.submit_star', function(){

        var rating = $(this).data('rating');

        reset_background();

        for(var count = 1; count <= rating; count++)
        {

            $('#submit_star_'+count).addClass('text-warning');

        }

    });

    function reset_background()
    {
        for(var count = 1; count <= 5; count++)
        {

            $('#submit_star_'+count).addClass('star-light');

            $('#submit_star_'+count).removeClass('text-warning');

        }
    }

    $(document).on('mouseleave', '.submit_star', function(){

        reset_background();

        for(var count = 1; count <= rating_data; count++)
        {

            $('#submit_star_'+count).removeClass('star-light');

            $('#submit_star_'+count).addClass('text-warning');
        }

    });

    $(document).on('click', '.submit_star', function(){

        rating_data = $(this).data('rating');

    });

    $('#save_review').click(function(){

        var user_name = $('#user_name').val();

        var user_review = $('#user_review').val();

        var propname = $('#propname').val();

        var email = $('#email').val();

        if(user_name == '' || user_review == '' ||  propname == '' || email == '')
        {
            alert("Please Fill All Fields");
            return false;
        }
        else
        {
            $.ajax({
                url:"submit_rating.php",
                method:"POST",
                data:{rating_data:rating_data, user_name:user_name, user_review:user_review, propname:propname, email:email},
                success:function(data)
                {
                    $('#review_modal').modal('hide');

                    load_rating_data();

                    alert(data);
                }
            })
        }

    });
</script>

<script>
    $('#save_review').click(function(){

        var user_name = $('#user_name').val();

        var user_review = $('#user_review').val();


        var propname = $('#propname').val();

        var email = $('#email').val();

        if(user_name == '' || user_review == '' ||  propname == '' || email == '')
        {
            alert("Please Fill Both Field");
            return false;
        }
        else
        {
            $.ajax({
                url:"submit_rating.php",
                method:"POST",
                data:{rating_data:rating_data, user_name:user_name, user_review:user_review, propname:propname, email:email},
                success:function(data)
                {
                    $('#review_modal').modal('hide');

                    load_rating_data();

                    alert(data);
                }
            })
        }

    });

    load_rating_data();

    function load_rating_data()
    {
        $.ajax({
            url:"submit_rating.php",
            method:"POST",
            data:{action:'load_data'},
            dataType:"JSON",
            success:function(data)
            {
                $('#average_rating').text(data.average_rating);
                $('#total_review').text(data.total_review);

                var count_star = 0;

                $('.main_star').each(function(){
                    count_star++;
                    if(Math.ceil(data.average_rating) >= count_star)
                    {
                        $(this).addClass('text-warning');
                        $(this).addClass('star-light');
                    }
                });

                $('#total_five_star_review').text(data.five_star_review);

                $('#total_four_star_review').text(data.four_star_review);

                $('#total_three_star_review').text(data.three_star_review);

                $('#total_two_star_review').text(data.two_star_review);

                $('#total_one_star_review').text(data.one_star_review);

                $('#five_star_progress').css('width', (data.five_star_review/data.total_review) * 100 + '%');

                $('#four_star_progress').css('width', (data.four_star_review/data.total_review) * 100 + '%');

                $('#three_star_progress').css('width', (data.three_star_review/data.total_review) * 100 + '%');

                $('#two_star_progress').css('width', (data.two_star_review/data.total_review) * 100 + '%');

                $('#one_star_progress').css('width', (data.one_star_review/data.total_review) * 100 + '%');

                if(data.review_data.length > 0)
                {
                    var html = '';

                    for(var count = 0; count < data.review_data.length; count++)
                    {
                        html += '<div class="row mb-3">';

                        html += '<div class="col-sm-1"><div class="rounded-circle bg-danger text-white pt-2 pb-2"><h3 class="text-center">'+data.review_data[count].user_name.charAt(0)+'</h3></div></div>';

                        html += '<div class="col-sm-11">';

                        html += '<div class="card">';

                        html += '<div class="card-header"><b>'+data.review_data[count].user_name+'</b></div>';

                        html += '<div class="card-body">';

                        for(var star = 1; star <= 5; star++)
                        {
                            var class_name = '';

                            if(data.review_data[count].rating >= star)
                            {
                                class_name = 'text-warning';
                            }
                            else
                            {
                                class_name = 'star-light';
                            }

                            html += '<i class="fas fa-star '+class_name+' mr-1"></i>';
                        }

                        html += '<br />';

                        html += data.review_data[count].user_review;

                        html += '</div>';

                        html += '<div class="card-footer text-right">On '+data.review_data[count].datetime+'</div>';

                        html += '</div>';

                        html += '</div>';

                        html += '</div>';
                    }

                    $('#review_content').html(html);
                }
            }
        })
    }
</script>


</body>
</html>