<?php

require 'db_con.php';

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="img/logo.png">
    <link rel="stylesheet" type="text/css" href="style.css">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">

	<title>Contact</title>

<!-- Internal CSS for Contact Page -->
    <style>
        .contacts {
            background-color: #9B7339; 
            box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px; 
            color: #ffffff; 
            padding: 50px 30px 50px 30px;
        }
        .contacts .add {
            padding: 20px 20px 20px 70px;
        }
        .contacts .add i {
            position: absolute;
            font-size: 35px;
            margin-left: -50px;
            margin-top: 2px;
        }
        .contacts .add h5 {
            margin-top: 20px;
            margin-left: 5px;
        }
        .feedback hr {
            border: 3px solid #99723B;
            border-radius: 5px;
            width: 16%;
            margin-left: 42%;
            margin-top: -2px;
            opacity: 1;
            position: relative;
            display: inherit;
        }
        .feedback .hr2 {
            width: 12%;
            margin-left: 44%;
        }
        #PlainForm input,
        #PlainForm textarea  {
          box-shadow: 0 0 2px 0 #222222;
          transition: .2s;
        }

        #PlainForm input:focus, 
        #PlainForm textarea:focus {
          border-radius: 5px;
          border-color: #97D9FD;
          box-shadow: 0 0 2px 2px #97D9FD;
        }
        .feedback button {
            float: right;
            margin-right: 10px;
        }
    </style>

</head>
<body style="background: #FFFF; overflow-x: hidden;">


<!-- Navigation -->

	<?php include 'Navigation.php';?>

<div class="row" style="font-family: 'Inter';">

     <?php

                $query = "SELECT * FROM tbl_socials";
                $query_run = mysqli_query($connection, $query);
                $check_data = mysqli_num_rows($query_run) > 0;

                if($check_data)
                {

                    while($row = mysqli_fetch_assoc($query_run))
                    {
        ?>


	<div class="col-lg-4" style="padding: 50px 30px 30px 10px;">
		<div class="contacts">
            <h2><strong>Contacts</strong></h2>
            <div class="add">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <h2>Address</h2>
                <h5><?php echo $row['Address']; ?></h5>
            </div>
             <div class="add">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <h2>Call us</h2>
                <h5><?php echo $row['Number']; ?></h5>
            </div>
             <div class="add">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <h2>Email Address</h2>
                <h5 style="text-transform: lowercase;"><?php echo $row['Email']; ?></h5>
            </div>
             <div class="add">
                <i class="fa fa-share-alt" aria-hidden="true"></i>
                <h2>Socials</h2>
                <h5><?php echo $row['Socials']; ?></h5>
            </div>
        </div>
	</div>


     <?php
                }
            }
           
            ?>

    <div class="col-lg-8" style="padding: 40px; justify-content: center; text-align: center;">
        <div class="feedback">
            <h1>Get In Touch</h1>
            <hr>
            <hr class="hr2">


        <form action="Add_contact.php" method="POST" autocomplete="off" id="PlainForm" onsubmit="return validation_contact()">
             <div class="row" style="padding: 20px;">
               
                     <div class="col-lg-6">
                        <div class="form-group">
                            <input type="text" name="Full_Name" id="Full_Name" class="form-control" style=" font-size: 17px;" placeholder="* Enter Full Name" required>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <input type="text" name="Email" id="Email" class="form-control" style=" font-size: 17px; text-transform: lowercase;" placeholder="* Enter Email Address" required>
                        </div>
                    </div>

                    <div class="col-lg-6" style="margin-top: 30px;">
                        <div class="form-group">
                            <input type="text" name="Phone" id="Phone" class="form-control" style=" font-size: 17px;" placeholder="* Enter Phone Number" required>
                        </div>
                    </div>

                    <div class="col-lg-6" style="margin-top: 30px;">
                        <div class="form-group">
                            <input type="text" name="Subject" id="Subject" class="form-control" style=" font-size: 17px;" placeholder="* Enter Subject" required>
                        </div>
                    </div>

                    <div class="col-lg-12" style="margin-top: 40px;">
                        <div class="form-group">
                            <textarea type="text" name="Message" id="Message" class="form-control" style=" font-size: 17px;" rows="12" placeholder="* Your Message & Feedbacks Here...." required></textarea>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button class="calculate-btn" role="submit"><span class="text" onclick="validation_contact()">Submit</span></button>
                    </div>



            </div>
        </form>
        </div>
    </div>
</div>



<!-- scripts -->
 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>

<script>
        function validation_contact(){
            var email=document.forms['PlainForm']['Email'];
            var phonenum=document.forms['PlainForm']['Phone'];

            var vemail=/^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var letters=/^[a-zA-Z ]*$/;
            var pnum=/[0-9]/;
            var plet=/([a-z].*[A-Z])/;
            

             //EMAIL
             if(!email.value.match(vemail)){
                alert('Input valid Email Address.'); 
                return false;                
            }

            
            //CONTACT NUMBER
            if(phonenum.value.length!=11){
                alert('Contact Number only consist of 11 numeric character.'); 
                return false;              
            }
            else if(!phonenum.value.match(pnum)){
                alert('"Contact Number only consist of 11 numeric character.'); 
                return false;                 
            }
           
            return true;

        }

    </script>


</body>
</html>