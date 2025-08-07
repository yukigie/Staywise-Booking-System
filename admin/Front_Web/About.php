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

	<title>About</title>

<!-- Internal CSS for About Page -->
    <style>
       .about {
        background-color: white;
       }
       .about .content {
        padding: 50px 30px 30px 50px; 
        background-color: rgba(255,255,255,0.4);
        width: 60%;
        position: relative;
       }
       .about .content hr {
            border: 3px solid #99723B;
            border-radius: 5px;
            width: 17%;
            margin-top: -2px;
            opacity: 1;
            position: relative;
            display: inherit;
        }
        .about .content .hr2 {
            width: 12%;
        }
        .about h5 {
            margin-left: 30px;
            margin-top: 30px;
            font-weight: 400;
        }

        .about .side-img {
            position: absolute;
            margin-left: 50%;
        }
        .about .side-img img {
            width: 77%;
            margin-left: 25%;
            margin-top: 110px;
        }

        @media(max-width: 720px) {

        .about .side-img {
            position: absolute;
            margin-left: 0%;
        }
         .about .side-img img {
            margin-left: 20%;
            margin-top: 280px;
        }

        .about .content {
            width: 100%;
            padding-left: 20px;
       }
     }
    </style>

</head>
<body style="background: #FFFF; overflow-x: hidden;">


<!-- Navigation -->

	<?php include 'Navigation.php';?>

	<div class="about">

        <div class="side-img">
            <img src="img/abt_img.png">
        </div>

		<div class="content">
            <h1>About</h1>
            <hr>
            <hr class="hr2">

            <?php

                $query = "SELECT * FROM tbl_about";
                $query_run = mysqli_query($connection, $query);
                $check_data = mysqli_num_rows($query_run) > 0;

                if($check_data)
                {

                    while($row = mysqli_fetch_assoc($query_run))
                    {
            ?>


            <h5><?php echo $row['About']; ?></h5>
        </div>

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



</body>
</html>