<?php

require 'db_con.php';

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="image/logo_icon1.png">
    <link rel="stylesheet" type="text/css" href="admin_style1.css">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">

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

		<a href="Owner_Property.php"><button style="margin-right: 20px; margin-bottom: 20px; background-color: transparent; border: none;">Create New Listing <i class="fa fa-plus-circle" aria-hidden="true"></i></button></a>


		<div class="dropdown" id="dropdownicon">
			  <button class="btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
			    <span class="ph--user-fill"></span>
			  </button>
			  <ul class="dropdown-menu dropdown-menu">
			   <li><a class="dropdown-item" href="Profile.php">Profile</a></li>
			    <li><a class="dropdown-item" href="Notifications.php" onclick="removeRedDot()">Notifications</a></li>
			    <li><hr class="dropdown-divider"></li>
			    <li><a class="dropdown-item" href="Homepage.php">Switch To Renter</a></li>
			    <li><a class="dropdown-item" href="About.php">About</a></li>
			    <li><a class="dropdown-item" href="Login-home.php">Sign Out</a></li>
			  </ul>
			</div>

	</nav>
</header>

<!-- Bottom Navigation bar -->
<div class="Bottom-nav">
	
	<div class="menu">
	<a href="Owner_Appointments.php" class="Use">Today</a>
	<a href="Owner_Calendar.php" class="Unuse">Calendar</a>
	<a href="Owner_View_Property.php" class="Unuse">Listing</
	</div>

	<nav class="navbar">
		<div class="dropdown">
			  <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
			    Menu
			  </button>
			  <ul class="dropdown-menu dropdown-menu">
			    <li><a class="dropdown-item" href="Owner_Reservations.php">Reservations</a></li>
			    <li><a class="dropdown-item" href="Owner_Earnings.php">Earnings</a></li>
			    <li><a class="dropdown-item" href="Feedback.php">Insights</a></li>
			  </ul>
			</div>
		</nav>
</div>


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