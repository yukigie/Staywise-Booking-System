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
    <link rel="stylesheet" type="text/css" href="style.css">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">

	<title>Notifications</title>

</head>
<body style="background: #FFFF;">


	

<!-- Navigation -->

	<?php include 'Navigation.php';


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


  if(isset($_POST['del_notif']))
    {   

        $ID=$_POST['ID_notif'];


    do {

        $query = "UPDATE tbl_notification 
        SET Active=0 WHERE ID=$ID";


        $query_run = mysqli_query($connection, $query);


    } while (false);
   }


    ?>

<h3 style="margin-top: 2%; margin-left: 20%; opacity: .8;">Notifications</h3>

<center>
<div class="notif-container">

 <form action="Notifications.php" method="POST">

    <button name="del_notif" id="del_notif">

    <?php

    $query = "SELECT * FROM tbl_notification WHERE Email ='$email'";
    $query_run = mysqli_query($connection, $query);
    $check_data = mysqli_num_rows($query_run) > 0;

    if($check_data)
    {

        while($row = mysqli_fetch_assoc($query_run))
        {


        $timestamp = $row['Time']; // Assuming $row is the fetched row

        // Format timestamp
        $formatted_time = date("h:i A", strtotime($timestamp));

    ?>
    <div class="content">

        <div class="details">

            <input type="hidden" name="ID_notif" id="ID_notif" value="<?php echo $row['ID']; ?>">

            <h6><?php echo $row['Notif_Name']; ?><span><?php echo $formatted_time; ?></span></h6>

            <p><?php echo $row['Message']; ?></p>
        </div>
            <hr>
    </div>

        <?php

        }
    }

    ?>

</button>

</form>

    </div>
</center>


<!-- scripts -->
 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
    <script src="js/calculator.js"></script>


</body>
</html>