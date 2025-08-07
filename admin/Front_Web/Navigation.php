<?php

require 'db_con.php';

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="image/logo_icon1.png">
    <link rel="stylesheet" type="text/css" href="style.css">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

</head>
<body>



<?php

	if (isset($_POST['submit'])) {

		$res1 = mysqli_query($connection, "INSERT INTO `dashboard_items` (`Web_Views`,`Prop_Views`,`House_Type`,`Apartment_Type`,`Flat_Type`,`Building_Type`,`Office_Type`,`Villa_Type`) VALUES (1,0,0,0,0,0,0,0)");

		echo "<script> location.replace('Homepage.php') </script>";

	}


?>

<!-- First/Top Navigation bar -->

<header style="height: 65px; padding-top: 20px; font-family: Arial, Helvetica, sans-family; position: relative;">
		<a href="Homepage.php"><img src="img/logo1.png" width="160" height="160" style="margin-top: -20px; margin-left: -20px;"></a>

		<input type="checkbox" id="menu-bar">
		<label for="menu-bar">menu</label>

	<nav class="navbar">

		<a href="Owner_Appointments.php"><button style="margin-right: 20px; margin-bottom: 20px; background-color: transparent; border: none;">Switch To Hosting </button></a>

		<div class="dropdown" id="dropdownicon">
			  <button class="btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
			    <span class="ph--user-fill"></span>
			  </button>
			  <ul class="dropdown-menu dropdown-menu">
			   <li><a class="dropdown-item" href="Profile.php">Profile</a></li>
			    <li><a class="dropdown-item" href="Notifications.php" onclick="removeRedDot()">Notifications</a></li>
			    <li><a class="dropdown-item" href="Upcoming.php">Appointment</a></li>
			    <li><a class="dropdown-item" href="Favorite.php">Favorites</a></li>
			    <li><a class="dropdown-item" href="Contact.php">Get In Touch</a></li>
			    <li><hr class="dropdown-divider"></li>
			    <li><a class="dropdown-item" href="Owner_Appointments.php">Switch To Hosting</a></li>
			    <li><a class="dropdown-item" href="About.php">About</a></li>
			    <li><a class="dropdown-item" href="Login-home.php">Sign Out</a></li>
			  </ul>
			</div>

	</nav>
</header>

 <script>
        
        // Function to add red dot indicator
        function addRedDot() {
            // Create red dot element
            var redDot = document.createElement("div");
            redDot.classList.add("red-dot");

            // Append red dot to Notification dropdown button
            var notificationDropdown = document.getElementById("dropdownicon");
            notificationDropdown.appendChild(redDot);

            // Store flag indicating active notification in browser storage
            localStorage.setItem("notificationActive", "true");
        }

        // Event listener for form submission
        document.addEventListener("DOMContentLoaded", function() {
            // Check if notification was previously active
            if (localStorage.getItem("notificationActive")) {
                addRedDot(); // Add red dot indicator if notification was active
            }

            var form = document.getElementById("notif-form"); // Replace "your-form-id" with the ID of your form
            form.addEventListener("submit", function(event) {
                addRedDot(); // Call function to add red dot indicator
            });
        });


    </script>

    <script>
    	
    	// Function to remove red dot indicator
		function removeRedDot() {
		    // Remove red dot element
		    var redDot = document.querySelector(".red-dot");
		    if (redDot) {
		        redDot.remove();
		    }

		    // Remove flag indicating active notification from browser storage
		    localStorage.removeItem("notificationActive");
		}

		// Event listener for form submission
		document.addEventListener("DOMContentLoaded", function() {
		    // Check if notification was previously active
		    if (localStorage.getItem("notificationActive")) {
		        addRedDot(); // Add red dot indicator if notification was active
		    }

		    var form = document.getElementById("your-form-id"); // Replace "your-form-id" with the ID of your form
		    form.addEventListener("submit", function(event) {
		        event.preventDefault(); // Prevent default form submission behavior
		        addRedDot(); // Call function to add red dot indicator
		    });

		    // Event listener for notification dropdown option
		    var notificationOption = document.querySelector("#dropdownicon .dropdown-menu a[href='Notifications.php']");
		    if (notificationOption) {
		        notificationOption.addEventListener("click", function() {
		            removeRedDot(); // Call function to remove red dot indicator
		        });
		    }
		});
    </script>


</body>
</html>