<?php require_once('db_con.php') ?>
<?php include 'mail.php' ?>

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
  	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./fullcalendar/lib/main.min.css">

	<script src="./js_calendar/jquery-3.6.0.min.js"></script>
	<script src="./js_calendar/bootstrap.min.js"></script>
	<script src="./fullcalendar/lib/main.min.js"></script>

	<link rel="shortcut icon" type="text/css" href="#">

	<title>Gracey Homes - Admin Page</title>

</head>
<body style="background: #FFFF; text-transform: none;">

    <!-- Navigation -->

    <?php include 'Nav.php';?>


	<div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasTop" aria-labelledby="offcanvasTopLabel" style="height: 90%;">
		  <div class="offcanvas-header">
		    <h5 id="offcanvasTopLabel">Calendar (View Your Appointments)</h5>
		    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
		  </div>
			  <div class="offcanvas-body" style="margin-top: -20px;">
			   <div class="container py-5" id="page-container">
        <div class="row">
            <div class="col-md-8">
                <div id="calendar"></div>
            </div>
            <div class="col-md-4">
                <div class="cardt rounded-0 shadow">
                    <div class="card-header bg-gradient bg-primary text-light">
                        <h5 class="card-title">Schedule Form</h5>
                    </div>
                    <div class="card-body" style="text-transform: none;">
                        <div class="container-fluid">
                            <form action="save_schedule.php" method="post" id="schedule-form" autocomplete="off">
                                <input type="hidden" name="id" value="">
                                 <div class="form-group mb-2">
                                    <label for="title" class="control-label">First Name</label>
                                    <input type="text" class="form-control form-control-sm rounded-0" name="first_name" id="first_name" required>
                                </div>
                                 <div class="form-group mb-2">
                                    <label for="title" class="control-label">Last Name</label>
                                    <input type="text" class="form-control form-control-sm rounded-0" name="last_name" id="last_name" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="title" class="control-label">Title</label>
                                    <input type="text" class="form-control form-control-sm rounded-0" name="title" id="title" required>
                                </div>
                                <div class="form-group mb-2">
                                    <input type="hidden" value="address here" class="form-control form-control-sm rounded-0" name="address" id="address" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="title" class="control-label">Email</label>
                                    <input type="text" class="form-control form-control-sm rounded-0" name="email" id="email" required style="text-transform: lowercase;">
                                </div>
                                <div class="form-group mb-2">
                                    <input type="hidden" value="090909" class="form-control form-control-sm rounded-0" name="phone" id="phone" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="description" class="control-label">Description</label>
                                    <textarea rows="3" class="form-control form-control-sm rounded-0" name="description" id="description" required></textarea>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="start_datetime" class="control-label">Added Date & Time</label>
                                    <input type="date" class="form-control form-control-sm rounded-0" name="start_datetime" id="start_datetime" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="end_datetime" class="control-label">Additional Date & Time</label>
                                    <input type="date" class="form-control form-control-sm rounded-0" name="end_datetime" id="end_datetime" required>
                                </div>

                                <div class="form-group mb-2">
                                    <input type="hidden" value="Pending" name="status" id="status">
                                </div>

                                 <div class="form-group mb-2">
                                    <input type="hidden" value="city here" name="city" id="city">
                                </div>

                                 <div class="form-group mb-2">
                                    <input type="hidden" value="state here" name="state" id="state">
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="text-center">
                            <button class="btn btn-primary btn-sm rounded-0" type="submit" form="schedule-form"><i class="fa fa-save"></i> Save</button>
                            <button class="btn btn-default border btn-sm rounded-0" type="reset" form="schedule-form"><i class="fa fa-reset"></i> Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
			  </div>
	</div>

	 <!-- Event Details Modal -->
    <div class="modal fade" tabindex="-1" data-bs-backdrop="static" id="event-details-modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0">
                <div class="modal-header rounded-0" style="background-color: #A8742A; color: white;">
                    <h5 class="modal-title">Schedule Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body rounded-0">
                    <div class="container-fluid">
                        <dl>
                            <dt class="text-muted">Title</dt>
                            <dd id="title" class="fw-bold fs-4"></dd>
                            <dt class="text-muted">First Name</dt>
                            <dd id="first_name"></dd>
                            <dt class="text-muted">Last Name</dt>
                            <dd id="last_name"></dd>
                            <dt class="text-muted">Description</dt>
                            <dd id="description" class=""></dd>
                            <dt class="text-muted">Added Date & Time</dt>
                            <dd id="start" class=""></dd>
                            <dt class="text-muted">Additional Date & Time</dt>
                            <dd id="end" class=""></dd>
                        </dl>
                    </div>
                </div>
                <div class="modal-footer rounded-0">
                    <div class="text-end">
                        <button type="button" class="btn btn-primary btn-sm rounded-0" id="edit" data-id="" style="background-color: #A8742A; border-color: #A8742A;">EDIT</button>
                        <button type="button" class="btn btn-danger btn-sm rounded-0" id="delete" data-id="" style="background-color: #6F2116; border-color: #6F2116;">DELETE</button>
                        <button type="button" class="btn btn-secondary btn-sm rounded-0" data-bs-dismiss="modal">CLOSE</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Modal -->
        <div class="modal fade" id="ViewModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content" style="width: 130%; margin-left: -70px;">
              <div class="modal-header" style="background-color: #404040;">
                <h4 class="modal-title" id="exampleModalLabel" style="font-weight: 600; color: white;">View Appointment</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #FFFFFF; height: 15px; width: 15px;"></button>
              </div>

              <h5 style="margin-left: 20px; margin-top: 10px; margin-bottom: 10px; font-weight: 600;">Appointment Details</h5>

              <form action="" method="POST" class="form_body" autocomplete="off">

                    <div class="modal-body" style="margin-top: -10px; padding: 20px;">

                         <input type="hidden" name="update_id" id="update_id">
                         <input type="hidden" name="UP_city" id="UP_city">
                         <input type="hidden" name="UP_state" id="UP_state">

                      
                      <div class="row">

                         <div class="col-lg-12" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Property Name: </label>
                            <input type="text" name="prop_name" id="prop_name" class="form-control" disabled="true" placeholder="* Enter First Name" required>
                        </div>
                    </div>

                         <div class="col-lg-12" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Property Address: </label>
                            <input type="text" name="UP_address" id="UP_address" class="form-control" disabled="true" placeholder="* Enter First Name" required>
                        </div>
                    </div>

                        <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> First Name: </label>
                            <input type="text" name="UP_first_name" id="UP_first_name" class="form-control" disabled="true" placeholder="* Enter First Name" required>
                        </div>
                    </div>

                     <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Last Name: </label>
                            <input type="text" name="UP_last_name" id="UP_last_name" class="form-control" disabled="true" placeholder="* Enter Last Name" required>
                        </div>
                    </div>   

                     <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Email: </label>
                            <input type="text" name="UP_email" id="UP_email" class="form-control" disabled="true" placeholder="* Enter Email Address" required style="text-transform: lowercase;">
                        </div>
                    </div>

                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Contact No.: </label>
                            <input type="text" name="UP_phone" id="UP_phone" class="form-control" disabled="true" placeholder="* Enter Phone Number" required>
                        </div>
                    </div>

                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                        <label style="float: left; margin-bottom: 10px;">Added Date & Time</label>
                            <input type="date" name="UP_start_datetime" id="UP_start_datetime"  class="form-control" disabled="true" required>
                             </div>                            
                    </div>

                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="float: left; margin-bottom: 10px;">Additional Local Date & Time</label>
                            <input type="date" name="UP_end_datetime" id="UP_end_datetime" class="form-control" disabled="true" required>
                        </div>
                    </div>


                    <div class="col-lg-12">
                       <div class="form-group">
                        <label style="margin-bottom: 10px;"> Additional Message: </label>
                            <textarea type="text" name="UP_description" id="UP_description" class="form-control" disabled="true" placeholder="Additional Message Here....." rows="5"></textarea>
                        </div>
                    </div>   

                </div>

                </div>

             
              <div class="modal-footer">
                <button  data-bs-dismiss="modal" name="updatedata" class="btn btn-secondary upbtn">Done</button>

              </div>
             </form>

            </div>
          </div>
        </div>

    <!-- Edit Modal -->
		<div class="modal fade" id="EditModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content" style="width: 130%; margin-left: -70px;">
		      <div class="modal-header" style="background-color: #404040;">
		        <h4 class="modal-title" id="exampleModalLabel" style="font-weight: 600;">View Appointment</h4>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #FFFFFF; height: 15px; width: 15px;"></button>
		      </div>

		      <h5>Appointment Details</h5>

		      <form action="" method="POST" class="form_body" autocomplete="off">

                    <div class="modal-body" style="margin-top: -10px;">

                    	 <input type="hidden" name="update_id" id="update_id">
                         <input type="hidden" name="UP_city" id="UP_city">
                         <input type="hidden" name="UP_state" id="UP_state">

                      
                      <div class="row">

                      	 <div class="col-lg-12" style="margin-bottom: 10px;">
                        <div class="form-group">
                        	<label style="margin-bottom: 10px;"> Property Name: </label>
                            <input type="text" name="prop_name" id="prop_name" class="form-control" disabled="true" placeholder="* Enter First Name" required>
                        </div>
                    </div>

                    	 <div class="col-lg-12" style="margin-bottom: 10px;">
                        <div class="form-group">
                        	<label style="margin-bottom: 10px;"> Property Address: </label>
                            <input type="text" name="UP_address" id="UP_address" class="form-control" disabled="true" placeholder="* Enter First Name" required>
                        </div>
                    </div>

                        <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                        	<label style="margin-bottom: 10px;"> First Name: </label>
                            <input type="text" name="UP_first_name" id="UP_first_name" class="form-control" disabled="true" placeholder="* Enter First Name" required>
                        </div>
                    </div>

                     <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                        	<label style="margin-bottom: 10px;"> Last Name: </label>
                            <input type="text" name="UP_last_name" id="UP_last_name" class="form-control" disabled="true" placeholder="* Enter Last Name" required>
                        </div>
                    </div>   

                     <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                        	<label style="margin-bottom: 10px;"> Email: </label>
                            <input type="text" name="UP_email" id="UP_email" class="form-control" disabled="true" placeholder="* Enter Email Address" required style="text-transform: lowercase;">
                        </div>
                    </div>

                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                        	<label style="margin-bottom: 10px;"> Contact No.: </label>
                            <input type="text" name="UP_phone" id="UP_phone" class="form-control" disabled="true" placeholder="* Enter Phone Number" required>
                        </div>
                    </div>

                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                        <label style="float: left; margin-bottom: 10px;">Added Date & Time</label>
                            <input type="date" name="UP_start_datetime" id="UP_start_datetime"  class="form-control" disabled="true" required>
                             </div>                            
                    </div>

                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="float: left; margin-bottom: 10px;">Additional Local Date & Time</label>
                            <input type="date" name="UP_end_datetime" id="UP_end_datetime" class="form-control" disabled="true" required>
                        </div>
                    </div>


                    <div class="col-lg-12">
                       <div class="form-group">
                       	<label style="margin-bottom: 10px;"> Additional Message: </label>
                            <textarea type="text" name="UP_description" id="UP_description" class="form-control" disabled="true" placeholder="Additional Message Here....." rows="5"></textarea>
                        </div>
                    </div>   

                </div>

                </div>

             
		      <div class="modal-footer">
		        <button  data-bs-dismiss="modal" name="updatedata" class="btn btn-secondary upbtn">Done</button>

                 <button type="button" id="btnstaticBackdrop" name="btnstaticBackdrop" class="btn btn-primary resbtn" data-toggle="modal" data-target="#ReschedModal"  data-bs-dismiss="modal" aria-label="Close" onclick="getID()">Reschedule</button>

		      </div>
		     </form>

		    </div>
		  </div>
		</div>


        <!-- Reschedule Modal -->
        <div class="modal fade" id="ReschedModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content" style="width: 130%; margin-left: -70px;">
              <div class="modal-header" style="background-color: #404040;">
                <h4 class="modal-title" id="exampleModalLabel" style="font-weight: 600;">Reschedule Appointment</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #FFFFFF; height: 15px; width: 15px;"></button>
              </div>

              <h5>Reschedule Details</h5>

              <form enctype="multipart/form-data" action="mail.php" method="POST" class="form_body" id="reschedform" name="reschedform" autocomplete="off" onsubmit="return validation_resched()">

                    <div class="modal-body" style="margin-top: -10px;">

                         <input type="hidden" name="resched_id" id="resched_id">
                         <input type="hidden" name="old_date" id="old_date">
                         <input type="hidden" name="Radd" id="Radd">
                         <input type="hidden" name="Rcity" id="Rcity">
                         <input type="hidden" name="Rstate" id="Rstate">

                            <script>
                                function getID() {
                                    // Get the value of start_datetime
                                    var update_id = document.getElementById("update_id").value;
                                    var email = document.getElementById("UP_email").value;
                                    var phone = document.getElementById("UP_phone").value;
                                    var old = document.getElementById("UP_start_datetime").value;
                                    var name = document.getElementById("prop_name").value;
                                    var city = document.getElementById("UP_city").value;
                                    var state = document.getElementById("UP_state").value;
                                    var address = document.getElementById("UP_address").value;

                                    // Update end_datetime only if the checkbox is checked
                                    if (document.getElementById("btnstaticBackdrop").click) {
                                        // Set the value of end_datetime to update_id
                                        document.getElementById("resched_id").value = update_id;
                                        document.getElementById("email1").value = email;
                                        document.getElementById("phone1").value = phone;
                                        document.getElementById("old_date").value = old;
                                         document.getElementById("subj").value = name;
                                         document.getElementById("Rcity").value = city;
                                         document.getElementById("Rstate").value = state;
                                         document.getElementById("Radd").value = address;
                                    } else {
                                        // Clear the value of end_datetime when the checkbox is unchecked
                                        document.getElementById("resched_id").value = "";
                                        document.getElementById("email1").value = "";
                                        document.getElementById("phone1").value = "";
                                        document.getElementById("old_date").value = "";
                                        document.getElementById("subj").value = "";
                                        document.getElementById("Rcity").value = "";
                                        document.getElementById("Rstate").value = "";
                                        document.getElementById("Radd").value = "";
                                    }
                                }
                            </script>

                      
                      <div class="row">

                       
                         <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Name: </label>
                            <input type="text" name="cname" id="cname" class="form-control" value="Gracey Homes" required>
                        </div>
                    </div>

                   
                         <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Email Address(Sender): </label>
                            <input type="text" name="emails" id="emails" class="form-control" value="gsample219@gmail.com" style="text-transform: none;" required>
                        </div>
                    </div>

                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Contact No.: </label>
                            <input type="text" name="phone1" id="phone1" class="form-control" required>
                        </div>
                    </div>


                      <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Property Name: </label>
                            <input type="text" name="subj" id="subj" class="form-control" required>
                        </div>
                    </div>


                     <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Email Address(Receiver): </label>
                            <input type="text" name="email1" id="email1" class="form-control" style="text-transform: none;" required>
                        </div>
                    </div>


                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                        <label style="float: left; margin-bottom: 10px;">Reschedule Date & Time</label>
                            <input type="date" name="resch_data" id="resch_data"  class="form-control" required>
                             </div>                            
                    </div>
                      

                   
                    <div class="col-lg-12">
                       <div class="form-group">
                        <label style="margin-bottom: 10px;"> Additional Message: </label>
                            <textarea type="text" name="msg" id="msg" class="form-control" rows="5">
                                
    &emsp;I hope this message finds you well. I am writing to inform you that we need to reschedule our upcoming house tripping appointment, which was originally scheduled for the Added Date Above. Unfortunately, the agent will not be available on that date due to unforeseen circumstances.

To that end, we would like to propose a new date and time for the house tripping. Our team will reach out to you shortly to discuss alternative options and find a schedule that works for you.

We apologize for any inconvenience caused by this change. Thank you for your understanding and patience. If you have any questions or concerns, please don't hesitate to contact us.
                            </textarea>

                        </div>
                    </div> 

                <div class="col-lg-12" style="margin-bottom: 10px;">
                        <div class="formGroup">
                            <label style="margin-bottom: 10px; margin-top: 20px;"> Attachment: </label>
                            <input type="file" name="attachment" accept=".pdf, .docs, .docx," class="form-control" multiple>
                        </div>
                    </div>


                </div>

                </div>

             
              <div class="modal-footer">
                <button  type="button" data-toggle="modal" data-target="#ConfirmModal" data-bs-dismiss="modal" aria-label="Close" class="btn btn-primary sendbtn">Confirm Reschedule & Send Mail</button>
              </div>
             </form>

            </div>
          </div>
        </div>


        <!-- Confirm Reschedule Modal -->
        <div class="modal fade" id="ConfirmModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
          <div class="modal-dialog">
            <div class="modal-content">

              <h5>Confirm Message</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #FFFFFF; height: 15px; width: 15px; position: absolute; margin-left: 92%; margin-top: 20px;"></button>

                    <div class="modal-body">

                        <input type="hidden" name="delete_id" id="delete_id">

                        <h4 style="text-transform: none;"> Are you sure you want to take this Action?</h4>
                    </div>
                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary resbtn" data-bs-dismiss="modal" data-toggle="modal" data-target="#ReschedModal" style="border: transparent;">Cancel</button>

                        <button type="submit" name="submit" id="submit" class="btn btn-primary delbtn" form="reschedform" onclick="validation_resched()"> Yes, Send it.</button>
                    </div>

            </div>
          </div>
        </div>



         <!-- Approved Modal -->
        <div class="modal fade" id="ApprovedModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content" style="width: 130%; margin-left: -70px;">
              <div class="modal-header" style="background-color: darkgreen;">
                <h4 class="modal-title" id="exampleModalLabel" style="font-weight: 600;">Approve Appointment</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #FFFFFF; height: 15px; width: 15px;"></button>
              </div>

              <h5>Appointment Details</h5>

              <form enctype="multipart/form-data" action="approve_mail.php" method="POST" class="form_body" autocomplete="off">

                    <div class="modal-body" style="margin-top: -10px;">

                         <input type="hidden" name="approve_id" id="approve_id">
                         <input type="hidden" name="Aadd" id="Aadd">
                         <input type="hidden" name="Acity" id="Acity">
                         <input type="hidden" name="Astate" id="Astate">

                           
                      <div class="row">

                       
                         <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Name: </label>
                            <input type="text" name="Acname" id="Acname" class="form-control" value="Gracey Homes" required>
                        </div>
                    </div>

                   
                         <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Email Address(Sender): </label>
                            <input type="text" name="Aemails" id="Aemails" class="form-control" value="gsample219@gmail.com" style="text-transform: none;" required>
                        </div>
                    </div>

                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Contact No.: </label>
                            <input type="text" name="Aphone1" id="Aphone1" class="form-control" required>
                        </div>
                    </div>


                      <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Property Name: </label>
                            <input type="text" name="Asubj" id="Asubj" class="form-control" required>
                        </div>
                    </div>


                     <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Email Address(Receiver): </label>
                            <input type="text" name="Aemail1" id="Aemail1" class="form-control" style="text-transform: none;" required>
                        </div>
                    </div>


                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                        <label style="float: left; margin-bottom: 10px;">Added Date & Time</label>
                            <input type="date" name="app_data" id="app_data"  class="form-control" required>
                             </div>                            
                    </div>
                      

                   
                    <div class="col-lg-12">
                       <div class="form-group">
                        <label style="margin-bottom: 10px;"> Additional Message: </label>
                            <textarea type="text" name="Amsg" id="Amsg" class="form-control" rows="5">
                                
    &emsp;I hope this email finds you well. I am writing to confirm our scheduled house tripping appointment for your Added Date & Time above. We are excited to show you the property located at [Address] and discuss any questions or preferences you may have. 
    Our agent, Ms. Mary Grace Tagubar, will be ready to guide you through the house and provide detailed information about the property features and amenities. If you have any specific requirements or areas of interest, please feel free to let us know in advance so we can tailor the tour to your needs. 
    Please remember to bring any necessary documents or information you may need during the visit. If you have any questions or need to reschedule, please dont hesitate to contact us.
    We look forward to meeting you and assisting you with your housing needs.
                            </textarea>

                        </div>
                    </div> 

                <div class="col-lg-12" style="margin-bottom: 10px;">
                        <div class="formGroup">
                            <label style="margin-bottom: 10px; margin-top: 20px;"> Attachment: </label>
                            <input type="file" name="attachment" accept=".pdf, .docs, .docx," class="form-control" multiple>
                        </div>
                    </div>


                </div>

                </div>

             
              <div class="modal-footer">
                <button  type="submit" id="Asendbtn" name="Asendbtn" class="btn btn-primary Asendbtn">Confirm Appointment & Send Mail</button>
              </div>
             </form>

            </div>
          </div>
        </div>


 <!-- Declined Modal -->
        <div class="modal fade" id="DeclinedModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content" style="width: 130%; margin-left: -70px;">
              <div class="modal-header" style="background-color: darkred;">
                <h4 class="modal-title" id="exampleModalLabel" style="font-weight: 600;">Decline Appointment</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #FFFFFF; height: 15px; width: 15px;"></button>
              </div>

              <h5>Appointment Details</h5>

              <form enctype="multipart/form-data" action="decline_mail.php" method="POST" class="form_body" autocomplete="off">

                    <div class="modal-body" style="margin-top: -10px;">

                         <input type="hidden" name="decline_id" id="decline_id">
                         <input type="hidden" name="Dadd" id="Dadd">
                         <input type="hidden" name="Dcity" id="Dcity">
                         <input type="hidden" name="Dstate" id="Dstate">

                           
                      <div class="row">

                       
                         <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Name: </label>
                            <input type="text" name="Dcname" id="Dcname" class="form-control" value="Gracey Homes" required>
                        </div>
                    </div>

                   
                         <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Email Address(Sender): </label>
                            <input type="text" name="Demails" id="Demails" class="form-control" value="gsample219@gmail.com" style="text-transform: none;" required>
                        </div>
                    </div>

                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Contact No.: </label>
                            <input type="text" name="Dphone1" id="Dphone1" class="form-control" required>
                        </div>
                    </div>


                      <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Property Name: </label>
                            <input type="text" name="Dsubj" id="Dsubj" class="form-control" required>
                        </div>
                    </div>


                     <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                            <label style="margin-bottom: 10px;"> Email Address(Receiver): </label>
                            <input type="text" name="Demail1" id="Demail1" class="form-control" style="text-transform: none;" required>
                        </div>
                    </div>


                    <div class="col-lg-6" style="margin-bottom: 10px;">
                        <div class="form-group">
                        <label style="float: left; margin-bottom: 10px;">Added Date & Time</label>
                            <input type="date" name="Dapp_data" id="Dapp_data"  class="form-control" required>
                             </div>                            
                    </div>
                      

                   
                    <div class="col-lg-12">
                       <div class="form-group">
                        <label style="margin-bottom: 10px;"> Additional Message: </label>
                            <textarea type="text" name="Dmsg" id="Dmsg" class="form-control" rows="5">
                                
    &emsp;I hope this email finds you well. I regret to inform you that we are unable to accommodate your requested appointment for your Added Date & Time above. Unfortunately, our schedule is fully booked during that period, and we are unable to arrange a suitable alternative time. 
    We understand the importance of your appointment and apologize for any inconvenience this may cause. If you would like to reschedule or have any questions, please feel free to contact us, and we will do our best to accommodate your needs. 
    Thank you for considering us for your House Tripping Appointment. We appreciate your understanding and hope to have the opportunity to assist you in the future.
                            </textarea>

                        </div>
                    </div> 

                <div class="col-lg-12" style="margin-bottom: 10px;">
                        <div class="formGroup">
                            <label style="margin-bottom: 10px; margin-top: 20px;"> Attachment: </label>
                            <input type="file" name="attachment" accept=".pdf, .docs, .docx," class="form-control" multiple>
                        </div>
                    </div>


                </div>

                </div>

             
              <div class="modal-footer">
                <button  type="submit" id="Dsendbtn" name="Dsendbtn" class="btn btn-primary Dsendbtn">Decline Appointment & Send Mail</button>
              </div>
             </form>

            </div>
          </div>
        </div>


<!-- Home Section -->

	<section class="home">
        
		<div class="head-title">
			<h3>Welcome, Owner!</h3>
		</div>


		<div class="container_my-5">

			 <h3 class="mb-3">House Tripping Schedule</h3>


        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#home">
                    <i class="fa fa-calendar" style="font-size:20px"></i> Appointment</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#profile">
                     <i class="fa fa-calendar-check-o" style="font-size:20px"></i> Approved</a>
            </li>
             <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#Payed">
                    <i class="fa fa-list-alt" style="font-size:20px"></i> Upcoming</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#contact">
                    <i class="fa fa-list-alt" style="font-size:20px"></i> Schedule</a>
            </li>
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
			<thead>
				<tr>
					<th scope="col">Ref. ID</th>
					<th scope="col">Property Name</th>
					<th scope="col" style="display: none;">Description</th>
					<th scope="col">Added Date</th>
					<th scope="col">Additional Date</th>
					<th scope="col" style="display: none;">First Name</th>
					<th scope="col" style="display: none;">Last Name</th>
					<th scope="col">Email</th>
					<th scope="col">Phone</th>
					<th scope="col" style="display: none;">Address</th>
					<th scope="col">Status</th>
                    <th scope="col" style="display: none;">City</th>
                    <th scope="col" style="display: none;">State</th>
					<th scope="col">Tools</th>					
				</tr>
			</thead>
			<tbody>
				<?php

				require 'db_con.php';

				$sql = "SELECT * FROM schedule_list WHERE status='Pending' OR status='Declined'";
				$result = $connection->query($sql);

				if (!$result) {
					die("Invalid query: " . $connection->error);
				}

				//read data of each item
				while($row = $result->fetch_assoc()) {
					echo "
					<tr>
						<td>$row[id]</td>
						<td>$row[title]</td>
						<td style='display: none;'>$row[description]</td>
						<td>$row[start_datetime]</td>
						<td>$row[end_datetime]</td>
						<td style='display: none;'>$row[first_name]</td>
						<td style='display: none;'>$row[last_name]</td>
						<td style='text-transform: lowercase;'>$row[email]</td>
						<td>$row[phone]</td>
						<td style='display: none;'>$row[address]</td>
						<td>$row[status]</td>
                        <td style='display: none;'>$row[city]</td>
                        <td style='display: none;'>$row[owner_email]</td>
						<td>
                                    <button type='button' class='btn btn-secondary btn-sm view' id='view' style='width: 30px; margin-right: 1px;'><i class='fa fa-eye' aria-hidden='true'></i></button>
                                
                                    <button type='button' class='btn btn-success btn-sm submitbtn' id='submitbtn' style='width: 30px; margin-right: 1px;'><i class='fa fa-check-circle' aria-hidden='true'></i></button>

                                    <button type='button' class='btn btn-danger btn-sm declinebtn' id='declinebtn' style='width: 30px;'><i class='fa fa-times-circle' aria-hidden='true'></i></button>
                                    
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

            <div class="tab-pane" id="profile">
                <div class="row border g-0 rounded shadow-sm">
                    <div class="col p-4">
                        

     	<div class="container_my-5" style="width: 100%; box-shadow: 0 0 2px 0 #222; margin-top: 10px;">

		<table class="table" id="myTable1" style="width: 100%;">
			<thead>
				<tr>
					<th scope="col">Ref. ID</th>
                    <th scope="col">Property Name</th>
                    <th scope="col" style="display: none;">Description</th>
                    <th scope="col">Added Date</th>
                    <th scope="col">Additional Date</th>
                    <th scope="col" style="display: none;">First Name</th>
                    <th scope="col" style="display: none;">Last Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col" style="display: none;">Address</th>
                    <th scope="col">Status</th>
                    <th scope="col" style="display: none;">City</th>
                    <th scope="col" style="display: none;">State</th>
                    <th scope="col">Tools</th>      				
				</tr>
			</thead>
			<tbody>
				<?php

                $sql = "SELECT * FROM schedule_list WHERE status='Approved' ORDER BY city ASC";

                $result = $connection->query($sql);

                if (!$result) {
                    die("Invalid query: " . $connection->error);
                }

                //read data of each item
                while($row = $result->fetch_assoc()) {
                    echo "
                    <tr>
                        <td>$row[id]</td>
                        <td>$row[title]</td>
                        <td style='display: none;'>$row[description]</td>
                        <td>$row[start_datetime]</td>
                        <td>$row[end_datetime]</td>
                        <td style='display: none;'>$row[first_name]</td>
                        <td style='display: none;'>$row[last_name]</td>
                        <td style='text-transform: lowercase;'>$row[email]</td>
                        <td>$row[phone]</td>
                        <td style='display: none;'>$row[address]</td>
                        <td>$row[status]</td>
                        <td style='display: none;'>$row[city]</td>
                        <td style='display: none;'>$row[owner_email]</td>
                        <td>
                                    <button type='button' class='btn btn-secondary btn-sm view' id='view' style='width: 35px; margin-right: 1px;'><i class='fa fa-eye' aria-hidden='true'></i></button>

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

            <div class="tab-pane" id="Payed">
                <div class="row border g-0 rounded shadow-sm">
                    <div class="col p-4">
                        

        <div class="container_my-5" style="width: 100%; box-shadow: 0 0 2px 0 #222; margin-top: 10px;">

        <table class="table" id="myTable2" style="width: 100%;">
            <thead>
                <tr>
                    <th scope="col">Ref. ID</th>
                    <th scope="col">Property Name</th>
                    <th scope="col" style="display: none;">Description</th>
                    <th scope="col">Added Date</th>
                    <th scope="col">Additional Date</th>
                    <th scope="col" style="display: none;">First Name</th>
                    <th scope="col" style="display: none;">Last Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col" style="display: none;">Address</th>
                    <th scope="col">Status</th>
                    <th scope="col" style="display: none;">City</th>
                    <th scope="col" style="display: none;">State</th>
                    <th scope="col">Tools</th>                      
                </tr>
            </thead>
            <tbody>
                <?php

                $sql = "SELECT * FROM schedule_list WHERE status='Upcoming' ORDER BY city ASC";

                $result = $connection->query($sql);

                if (!$result) {
                    die("Invalid query: " . $connection->error);
                }

                //read data of each item
                while($row = $result->fetch_assoc()) {
                    echo "
                    <tr>
                        <td>$row[id]</td>
                        <td>$row[title]</td>
                        <td style='display: none;'>$row[description]</td>
                        <td>$row[start_datetime]</td>
                        <td>$row[end_datetime]</td>
                        <td style='display: none;'>$row[first_name]</td>
                        <td style='display: none;'>$row[last_name]</td>
                        <td style='text-transform: lowercase;'>$row[email]</td>
                        <td>$row[phone]</td>
                        <td style='display: none;'>$row[address]</td>
                        <td>$row[status]</td>
                        <td style='display: none;'>$row[city]</td>
                        <td style='display: none;'>$row[owner_email]</td>
                        <td>
                                    <button type='button' class='btn btn-secondary btn-sm view1' id='view1' style='width: 35px; margin-right: 1px;'><i class='fa fa-eye' aria-hidden='true'></i></button>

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

            <div class="tab-pane" id="contact">
                <div class="row border g-0 rounded shadow-sm">
                    <div class="col p-4">
             

        <form action="Add_about.php" method="POST" class="form_body" autocomplete="off" enctype="multipart/form-data">

            <input type="hidden" name="update_id" id="update_id" value="1">

            <div class="form-group" id="sched">
                <textarea name="textarea" id="default" class="form-control Content">
                    <div class="row">
                        <div class="col-lg-12">

                        <table id="schedlist" style="border-collapse: collapse;
  width: 100%;">
                          <tr>
                            <th style="background-color: darkgray;">Property Name</th>
                            <th style="background-color: darkgray;">Date & Time</th>
                            <th style="background-color: darkgray;">Address</th>
                          </tr>

                             <?php

                                $query = "SELECT * FROM schedule_list WHERE status='Upcoming'";
                                $query_run = mysqli_query($connection, $query);
                                $check_data = mysqli_num_rows($query_run) > 0;

                                if($check_data)
                                {

                                    while($row = mysqli_fetch_assoc($query_run))
                                    {
                            ?>

                          <tr>

                                <td><?php echo $row['title']; ?></td>
                                <td><?php echo $row['start_datetime']; ?></td>
                                <td><?php echo $row['address']; ?>, <?php echo $row['city']; ?> <?php echo $row['owner_email']; ?></td>
                          </tr>

                             <?php
                                }
                            }
                           
                            ?>

                      </table>
                            
                        </div>

                    </div>
                </textarea>
            </div>

             

           </form>

                    </div>
                    </div>
            </div>
        </div>

		</div>

	</section>




<!-- JS LINKS -->
<script src="js/main.js"></script>
<script src="tinymce/tinymce.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js_calendar/script1.js"></script>


<!-- // Rich textbox Editor For Content (JS FUNCTION) -->
<script>
    tinymce.init({
    selector: 'textarea#default',
    width: 1120,
    height: 450,
    plugins:[
        'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'prewiew', 'anchor', 'pagebreak',
        'searchreplace', 'wordcount', 'visualblocks', 'code', 'fullscreen', 'insertdatetime', 'media', 
        'table', 'emoticons', 'template', 'codesample'
    ],
    toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify |' + 
    'bullist numlist outdent indent | link image | print preview media fullscreen | ' +
    'forecolor backcolor emoticons',
    menu: {
        favs: {title: 'menu', items: 'code visualaid | searchreplace | emoticons'}
    },
    menubar: 'favs file edit view insert format tools table',
    content_style: 'body{font-family:Helvetica,Arial,sans-serif; font-size:16px}'
});
</script>

<!-- Datatable Searchbox (JS FUNCTION) -->
<script>
        $(document).ready(function () {

            $('#myTable').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [8, 25, 50, -1],
                    [8, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search here.....",
                }
            });

        });
    </script>

    <script>
        $(document).ready(function () {

            $('#myTable1').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [8, 25, 50, -1],
                    [8, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search here.....",
                }
            });

        });
    </script>

     <script>
        $(document).ready(function () {

            $('#myTable2').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [8, 25, 50, -1],
                    [8, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search here.....",
                }
            });

        });
    </script>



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


 <!-- Event Details Modal (CALENDAR DISPLAY) -->

<?php 
	$schedules = $connection->query("SELECT * FROM `schedule_list`");
	$sched_res = [];
	foreach($schedules->fetch_all(MYSQLI_ASSOC) as $row){
	    $row['sdate'] = date("F d, Y h:i A",strtotime($row['start_datetime']));
	    $row['edate'] = date("F d, Y h:i A",strtotime($row['end_datetime']));
	    $sched_res[$row['id']] = $row;
	}
	?>
	<?php 
	if(isset($connection)) $connection->close();
?>

<script>
    var scheds = $.parseJSON('<?= json_encode($sched_res) ?>')
</script>


<!-- View POP UP FORM (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('.view1').on('click', function () {

                $('#ViewModal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#update_id').val(data[0]);
                $('#prop_name').val(data[1]);
                $('#UP_address').val(data[9]);
                $('#UP_first_name').val(data[5]);
                $('#UP_last_name').val(data[6]);
                $('#UP_email').val(data[7]);
                $('#UP_phone').val(data[8]);
                $('#UP_start_datetime').val(data[3]);
                $('#UP_end_datetime').val(data[4]);
                $('#UP_description').val(data[2]);
                $('#UP_city').val(data[11]);
                $('#UP_state').val(data[12]);
                
            });
        });
    </script>

<!-- UPDATE POP UP FORM (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('.view').on('click', function () {

                $('#EditModal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#update_id').val(data[0]);
                $('#prop_name').val(data[1]);
                $('#UP_address').val(data[9]);
                $('#UP_first_name').val(data[5]);
                $('#UP_last_name').val(data[6]);
                $('#UP_email').val(data[7]);
                $('#UP_phone').val(data[8]);
                $('#UP_start_datetime').val(data[3]);
                $('#UP_end_datetime').val(data[4]);
                $('#UP_description').val(data[2]);
                $('#UP_city').val(data[11]);
                $('#UP_state').val(data[12]);
                
            });
        });
    </script>

<!-- Approve POP UP FORM (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('.submitbtn').on('click', function () {

                $('#ApprovedModal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#approve_id').val(data[0]);
                $('#Aphone1').val(data[8]);
                $('#Asubj').val(data[1]);
                $('#Aemail1').val(data[7]);
                $('#app_data').val(data[3]);
                $('#Aadd').val(data[9]);
                $('#Acity').val(data[11]);
                $('#Astate').val(data[12]);
                
            });
        });
    </script>

    <!-- Declined POP UP FORM (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('.declinebtn').on('click', function () {

                $('#DeclinedModal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#decline_id').val(data[0]);
                $('#Dphone1').val(data[8]);
                $('#Dsubj').val(data[1]);
                $('#Demail1').val(data[7]);
                $('#Dapp_data').val(data[3]);
                $('#Dadd').val(data[9]);
                $('#Dcity').val(data[11]);
                $('#Dstate').val(data[12]);
                
            });
        });
    </script>


    <!-- UPDATE POP UP FORM (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('.resbtn').on('click', function () {

                $('#ReschedModal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                
            });
        });
    </script>

    <script>
        $(document).ready(function () {

            $('.sendbtn').on('click', function () {

                $('#ConfirmModal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                
            });
        });
    </script>

     <script>
        function validation_resched(){
            var email=document.forms['reschedform']['email1'];
            var phonenum=document.forms['reschedform']['phone1'];

            // var sdate = new Date(document.forms['reschedform']['resch_data']);

            var lname = new Date(document.getElementById("resch_data").value);

            var vemail=/^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var letters=/^[a-zA-Z ]*$/;
            var pnum=/[0-9]/;
            var plet=/([a-z].*[A-Z])/;
            var currentDate = new Date();


            //DATE VALIDATION
            if(lname ==''){
                alert('Please Choose Your Prefer Local Date & Time. Please Click the Cancel Button to Confirm.'); 
                return false;
            }
            else if(lname <= currentDate){
                alert('Please Choose The Right Local Date & Time. Please Click the Cancel Button to Confirm.'); 
                return false;
            }



            //EMAIL
            if(email.value==''){

                alert('Email must be filled.'); 
                return false;
            }
            else if(!email.value.match(vemail)){
                alert('Input valid Email Address.'); 
                return false;                
            }

            
            //CONTACT NUMBER
            if(phonenum.value==''){
                alert('Phone Number must be filled.'); 
                return false;
            }
            else if(phonenum.value.length!=11){
                alert('Contact Number only consist of 11 numeric character.'); 
                return false;              
            }
            else if(!phonenum.value.match(pnum)){
                alert('"Contact Number only consist of 11 numeric character.'); 
                return false;                 
            }

            
           
            return true;

        }

    </script>


</body>
</html>