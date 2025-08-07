<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<?php

	include 'db_con.php';


	if(isset($_POST['insertdata']))
    {   
        $StateName = $_POST['StateName'];


        // To check any duplication within the data
        $check=mysqli_query($connection,"SELECT * FROM state WHERE State_Name='$StateName'");
    	$checkrows=mysqli_num_rows($check);

    if($checkrows>0) {
       echo "State Exist";
   } else {  

   	// inserting a data that doesn't exist in the table
		
	do {

        $query = "INSERT INTO state (`State_Name`) VALUES ('$StateName')";

         $query_run = mysqli_query($connection, $query);

        if($query_run)
        {
        	mysqli_close($connection);
            header("Location:State.php");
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

        $State_ID = $_POST['update_id'];
        
        $StateName_UP = $_POST['StateName_UP'];


    do {
    if ( empty($State_ID) || empty($StateName_UP) ) {
      echo '<script> alert("All Fields are Required"); </script>';
      break;
    }


        $query = "UPDATE state 
        SET State_Name='$StateName_UP' WHERE State_ID=$State_ID";


        $query_run = mysqli_query($connection, $query);

        if($query_run)
        {
          mysqli_close($connection);
            echo '<script> alert("Data Updated"); </script>';
        }
        else
        {
            echo '<script> alert("Data Not Updated"); </script>';
        }

    } while (false);
   }


?>


