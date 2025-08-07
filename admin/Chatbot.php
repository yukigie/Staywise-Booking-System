<?php

require 'db_con.php';

?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="img/logo.png">
    <link rel="stylesheet" type="text/css" href="admin_style3.css">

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


	<!-- PHP INSERT DELETE AND UPDATE -->

<?php

	if(isset($_POST['insertdata']))
    {   
        $addquery = $_POST['addquery'];
        $addreply = $_POST['addreply'];


        // To check any duplication within the data
        $check=mysqli_query($connection,"SELECT * FROM chatbot WHERE queries='$addquery'");
    	$checkrows=mysqli_num_rows($check);

    if($checkrows>0) {
       echo '<script>swal({
								  title: "Already Exist!",
								  text: "The Query You Entered Is Already On The List!",
								  icon: "warning",
								  button: "Done",
								});</script>';
   } else {  

   	// inserting a data that doesn't exist in the table
		
	do {

        $query = "INSERT INTO chatbot (`queries`,`replies`) VALUES ('$addquery','$addreply')";

         $query_run = mysqli_query($connection, $query);

        if($query_run)
        {
        	mysqli_close($connection);
            echo '<script>swal({
								  title: "Succesfully Added!",
								  text: "A New Query Has Been Succesfully Added!",
								  icon: "success",
								  button: "Done",
								});</script>';
           
        }
        else
        {
            echo '<script> alert("Data Not Saved"); </script>';
        }
        
    } while (false);
  }
}


	require 'db_con.php';

  if(isset($_POST['updatedata']))
    {   

        $ID = $_POST['update_id'];
        
        $queries = $_POST['queries'];
        $reply = $_POST['reply'];


     
 do {

        $query = "UPDATE chatbot 
        SET queries='$queries', replies='$reply' WHERE id=$ID";


        $query_run = mysqli_query($connection, $query);

        if($query_run)
        {
          mysqli_close($connection);
            echo '<script>swal({
								  title: "Succesfully Updated!",
								  text: "Query Is Succesfully Updated!",
								  icon: "success",
								  button: "Done",
								});</script>';
           
        }
        else
        {
                  echo '<script>swal({
								  title: "Data Not Updated!",
								  text: "Query Has Not Been Updated!",
								  icon: "error",
								  button: "Done",
								});</script>';
        }
    } while (false);
}


	require 'db_con.php';

if ( isset($_POST['deletedata']) ){


		$ID = $_POST['delete_id'];


		$sql = "DELETE FROM chatbot WHERE id=$ID";
	 	$result = $connection->query($sql);

	 	if($result)
	 	{
	 	mysqli_close($connection);
            echo '<script>swal({
								  title: "Succesfully Deleted!",
								  text: "Query Is Succesfully Deleted!",
								  icon: "success",
								  button: "Done",
								});</script>';
           
        }
        else
        {
                  echo '<script>swal({
								  title: "Data Not Deleted!",
								  text: "Query Has Not Been Deleted!",
								  icon: "error",
								  button: "Done",
								});</script>';
        }

}


?>



		
		<!-- Add Modal -->
		<div class="modal fade" id="AddModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h4 class="modal-title" id="exampleModalLabel" style="font-weight: 600;">Add Query</h4>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #FFFFFF; height: 15px; width: 15px;"></button>
		      </div>

		      <h5>Chatbot Details</h5>

		      <form action="Chatbot.php" method="POST" enctype="multipart/form-data" class="form_body" autocomplete="off">

                    <div class="modal-body">


                         <div class="form-group">
                            <label for="query" style="margin-bottom: 10px;"> Query: </label>
                            <input type="text" name="addquery" class="form-control" placeholder="Enter Query" required>
                        </div>


                        <div class="form-group" style="margin-top: 20px;">
                            <label for="addreply" style="margin-bottom: 10px;"> Reply: </label>
                            <input type="text" name="addreply" class="form-control" placeholder="Enter Reply" required>
                        </div>

                </div>

             
		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border: transparent;">Close</button>
		        <button type="submit" class="btn btn-primary addbtn" name="insertdata">Save changes</button>
		      </div>
		     </form>

		    </div>
		  </div>
		</div>


		<!-- Edit Modal -->
		<div class="modal fade" id="EditModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h4 class="modal-title" id="exampleModalLabel" style="font-weight: 600;">Update Query</h4>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #FFFFFF; height: 15px; width: 15px;"></button>
		      </div>

		      <h5>Chatbot Details</h5>

		      <form action="Chatbot.php" method="POST" class="form_body" autocomplete="off">

                    <div class="modal-body">

                    	 <input type="hidden" name="update_id" id="update_id">

 						<div class="form-group">
                            <label style="margin-bottom: 10px;"> Query: </label>
                            <input type="text" name="queries" id="queries" class="form-control" required>
                        </div>



                        <div class="form-group">
                            <label style="margin-bottom: 10px; margin-top: 10px;"> Reply: </label>
                            <input type="text" name="reply" id="reply" class="form-control" required>
                        </div>

                </div>

             
		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border: transparent;">Close</button>
		        <button type="submit" name="updatedata" class="btn btn-primary upbtn">Update</button>
		      </div>
		     </form>

		    </div>
		  </div>
		</div>


			<!-- Delete Modal -->
		<div class="modal fade" id="DeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h4 class="modal-title" id="exampleModalLabel" style="font-weight: 600;">Delete Query</h4>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #FFFFFF; height: 15px; width: 15px;"></button>
		      </div>

		      <h5>Confirm Message</h5>

		      <form action="Chatbot.php" method="POST" class="form_body" autocomplete="off">

                    <div class="modal-body">

                        <input type="hidden" name="delete_id" id="delete_id">

                        <h4 style="text-transform: none;"> Are you sure you want to Delete this??</h4>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border: transparent;">No</button>
                        <button type="submit" name="deletedata" class="btn btn-primary delbtn"> Yes, Delete it. </button>
                    </div>
		     </form>

		    </div>
		  </div>
		</div>


<!-- Header -->
	<div class="header">

<!-- Logo -->
	<a href="#" class="logo-box">
		<i class='bx bxs-home' ></i>
		<div class="logo">Gracey Homes</div>
	</a>
	</div>

<!-- Sidebar -->
<div class="sidebar">

<!-- List Menu -->
	<ul class="sidebar-list">
<!-- Non Dropdown List Item -->
		<label>Main</label>
		<li>
			<div class="title">
				<a href="Dashboard.php" class="link">
					<i class='bx bxs-dashboard' ></i>
					<span class="name">Dashboard</span>
				</a>
				<!-- <i class='bx bxs-chevron-down' ></i> -->
			</div>

			<div class="submenu">
				<a href="Dashboard.php" class="link submenu-title">Dashboard</a>
				<!-- Submenu Links  -->
			</div>

		</li>

		<!-- Dropdown List Item -->
		<label>Accounts</label>
		<li class="dropdown">
			<div class="title">
				<a href="#" class="link">
					<i class='bx bxs-user' ></i>
					<span class="name">All Users</span>
				</a>
				<i class='bx bxs-chevron-down' ></i>
			</div>

			<div class="submenu">
				<a href="#" class="link submenu-title">All Users</a>
				<a href="admin.php" class="link">Admin</a>

			</div>

		</li>

		<!-- Dropdown List Item -->
		<label>Location</label>
		<li class="dropdown">
			<div class="title">
				<a href="#" class="link">
					<i class='bx bxs-map' ></i>
					<span class="name">State & City</span>
				</a>
				<i class='bx bxs-chevron-down' ></i>
			</div>

			<div class="submenu">
				<a href="#" class="link submenu-title">State & City</a>
				<a href="State.php" class="link">State</a>
				<a href="City.php" class="link">City</a>

			</div>

		</li>

		<!-- Dropdown List Item -->
		<label>Property Management</label>
		<li class="dropdown">
			<div class="title">
				<a href="#" class="link">
					<i class='bx bxs-map-alt' ></i>
					<span class="name">Property</span>
				</a>
				<i class='bx bxs-chevron-down' ></i>
			</div>

			<div class="submenu">
				<a href="#" class="link submenu-title">Property</a>
				<a href="Company.php" class="link">Add Company</a>
				<a href="Property.php" class="link">Add Property</a>
				<a href="View_Property.php" class="link">View Property</a>

			</div>

		</li>

		<!-- Dropdown List Item -->
		<label>Query</label>
		<li class="dropdown">
			<div class="title">
				<a href="#" class="link">
					<i class='bx bxs-message-rounded' ></i>
					<span class="name">Inquiries</span>
				</a>
				<i class='bx bxs-chevron-down' ></i>
			</div>

			<div class="submenu">
				<a href="#" class="link submenu-title">Inquiries</a>
				<a href="Appointments.php" class="link">Appointments</a>
				<a href="Contact_List.php" class="link">Contact List</a>
				<a href="Feebacks.php" class="link">Feedback</a>

			</div>

		</li>

		<!-- Dropdown List Item -->
		<label>About</label>
		<li class="dropdown">
			<div class="title">
				<a href="#" class="link">
					<i class='bx bxs-info-circle' ></i>
					<span class="name">About Page</span>
				</a>
				<i class='bx bxs-chevron-down' ></i>
			</div>

			<div class="submenu">
				<a href="#" class="link submenu-title">About Page</a>
				<a href="Add_about.php" class="link">Add About Content</a>
				<a href="Socials.php" class="link">Add Contact Info.</a>
				<a href="Chatbot.php" class="link">Update Chatbot</a>

			</div>

		</li>
	</ul>

</div>



<!-- Home Section -->

	<section class="home">
		<div class="toggle-sidebar">
			<i class='bx bx-menu-alt-left' ></i>
		</div>

		<div class="head-title">
			<h2>Update Chatbot</h2>
			<h6>Dashboard / Inquiries / Update Chatbot</h6>
		</div>


		<div class="container_my-5">
			

        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#home">
                    <i class="fa fa-calendar" style="font-size:20px"></i> Chatbot Contents</a>
            </li>
           <!--  <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#profile">
                     <i class="fa fa-calendar-check-o" style="font-size:20px"></i> Inquiries</a>
            </li> -->
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="home">
                <div class="row border g-0 rounded shadow-sm">
                    <div class="col p-4">
                        
		<div class="container_my-5" style="width: 100%; box-shadow: 0 0 2px 0 #222; margin-top: 10px;">

			<style>
					.container_my-5 #myTable button {
						
					}
				</style>

		<table class="table" id="myTable">

			<!-- Button trigger modal -->
		<button type="button" class="btn btn-primary" id="new" data-bs-toggle="modal" data-bs-target="#AddModal"><i class="fa fa-plus-circle" aria-hidden="true"></i><span>NEW</span></button>

		<br>
		<br>

			<thead>
				<tr>
					<th scope="col">Ref. ID</th>
					<th scope="col">Queries</th>
					<th scope="col">Replies</th>
					<th scope="col">Tools</th>					
				</tr>
			</thead>
			<tbody>
				<?php

				require 'db_con.php';

				$sql = "SELECT * FROM chatbot WHERE id > 5";
				$result = $connection->query($sql);

				$sql1 = "SELECT * FROM chatbot WHERE id < 6";
				$result1 = $connection->query($sql1);

				if (!$result || !$result1) {
					die("Invalid query: " . $connection->error);
				}

				//read data of each item
				while($row = $result->fetch_assoc()) {
					echo "
					<tr>
						<td>$row[id]</td>
						<td>$row[queries]</td>
						<td>$row[replies]</td>
						<td>
                                    <button type='button' class='btn btn-primary btn-sm editbtn' id='edit'><i class='fa fa-pencil' aria-hidden='true'></i><span>EDIT</span></button>
                                
                                    <button type='button' class='btn btn-danger btn-sm deletebtn' id='delete'><i class='fa fa-minus-circle' aria-hidden='true'></i><span>DELETE</span></button>
                                    
                                </td>

				</tr>

					";

				}


				//read data of each item
				while($row1 = $result1->fetch_assoc()) {
					echo "
					<tr>
						<td>$row1[id]</td>
						<td>$row1[queries]</td>
						<td>$row1[replies]</td>
						<td>
                                    <button type='button' class='btn btn-primary btn-sm editbtn' id='edit'><i class='fa fa-pencil' aria-hidden='true'></i><span>EDIT</span></button>
                                    
                                </td>

				</tr>

					";

				}

				?>
				
			</tbody>

		</table>
	</div>
                    </div>
                </div>
            </div>
<!-- 
            <div class="tab-pane" id="profile">
                <div class="row border g-0 rounded shadow-sm">
                    <div class="col p-4">
                        

     	<div class="container_my-5" style="width: 100%; box-shadow: 0 0 2px 0 #222; margin-top: 10px;">

		<table class="table" id="myTable1" style="width: 100%;">
			<thead>
				<tr>
					<th scope="col">Ref. ID</th>
					<th scope="col">Queries</th>
					<th scope="col">Replies</th>
					<th scope="col">Tools</th>					
				</tr>
			</thead>
			<tbody>
				<?php

				require 'db_con.php';

				$sql = "SELECT * FROM chatbot_entry";
				$result = $connection->query($sql);

				if (!$result) {
					die("Invalid query: " . $connection->error);
				}

				//read data of each item
				while($row = $result->fetch_assoc()) {
					echo "
					<tr>
						<td>$row[id]</td>
						<td>$row[queries]</td>
						<td>$row[replies]</td>
						<td>
                                    <button type='button' class='btn btn-primary btn-sm editbtn' id='edit'><i class='fa fa-pencil' aria-hidden='true'></i><span>EDIT</span></button>
                                
                                    <button type='button' class='btn btn-danger btn-sm deletebtn' id='delete'><i class='fa fa-minus-circle' aria-hidden='true'></i><span>DELETE</span></button>
                                    
                                </td>

				</tr>

					";

				}


				//read data of each item
				while($row1 = $result1->fetch_assoc()) {
					echo "
					<tr>
						<td>$row1[id]</td>
						<td>$row1[queries]</td>
						<td>$row1[replies]</td>
						<td>
                                    <button type='button' class='btn btn-primary btn-sm editbtn' id='edit'><i class='fa fa-pencil' aria-hidden='true'></i><span>EDIT</span></button>
                                    
                                </td>

				</tr>

					";

				}

				?>
				
			</tbody>

		</table>
	</div>

                    </div>
                </div>
            </div> -->
        </div>

		</div>

	</section>







<!-- JS LINKS -->
<script src="js/main.js"></script>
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
                    [15, 25, 50, -1],
                    [15, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search here.....",
                }
            });

        });
    </script>



    <!-- Datatable Searchbox (JS FUNCTION) -->
<script>
        $(document).ready(function () {

            $('#myTable1').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [15, 25, 50, -1],
                    [15, 25, 50, "All"]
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

                $('#EditModal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#update_id').val(data[0]);
                $('#queries').val(data[1]);
                $('#reply').val(data[2]);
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