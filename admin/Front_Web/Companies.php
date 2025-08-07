<?php

require 'db_con.php';

session_start();

   $ID = $_SESSION['ID'];
   $_SESSION['ID'] = $ID;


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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

	<title>Companies</title>

</head>
<body style="background: #FFFF;">

    <?php

            if($_SERVER['REQUEST_METHOD']=='POST'){
        if (isset($_POST['identifier'])) {

            $com_name=$_POST['com_name'];

            $res = mysqli_query($connection, "SELECT * FROM tbl_company WHERE Company_Name='$com_name'");

          while($row=mysqli_fetch_assoc($res)){

           $_SESSION['com_name'] = $com_name;

            }

          }
        }


?>


<!-- Navigation -->

	<?php include 'Navigation.php';?>


<div class="collapsible-com">


        <?php

                $query = "SELECT * FROM tbl_company";
                $query_run = mysqli_query($connection, $query);
                $check_data = mysqli_num_rows($query_run) > 0;

                if($check_data)
                {

                    while($row = mysqli_fetch_assoc($query_run))
                    {
        ?>


	 <input type="radio" name="collapse" id="collapsible-com-head">

        <div class="img-header" style="font-family: 'Inter'; margin-bottom: 20px;">

        <form action="Companies.php" method="post" autocomplete="off">

    
        	<div class="contents">

              
                 <input type="hidden" name="ID" id="ID" value="<?php echo $row['Company_ID']; ?>">

              <button name="identifier" id="identifier" style="text-decoration: none; border: none; background-color: transparent;">

        		<input type="hidden" name="com_name" id="com_name" value="<?php echo $row['Company_Name']; ?>">

                 <h1><?php echo $row['Company_Name']; ?></h1>

                 
            </button>

        		<label for="collapsible-com-head" class="collapsible-com-label"> AVAILABLE PROPERTIES</label>

    </div>
</form>

        </div>

  
	<div class="collapsible-text-com content-center">

 <!-- COMPANY NAME card -->

<div class="container2" style="position: relative; margin-left: 5%; font-family: Arial, Helvetica, sans-family; padding: 60px 40px 50px 40px; background-color: #fff;">
	<div class="row justify content-center">

           <?php

                $query = "SELECT * FROM tbl_property WHERE Company_Name ='$com_name'";
                $query_run = mysqli_query($connection, $query);
                $check_data = mysqli_num_rows($query_run) > 0;

                if($check_data)
                {

                    while($row = mysqli_fetch_assoc($query_run))
                    {
        ?>

        <input type="hidden" name="ID" id="ID" value="<?php echo $row['Property_ID']; ?>">

		<div class="col-lg-4 col-sm-6">
				<div class="card" style="width: 23rem;">
				<div class="txt-img">
					<label><?php echo $row['Status']; ?></label>
                    <h5><?php echo $row['Price']; ?></h5>
                    <p><?php echo $row['Area_Size']; ?> Sqmeter</p>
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

						<i class="fa fa-calendar" aria-hidden="true" style="display: inline; padding-left: 60px; float: right;">
							<span class="card-text">&nbsp;<?php echo $row['date']; ?></span>
						</i>
						
				</div>

			</div>
        </div>


     <?php
                }
            }
           
            ?>


    </div>
</div>


    </div>


     <?php
                }
            }
           
            ?>

</div>

<!-- <div class="accordion accordion-flush" id="accordionFlushExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingOne">
      <button class="accordion-button collapsed img-header" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">

        <form action="Companies.php" method="post" autocomplete="off">

    
            <div class="contents">

              
                 <input type="hidden" name="ID" id="ID" value="<?php echo $row['Company_ID']; ?>">

                <input type="hidden" name="com_name" id="com_name" value="<?php echo $row['Company_Name']; ?>">

                 <h1><?php echo $row['Company_Name']; ?></h1> -->

                <!--    <button name="identifier" id="identifier" style="text-decoration: none; border: none; background-color: transparent;">
 -->

                <!-- <label for="collapsible-com-head" class="collapsible-com-label"># AVAILABLE PROPERTIES</label>
 -->
           <!--  </button> -->
   <!--  </div>
</form>

      </button>
    </h2>

</div>
</div> -->

</body>
</html>