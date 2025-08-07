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

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

	<title>Payment</title>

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


  </style>



</head>
<body style="background: #FFFF; overflow-x: hidden;">


<!-- Navigation -->

	<?php include 'Navigation.php';?>

  <!-- Insert Details Modal (Bootstrap MODAL) -->

    <div class="modal fade" id="messagemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="padding-top: 0px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal" style="width: 120%; margin-top: -90px; margin-left: -50px;">
                
                 <div class="modal-header" style="padding: 10px 20px 30px 20px; text-align: center; background-color: #BB9155;">

                    <h4 class="modal-title" id="exampleModalLabel">Details & Request</h4>

                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: white; background-color: transparent; border: none; margin-top: -10px;">
                        <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                    </button>

                    <hr> 
                    <hr class="hr2">
                </div>

              
                <div class="modal-body" style="text-align: left; padding: 20px;">

                 <form>

                <h6 style="margin-bottom: 10px; margin-top: 30px; color: #333;">Phone:</h6>

                <div class="form-group">
                    <textarea rows="1" name="int-phone" id="int-phone" class="form-control Content" style required></textarea>
                 </div>

                 <h6 style="margin-bottom: 10px; margin-top: 30px; color: #333;">Message:</h6>

                <div class="form-group">
                    <textarea rows="3" name="int-add" id="int-add" class="form-control Content" required></textarea>
                 </div>
       
                        <button type="submit" class="" id="about-btn" name="about-btn" role="button" form="paymentForm" data-bs-dismiss="modal"><span class="text">Submit</span></button>
                </form>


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

                 

                <h5 style="margin-bottom: 30px; margin-top: 20px; color: #333;">Your Payment has been Confirmed. Thank You for booking with us!</h5>

                <p style="margin-top: -20px;">This will redirect you to Another page.</p>

                 
                        <a href="Appointment.php"><button class="search-btn" id="search-btn" name="search-btn" type="Submit" form="notif-form"><span class="text" style="color: #333;">Proceed&nbsp;<i class="fa fa-arrow-right" aria-hidden="true"></i></span></button></a>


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

    <a href="Appointment.php" style="text-decoration: none; color: #333;"><h3 style="margin-top: 4%; margin-left: 20%; opacity: .8;">< Confirm & Pay</h3></a>

    <div class="container2" style="position: relative; margin-left: 2%; font-family: Arial, Helvetica, sans-family; padding: 60px 40px 50px 40px; background-color: #fff;">

      <h4 class="top-title">Your Trip <i class="fa fa-plane" aria-hidden="true"></i></h4>
        <hr> <hr class="hr2">

     <div class="row">

            <div class="col-lg-6 col-md-12">

               <?php

                $query = "SELECT * FROM schedule_list WHERE id = '$ID' AND email = '$email' AND status = 'Pending'";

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
                  <input type="date" class="interest-rate" id="interest_rate" value="<?php echo $row['end_datetime']; ?>" placeholder="Interest Rate" style="width: 95%;" Disabled>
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

          <h5 class="top-title" style="display: inline-block;">Pay With</h5>
          <h6 style="display: inline-block; float: right; margin-top: 5px;">credit or debit card &nbsp;<i class="fa fa-credit-card-alt" aria-hidden="true"></i></h6>

        <hr class="hr2" style="margin-top: 5px;">

       

            <form style="padding: 10px;" method="POST" action="process_payment1.php" id="paymentForm" autocomplete="off">
        <div class="row">
            <div class="col-md-12">
                <div class="omrs-input-group">
                    <label class="omrs-input-filled">
                        <input required style="width: 214%; margin-top: 10px;" name="card_number" id="card_number" placeholder="" oninput="togglePlaceholder(this)">
                        <span class="omrs-input-label">Card Number</span>
                        <span class="omrs-placeholder" style="margin-top: -10px;">0000 0000 0000 0000</span>
                    </label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="omrs-input-group">
                    <label class="omrs-input-filled">
                        <input required style="margin-top: 10px;" name="expiration" id="expiration" placeholder="" oninput="togglePlaceholder(this)">
                        <span class="omrs-input-label">Expiration</span>
                        <span class="omrs-placeholder" style="margin-top: -10px;">MM/YY</span>
                    </label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="omrs-input-group">
                    <label class="omrs-input-filled">
                        <input required style="margin-top: 10px;" name="cvv" id="cvv" placeholder="" oninput="togglePlaceholder(this)">
                        <span class="omrs-input-label">CVV</span>
                        <span class="omrs-placeholder" style="margin-top: -10px;">1234</span>
                    </label>
                </div>
            </div>
            <div class="col-md-12">
                <div class="omrs-input-group">
                    <label class="omrs-input-filled">
                        <input required style="width: 214%; margin-top: 10px;" name="zip_code" id="zip_code" placeholder="" oninput="togglePlaceholder(this)">
                        <span class="omrs-input-label">Zip Code</span>
                        <span class="omrs-placeholder" style="margin-top: -10px;"></span>
                    </label>
                </div>
            </div>
        </div>
        <h5 class="top-title" style="display: inline-block;">Required for your trip</h5>
        <hr class="hr2" style="margin-top: 5px;">
        <div class="req-msg" style="padding: 10px;">
            <h6 style="font-weight: 700;">Message The host</h6>
            <p>Share why you're traveling, who's coming with you, and what you love about the space.</p>

            <button type="button" id="msgbtn">Add here & Submit your Payment</button>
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

        <form action="Add_payment.php" id="notif-form" method="POST">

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
                <input type="text" name="indate" id="up-date" style="display: none;">
                <input type="text" name="owneremail" id="owneremail" style="text-transform: lowercase; display: none;">

            </div>

         </form>

         <!--  <form action="Add_notif.php" method="POST"> -->

         <button class="calculate-btn" onclick="addRedDot()" id="paybtn" disabled><span class="text">Confirm And Pay!</span></button>

      <!--  </form> -->

         <p style="font-size: 15px; margin-top: 20px;" id="notice">*Please Add Your Payment Details First</p>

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

            $('#msgbtn').on('click', function () {

                $('#messagemodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });

    </script>

    <!-- Confirm Payment Modal (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('#paybtn').on('click', function () {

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
            document.getElementById("up-date").value = checkdate;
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


</body>
</html>