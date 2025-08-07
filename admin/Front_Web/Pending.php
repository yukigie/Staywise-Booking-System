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

    <title>Stay Wise</title>

    <style type="text/css">
        * {
            font-family: Arial, Helvetica, sans-family;"
        }
        .Bottom-nav {
            text-align: center;
            height: 10%;
            width: 100%;
            padding: 30px;
        }

        .Bottom-nav .menu {
            display: inline-block;
        }

        .Bottom-nav .Use {
            color: #333;
            text-decoration: none;
            font-size: 25px;
            margin-left: 30px;
            padding-bottom: 10px;
            border-bottom: 3px solid #BB9155;
        }

        .Bottom-nav .Unuse {
            color: #333;
            text-decoration: none;
            font-size: 25px;
            margin-left: 30px;
            padding-bottom: 10px;
        }

        .Bottom-nav .navbar {
            display: inline-block;
            margin-left: 30px;
        }

        .Bottom-nav .navbar button {
            color: #333;
            font-size: 25px;
        }

        .Bottom-nav .navbar button {
            border: none;
        }
    </style>

</head>
<body style="background: none;">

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


         if ( isset($_POST['paybtn']) ){


            $indate = $_POST['indate'];


            $sql = "UPDATE schedule_list SET status='Completed' WHERE email='$email' AND id='$ID' AND start_datetime='$indate'";

            $result = $connection->query($sql);

            if($result)
            {
            header('location:Pending.php');
            }
                

        }


 

?>

<!-- First/Top Navigation bar -->

<?php include 'Navigation.php';?>

<!-- Bottom Navigation bar -->
<div class="Bottom-nav">
    
    <div class="menu">
    <a href="Upcoming.php" class="Unuse">Upcoming</a>
    <a href="Cancelled.php" class="Unuse">Cancelled</a>
    <a href="Pending.php" class="Unuse">Completed</a>
</div>




    

<!-- (Recent Properties) Cards -->

<center>
<div class="container1" style="position: absolute; margin-top: 60px; width: 100%;">
    <div class="row justify content-center">

        <?php

                $query = "SELECT * FROM tbl_property AS p JOIN schedule_list AS f ON p.Title = f.title WHERE f.email = '$email' AND f.status = 'Completed'";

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
                            <span class="card-text">&nbsp;<?php echo $row['Address']; ?></span>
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

            else {
                echo '<h6>No Completed Appointments</h6>';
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

<!--    </center>

</div> -->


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
        // JavaScript code to handle class toggling
        document.addEventListener('DOMContentLoaded', function () {
            const navLinks = document.querySelectorAll('.menu a');

            // Retrieve the last clicked link from localStorage
            const activeLink = localStorage.getItem('activeLink');

            if (activeLink) {
                // Remove 'Use' class from all links and add 'Unuse' class
                navLinks.forEach(link => {
                    link.classList.remove('Use');
                    link.classList.add('Unuse');

                    // Add 'Use' class to the last clicked link
                    if (link.href === activeLink) {
                        link.classList.remove('Unuse');
                        link.classList.add('Use');
                    }
                });
            }

            navLinks.forEach(link => {
                link.addEventListener('click', function () {
                    // Remove the 'Use' class from any currently active link
                    document.querySelectorAll('.menu a.Use').forEach(activeLink => {
                        activeLink.classList.remove('Use');
                        activeLink.classList.add('Unuse');
                    });

                    // Add the 'Use' class to the clicked link
                    this.classList.remove('Unuse');
                    this.classList.add('Use');

                    // Store the clicked link's href in localStorage
                    localStorage.setItem('activeLink', this.href);
                });
            });
        });
        </script>




</body>
</html>