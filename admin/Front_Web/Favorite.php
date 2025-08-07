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

	<title>Favorites</title>

</head>
<body style="background: #FFFF;">


	

<!-- Navigation -->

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

    ?>

<div class="img-header" style="font-family: 'Inter';">

	<div class="contents">
		<h1>FAVORITES</h1>
		<h5 style="float: right;"><a href="Homepage.php">HOME</a> &nbsp;> &nbsp;<span>FAVORITES</span></h5>
	</div>
</div>

<!-- Searched Property card -->


<div class="container2" style="position: relative; margin-left: 2%; font-family: Arial, Helvetica, sans-family; padding: 60px 40px 50px 40px; background-color: #fff;">
	<div class="row justify content-center">

           <?php

                $query = "SELECT * FROM tbl_property AS p JOIN tbl_favorite AS f ON p.Property_ID = f.ID WHERE Email = '$email'";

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

				<div class="card" style="width: 23rem;">
				<div class="txt-img">
					<label><?php echo $row['Property_Type']; ?></label>
                     <p style="float: left; margin-top: 9.5rem; margin-bottom: 15px; display: inline-block;">Per Night</p>

                      <?php 
                        $value = $row['Price'];

                        // Format the integer value with commas
                        $formattedValue = number_format($value);

                        echo "<h5 style='float: left; margin-left: -3.3rem;'>$formattedValue</h5>";

                     ?>
                    
                   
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
	
</div>

<!-- scripts -->
 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
    <script src="js/calculator.js"></script>


<!-- VIEW POP UP FORM (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('.calculate-btn').on('click', function () {

                $('#viewmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                // console.log(data);

                // $('#view_id').val(data[0]);
                // $('#up-jname').val(data[1]);
                // $('#exampleModalLabel').val(data[1]);
                // $('#up-jemail').val(data[6]);
                // $('#up-japplied').val(data[4]);
                // $('#up-jnum').val(data[3]);
                // $('#up-japply').val(data[5]);
                // $('#up-jstatus').val(data[7]);
                // $('#up-jadd').val(data[8]);
                // $('#up-jdocs').val(data[9]);
            });
        });
    </script>

</body>
</html>