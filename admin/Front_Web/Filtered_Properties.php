<?php

require 'db_con.php';

session_start();

$House_Type = $_SESSION['House_Type'];
$guests = $_SESSION['guests'];
$search = $_SESSION['search'];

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

	<title>Properties</title>

</head>
<body style="background: #FFFF;">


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


	<!-- VIEW POP UP FORM (Bootstrap MODAL) -->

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

<!-- Navigation -->

	<?php include 'Navigation.php';?>

    <div class="img-header" style="font-family: 'Inter';">

    <div class="contents">
        <h1>SEARCHED PROPERTY</h1>
        <h5><a href="Homepage.php">HOME</a> &nbsp;> &nbsp;<span style="font-size: 18px; cursor: text;"><?php echo $_SESSION["House_Type"]; ?>&nbsp;<span style="color: white;">•</span>&nbsp;<?php echo $_SESSION["guests"]; ?>&nbsp;<span style="color: white;">•</span>&nbsp;<?php echo $_SESSION["search"]; ?></span></h5>
    </div>
</div>

s
<!-- Searched Property card -->

<div class="container2" style="position: relative; margin-left: 1%; font-family: Arial, Helvetica, sans-family; padding: 60px 40px 50px 40px; background-color: #fff;">
	<div class="row justify content-center">

         <?php

                if ($House_Type != "" && $guests != "" && $search != "") {

                        $query = "SELECT * FROM tbl_property WHERE Property_Type ='$House_Type' AND BHK ='$guests' AND City ='$search'";
                    }

                else if ($House_Type != "" && $guests != "") {

                    $query = "SELECT * FROM tbl_property WHERE Property_Type ='$House_Type' AND BHK ='$guests'";

                }

                else if ($House_Type != "" && $search != "") {

                    $query = "SELECT * FROM tbl_property WHERE Property_Type ='$House_Type' AND City ='$search'";

                }

                else if ($guests != "" && $search != "") {

                    $query = "SELECT * FROM tbl_property WHERE BHK ='$guests' AND City ='$search'";

                }

                else if ($House_Type != "") {

                    $query = "SELECT * FROM tbl_property WHERE Property_Type ='$House_Type'";
                }

                else if ($guests != "") {

                    $query = "SELECT * FROM tbl_property WHERE BHK='$guests'";

                }

                else if ($search != "") {

                    $query = "SELECT * FROM tbl_property WHERE City='$search'";

                } else {

                    $query = "SELECT * FROM tbl_property WHERE Property_Type ='$House_Type' AND BHK ='$guests' AND City ='$search'";
                }

                    $query_run = mysqli_query($connection, $query);
                    $check_data = mysqli_num_rows($query_run) > 0;

                    if($check_data)
                    {

                        while($row = mysqli_fetch_assoc($query_run))
                        {
                    ?>

    <div class="col-lg-4">

    <form action="Filtered_Properties.php" method="post" id="search-form" autocomplete="off">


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

                  <button name="identifier" id="identifier" style="text-decoration: none; border: none; background-color: transparent;">

            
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

                </button>

            </div>
        </form>
        </div>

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