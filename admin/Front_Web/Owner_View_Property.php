<?php

require 'db_con.php';

session_start();

   $Prop_ID = $_SESSION['Prop_ID'];
   $_SESSION['Prop_ID'] = $Prop_ID;

   $email = $_SESSION['email'];

		
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="img/logo.png">
    <link rel="stylesheet" type="text/css" href="admin_style1.css">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

	<link rel="shortcut icon" type="text/css" href="#">

	<title>Gracey Homes - Admin Page</title>

</head>
<body style="background: #FFFF; overflow-x: hidden;">


	<!-- PHP DELETE -->

<?php

if ( isset($_POST['deletedata']) ){


		$Property_ID = $_POST['delete_id'];


		$sql = "DELETE FROM tbl_property WHERE Property_ID=$Property_ID";
	 	$result = $connection->query($sql);

	 	if($result)
	 	{
	 	mysqli_close($connection);
            echo '<script>swal({
								  title: "Succesfully Deleted!",
								  text: "Company Is Succesfully Deleted!",
								  icon: "success",
								  button: "Done",
								});</script>';
           
        }
        else
        {
                  echo '<script>swal({
								  title: "Data Not Deleted!",
								  text: "City Name Has Not Been Deleted!",
								  icon: "error",
								  button: "Done",
								});</script>';
        }

}

if($_SERVER['REQUEST_METHOD']=='POST'){
if (isset($_POST['edit'])) {

    $Prop_ID=$_POST['Prop_ID'];

    $res = mysqli_query($connection, "SELECT * FROM tbl_property WHERE Property_ID='$Prop_ID'");

  while($row=mysqli_fetch_assoc($res)){

    $_SESSION['Prop_ID'] = $Prop_ID;
    header('location:Owner_property_edit.php');

    }

  }
}


?>

 <!-- Navigation -->

    <?php include 'Owner_Nav.php';?>



			<!-- Delete Modal -->
		<div class="modal fade" id="DeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h4 class="modal-title" id="exampleModalLabel" style="font-weight: 600;">Delete Property</h4>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #FFFFFF; height: 15px; width: 15px;"></button>
		      </div>

		      <h5>Confirm Message</h5>

		      <form action="Owner_View_Property.php" method="POST" class="form_body" autocomplete="off">

                    <div class="modal-body">

                        <input type="hidden" name="delete_id" id="delete_id">

                        <h4 style="text-transform: none;"> Are you sure you want to Delete this Property and its Data??</h4>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border: transparent;">No</button>
                        <button type="submit" name="deletedata" class="btn btn-primary delbtn"> Yes, Delete it. </button>
                    </div>
		     </form>

		    </div>
		  </div>
		</div>



<!-- Home Section -->

	<section class="home" style="margin-top: -80px;">
		<div class="toggle-sidebar">
			<i class='bx bx-menu-alt-left' ></i>
		</div>

		<div class="head-title">
			<h5>House Listing</h5>
			<h6>Check here some of your active property hosting</h6>
		</div>

		<div class="container_my-5">

		<form action="Owner_View_Property.php" method="post" id="schedule-form" autocomplete="off">

			<input type="hidden" name="Prop_ID" id="Prop_ID">



		<!-- Button trigger modal -->
		<a href="Owner_Property.php"><button type="button" class="btn btn-primary" id="new"><i class="fa fa-plus-circle" aria-hidden="true"></i><span>ADD</span></button></a>

		<br>
		<br>
		<table class="table" id="myTable">
			<thead>
				<tr>
					<th scope="col">Ref. ID</th>
					<th scope="col">Title</th>
					<th scope="col">Picture</th>
					<th scope="col">Property Type</th>
					<th scope="col">BHK</th>
					<th scope="col">Description</th>
					<th scope="col">Price</th>	
					<th scope="col">Host Name</th>		
					<th scope="col">Status</th>			
					<th scope="col">Tools</th>					
				</tr>
			</thead>
			<tbody>
				<?php

				require 'db_con.php';

				$sql = "SELECT * FROM tbl_property WHERE Featured='$email'";
				$result = $connection->query($sql);

				if (!$result) {
					die("Invalid query: " . $connection->error);
				}

				//read data of each item
				while($row = $result->fetch_assoc()) {
					echo "
					<tr>
						<td>$row[Property_ID]</td>
						<td>$row[Title]</td>
						<td><img src='property_img/$row[Image]' width = 50 height = 50'></td>
						<td>$row[Property_Type]</td>
						<td>$row[BHK]</td>
						<td>$row[Selling_Type]</td>
						<td>$row[Price]</td>
						<td>$row[Company_Name]</td>
						<td>$row[Status]</td>
						<td>
                                    <button class='btn btn-primary btn-sm editbtn' id='edit' name='edit'><i class='fa fa-pencil' aria-hidden='true'></i><span>EDIT</span></button>
                                
                                    <button type='button' class='btn btn-danger btn-sm deletebtn' id='delete'><i class='fa fa-minus-circle' aria-hidden='true'></i><span>DELETE</span></button>
                                    
                                </td>

				</tr>

					";

				}

				?>
				
			</tbody>
		</table>

	</form>
	</div>

	</section>



<!-- JS LINKS -->
<script src="js/main.js"></script>
<script src="js/location.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>


<!-- Datatable Searchbox (JS FUNCTION) -->
<script>
        $(document).ready(function () {

            $('#myTable').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [5, 25, 50, -1],
                    [5, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search here.....",
                }
            });

        });
    </script>

<!-- UPDATE POP UP FORM (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('.editbtn').on('click', function () {

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#Prop_ID').val(data[0]);
            });
        });
    </script>


<!-- DELETE POP UP FORM (JS FUNCTION) -->

     <script>
        $(document).ready(function () {

            $('.deletebtn').on('click', function () {

                $('#DeleteModal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#delete_id').val(data[0]);

            });
        });
    </script>

 

<!-- // DROPDOWN FOR SUBMENU (JS FUNCTION) -->
<script>

	// DROPDOWN FOR SUBMENU
	const listItems = document.querySelectorAll(".sidebar-list li");

	listItems.forEach(item => {
		item.addEventListener("click", () => {
			let isActive = item.classList.contains("active");

			listItems.forEach((el) => {
				el.classList.remove("active")
			});

			if (isActive) item.classList.remove("active");
			else item.classList.add("active");
		});
	});
	
	// TOGGLE SIDEBAR
	const toggleSidebar = document.querySelector(".toggle-sidebar");
	const logo = document.querySelector(".logo-box");
	const sidebar = document.querySelector(".sidebar");

	toggleSidebar.addEventListener("click", () => {
		sidebar.classList.toggle("close");
	});

	logo.addEventListener("click", () => {
		sidebar.classList.toggle("close");
	});
</script>


</body>
</html>