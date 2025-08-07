<?php

require 'db_con.php';

session_start();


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

	<title>Profile</title>

<!-- Internal CSS for Profile Page -->
    <style>
       .pro-container {
        padding: 30px;
       }

       .img-container {
        padding: 30px;
        box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;
        width: 50%;
        height: 80%;
        border-radius: 10px;
       }

       .img-container img {
        border-radius: 50%;
        margin-bottom: 20px;
       }

       .img-container #changeprfl {
        position: absolute;
       }

       .img-container a {
        display: block;
        margin-bottom: 10px;
       }

       .details {
        padding: 20px;
       }

       .details .search-btn {
        color: #333;
        position: absolute;
        z-index: 1;
       }

       .details .search-btn:hover {
        color: #fff;
       }

       .details i:hover {
        color: #fff;
       }

       #appointmodal .modal-content {
        padding: 20px;
       }
       #appointmodal .modal-content p {
        text-transform: none;
       }
       .modal-content button {
        color: #333;
        float: right;
        margin-top: 30px;
       }
       .modal-content button:hover {
        color: #fff;
       }

       #profilemodal .modal-content{
        text-align: left;
       }

       #profilemodal .modal-content input {
        box-shadow: none;
        margin-bottom: 20px;
       }

       #profilemodal #upimg {
        margin-top: -10px;
        background-color: transparent;
        padding: 3px 7px 3px 7px;
        border-radius: 60px;
        border: transparent;
        font-size: 14px;
        text-decoration: underline;
       }

       #profilemodal #upimg:hover {
        background-color: lightgray;
        color: #333;
        text-decoration: none;
       }

       .profile-cont {
         height: 100%;
         width: 100%;
         background-color: white;
         z-index: 10;
         padding: 20px;
         margin-top: -26px;
         position: relative;
       }

       .profile-cont h5 {
         margin-top: 10px;
       }

       .profile-cont p {
         margin-left: 10px;
         margin-top: 10px;
       }

       .profile-cont .search-btn {
         width: 30%;
         color: #333;
         margin-top: 20px;
         float: right;
         margin-right: 40px;
       }

       .profile-cont .search-btn:hover {
        color: #fff;
       }

       #detailmodal .modal-content input,
       #detailmodal .modal-content select {
        box-shadow: none;
        margin-bottom: 20px;
       }

    </style>

</head>
<body style="background: #FFFF; overflow-x: hidden;">



<!-- Navigation -->

	<?php include 'Navigation.php';

    if(isset($_POST['upimg']))
    {   
         
        //inserting image to database
       
          $fileName = $_FILES["Image"]["name"];
          $fileSize = $_FILES["Image"]["size"];
          $tmpName = $_FILES["Image"]["tmp_name"];

           $validImageExtension = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
          $imageExtension = explode('.', $fileName);
          $imageExtension = strtolower(end($imageExtension));

          $newImageName = uniqid();
          $newImageName .= '.' . $imageExtension; 

          move_uploaded_file($tmpName, 'profile_img/' . $newImageName); 


    do {

          $query = "UPDATE `tbl_profile` SET `Picture` = '{$newImageName}' where `Email` = '{$email}'";

        $query_run = mysqli_query($connection, $query);

                if($query_run)
                {
                    echo '<script> alert("Profile Picture Has Been Succesfully Updated!"); </script>';
                   
                }
                else
                {
                    echo '<script> alert("Data Not Update"); </script>';
                }
                
            } while (false);
          }


// Updating the Full Name

        if(isset($_POST['search-btn']))
    {   
         
        $Full_Name = $_POST['Full_Name'];


    do {

          $query = "UPDATE `usertable` SET `name` = '{$Full_Name}' where `email` = '{$email}'";

        $query_run = mysqli_query($connection, $query);

                if($query_run)
                {
                    echo '<script> alert("Profile Has Been Succesfully Updated!"); </script>';
                   
                }
                else
                {
                    echo '<script> alert("Data Not Update"); </script>';
                }
                
            } while (false);
          }


// Inserting About Details

        if(isset($_POST['about-btn']))
    {   
         
        $intlang = $_POST['int-lang'];
        $intskill = $_POST['int-skill'];
        $intadd = $_POST['int-add'];
        $intabout = $_POST['int-about'];



    do {

          $query = "INSERT INTO tbl_profile (`Picture`,`Language`,`Skills`,`Address`,`About`,`Email`) VALUES ('pic','$intlang','$intskill','$intadd','$intabout','$email')";

        $query_run = mysqli_query($connection, $query);

                if($query_run)
                {
                    echo '<script> alert("Thank You for sharing something about yourself!"); </script>';
                   
                }
                else
                {
                    echo '<script> alert("Data Not Update"); </script>';
                }
                
            } while (false);
          }


// Updating the About Details

        if(isset($_POST['edit-btn']))
    {   
         
        $editlang = $_POST['edit-lang'];
        $editadd = $_POST['edit-add'];
        $editskill = $_POST['edit-skill'];
        $editabout = $_POST['edit-about'];


    do {

          $query = "UPDATE `tbl_profile` SET `Language` = '{$editlang}',`Skills` = '{$editskill}',`Address` = '{$editadd}',`About` = '{$editabout}' where `email` = '{$email}'";

        $query_run = mysqli_query($connection, $query);

                if($query_run)
                {
                    echo '<script> alert("Details Has Been Succesfully Updated!"); </script>';
                   
                }
                else
                {
                    echo '<script> alert("Data Not Update"); </script>';
                }
                
            } while (false);
          }




?>

    <h3 style="margin-top: 2%; margin-left: 20%; opacity: .8;">Your Profile</h3>

	<div class="pro-container">
        <div class="row">
            <div class="col-md-6">
                <center>
                <div class="img-container">

    <?php

    $query = "SELECT * FROM tbl_profile WHERE Email ='$email'";
    $query_run = mysqli_query($connection, $query);
    $check_data = mysqli_num_rows($query_run) > 0;

    if($check_data)
    {

        while($row = mysqli_fetch_assoc($query_run))
        {

    ?>

                 <img src="profile_img/<?php echo $row['Picture']; ?>" id="changeprfl" width = 160 height = 160>

    <?php

        }
    }

    ?>
                  <img src="img/user2.png" width = 160 height = 160>

 <?php

    $query = "SELECT * FROM usertable WHERE email ='$email'";
    $query_run = mysqli_query($connection, $query);
    $check_data = mysqli_num_rows($query_run) > 0;

    if($check_data)
    {

        while($row = mysqli_fetch_assoc($query_run))
        {

    ?>

                 <h3><?php echo $row['name']; ?></h3>

    
                    
                    <a href="#" id="profilebtn">Edit Profile</a>
                    <a href="#" id="changepass" style="margin-bottom: 40px;">Change Password</a><i class="fa fa-" aria-hidden="truse"></i>

                    <h6 style="float: left; margin-top: -15px;">Verified Email
                    <i class="fa fa-check-circle" aria-hidden="true"></i></h6>
                    <p style="text-transform: lowercase; font-size: 14px; opacity: .8; float: left; font-weight: 500; margin-top: -13px;"><?php echo $row['email']; ?></p>

            <?php

        }
    }

    ?>

                </div>
                </center>
            </div>


             <div class="col-md-6">
                <div class="details">
                    <p>Add Some Details About Yourself.</p>
                    <button class="search-btn" id="add-btn" name="add-btn" role="button"><span class="text">Add Here&nbsp;<i class="fa fa-plus-circle" aria-hidden="true"></i></span></button>
                </div>

    <?php

        $query = "SELECT * FROM tbl_profile WHERE email ='$email'";
        $query_run = mysqli_query($connection, $query);
        $check_data = mysqli_num_rows($query_run) > 0;

        if ($check_data) {
            while ($row = mysqli_fetch_assoc($query_run)) {
                $language = !empty($row['Language']) ? $row['Language'] : null;
                $skills = !empty($row['Skills']) ? $row['Skills'] : null;
                $address = !empty($row['Address']) ? $row['Address'] : null;
                $about = !empty($row['About']) ? $row['About'] : null;

                // Only echo the profile-cont div if at least one of the fields has a value
                if ($language || $skills || $address || $about) {
                    echo '<div class="profile-cont">
                            <div class="row">';

                    if ($language) {
                        echo '<div class="col-md-6">
                                <h5>Language</h5>
                                <p>' . $language . '</p>
                            </div>';
                    }

                    if ($skills) {
                        echo '<div class="col-md-6">
                                <h5>Skills</h5>
                                <p>' . $skills . '</p>
                            </div>';
                    }

                    if ($address) {
                        echo '<div class="col-md-12">
                                <h5>Address</h5>
                                <p>' . $address . '</p>
                            </div>';
                    }

                    if ($about) {
                        echo '<div class="col-md-12">
                                <h5>About</h5>
                                <p>' . $about . '</p>
                            </div>';
                    }

                    echo '  </div>
                            <button type="submit" class="search-btn" id="editbtn" name="editbtn" role="button"><span class="text">Update Details&nbsp;<i class="fa fa-pencil" aria-hidden="true"></i></span></button>
                        </div>';
                }
            }
        }

?>


<!-- Change Password Modal (Bootstrap MODAL) -->

    <div class="modal fade" id="appointmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="padding-top: 0px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal">
                
                 <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: #333; background-color: transparent; border: none; text-align: right; margin-top: -20px;">
                        <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                    </button>

              
                    <div class="modal-body content-center" style="text-align: center; padding: 1px 1px 1px 1px;">

                 

                <h5 style="margin-bottom: 30px; margin-top: 20px; color: #333;">Changing your password requires you to login your account again.</h5>

                <p style="margin-top: 20px;">Would you like to Proceed?</p>
                <p style="margin-top: -20px;">This will redirect you to Another page.</p>

                 
                        <a href="new-password.php"><button class="search-btn" id="search-btn" name="search-btn" role="button"><span class="text">Proceed&nbsp;<i class="fa fa-arrow-right" aria-hidden="true"></i></span></button></a>


                    </div>


                    </div>
                     


            </div>
        </div>

<!-- Profile Image Modal (Bootstrap MODAL) -->

    <div class="modal fade" id="profilemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="padding-top: 0px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal">
                
                 <div class="modal-header" style="padding: 10px 20px 20px 20px; text-align: center; background-color: #BB9155;">

                    <h4 class="modal-title" id="exampleModalLabel">Update Your Profile</h4>

                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: white; background-color: transparent; border: none; margin-top: -10px;">
                        <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                    </button>

                    <hr> 
                    <hr class="hr2">
                </div>

              
                <div class="modal-body" style="text-align: left; padding: 20px;">

                 <form action="Profile.php" method="POST" class="form-body" autocomplete="off" enctype="multipart/form-data">

                <h6 style="margin-bottom: 10px; margin-top: 20px; color: #333;">Change Image:</h6>


                <div class="form-group">
                    <input type="file" name="Image" id="Image" class="form-control Content" accept=".jpg, .jpeg, .png, .JPG, .JPEG, .PNG" required>
                 </div>
                
                 <button type="submit" name="upimg" id="upimg">Change</button>

                </form>

                <form action="Profile.php" method="POST" class="form-body" autocomplete="off" enctype="multipart/form-data">


                <h6 style="margin-bottom: 10px; margin-top: 30px; color: #333;">Full Name:</h6>

  <?php

    $query = "SELECT * FROM usertable WHERE email ='$email'";
    $query_run = mysqli_query($connection, $query);
    $check_data = mysqli_num_rows($query_run) > 0;

    if($check_data)
    {

        while($row = mysqli_fetch_assoc($query_run))
        {

    ?>
    
                <div class="form-group">
                    <input type="text" name="Full_Name" id="Full_Name" value="<?php echo $row['name']; ?>" class="form-control Content" required>
                 </div>

        <?php

        }
    }

    ?>
                        <button type="submit" class="search-btn" id="search-btn" name="search-btn" role="button"><span class="text">Update&nbsp;<i class="fa fa-pencil" aria-hidden="true"></i></span></button>
                </form>


                    </div>


                    </div>
                     


            </div>
        </div>


<!-- Insert Details Modal (Bootstrap MODAL) -->

    <div class="modal fade" id="detailmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="padding-top: 0px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal" style="width: 120%; margin-top: -90px; margin-left: -50px;">
                
                 <div class="modal-header" style="padding: 10px 20px 30px 20px; text-align: center; background-color: #BB9155;">

                    <h4 class="modal-title" id="exampleModalLabel">Tell Us About Yourself</h4>

                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: white; background-color: transparent; border: none; margin-top: -10px;">
                        <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                    </button>

                    <hr> 
                    <hr class="hr2">
                </div>

              
                <div class="modal-body" style="text-align: left; padding: 20px;">

                 <form action="Profile.php" method="POST" class="form-body" autocomplete="off" enctype="multipart/form-data">

                <h6 style="margin-bottom: 10px; margin-top: 20px; color: #333;">Language:</h6>


                 <div class="form-group">
                    <select name="int-lang" id="int-lang" class="form-control Content">
                        <option disabled style="text-transform: none;">Select a Language</option>
                        <option>Filipino</option>
                        <option>English</option>
                        <option>Spanish</option>
                        <option>Japanese</option>
                    </select>
                 </div>

                <h6 style="margin-bottom: 10px; margin-top: 30px; color: #333;">Skills:</h6>

                <div class="form-group">
                    <textarea rows="3" name="int-skill" id="int-skill" class="form-control Content"></textarea>
                 </div>

                 <h6 style="margin-bottom: 10px; margin-top: 30px; color: #333;">Address:</h6>

                <div class="form-group">
                    <textarea rows="3" name="int-add" id="int-add" class="form-control Content"></textarea>
                 </div>

                 <h6 style="margin-bottom: 10px; margin-top: 30px; color: #333;">About You:</h6>

                <div class="form-group">
                    <textarea rows="3" name="int-about" id="int-about" class="form-control Content"></textarea>
                 </div>



       
                        <button type="submit" class="search-btn" id="about-btn" name="about-btn" role="button"><span class="text">Save</span></button>
                </form>


                    </div>


                    </div>
                     


            </div>
        </div>


<!-- Edit Details Modal (Bootstrap MODAL) -->

    <div class="modal fade" id="Edetailmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="padding-top: 0px;">
        <div class="modal-dialog" role="document" id="Modal-DPlain">
            <div class="modal-content" id="PlainModal" style="width: 120%; margin-top: -90px; margin-left: -50px;">
                
                 <div class="modal-header" style="padding: 10px 20px 30px 20px; text-align: center; background-color: #BB9155;">

                    <h4 class="modal-title" id="exampleModalLabel">Tell Us About Yourself</h4>

                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: white; background-color: transparent; border: none; margin-top: -10px;">
                        <span aria-hidden="true" style="font-size: 27px;">&times;</span>
                    </button>

                    <hr> 
                    <hr class="hr2">
                </div>

              
                <div class="modal-body" style="text-align: left; padding: 20px;">

                 <form action="Profile.php" method="POST" class="form-body" autocomplete="off" enctype="multipart/form-data">

     <?php

    $query = "SELECT * FROM tbl_profile WHERE email ='$email'";
    $query_run = mysqli_query($connection, $query);
    $check_data = mysqli_num_rows($query_run) > 0;

    if($check_data)
    {

        while($row = mysqli_fetch_assoc($query_run))
        {

    ?>

                <h6 style="margin-bottom: 10px; margin-top: 20px; color: #333;">Language:</h6>


                 <div class="form-group">
                    <select name="edit-lang" id="edit-lang" class="form-control Content"  style="box-shadow: none;">
                        <option disabled style="text-transform: none;">Select a Language</option>
                        <option value="Filipino" <?php echo ($row['Language'] == 'Filipino') ? 'selected' : ''; ?>>Filipino</option>
                        <option value="English" <?php echo ($row['Language'] == 'English') ? 'selected' : ''; ?>>English</option>
                        <option value="Spanish" <?php echo ($row['Language'] == 'Spanish') ? 'selected' : ''; ?>>Spanish</option>
                        <option value="Japanese" <?php echo ($row['Language'] == 'Japanese') ? 'selected' : ''; ?>>Japanese</option>
                    </select>
                 </div>

                <h6 style="margin-bottom: 10px; margin-top: 30px; color: #333;">Skills:</h6>

                <div class="form-group">
                    <textarea rows="3" name="edit-skill" id="edit-skill" class="form-control Content"><?php echo $row['Skills']; ?></textarea>
                 </div>

                 <h6 style="margin-bottom: 10px; margin-top: 30px; color: #333;">Address:</h6>

                <div class="form-group">
                    <textarea rows="3" name="edit-add" id="edit-add" class="form-control Content"><?php echo $row['Address']; ?></textarea>
                 </div>

                 <h6 style="margin-bottom: 10px; margin-top: 30px; color: #333;">About You:</h6>

                <div class="form-group">
                    <textarea rows="3" name="edit-about" id="edit-about" class="form-control Content"><?php echo $row['About']; ?></textarea>
                 </div>

<?php

        }
    }

    ?>


                        <button type="submit" class="search-btn" id="edit-btn" name="edit-btn" role="button"><span class="text">Update</span></button>
                </form>


                    </div>


                    </div>
                     


            </div>
        </div>


<!-- JAVASCRIPT CODES -->

<!-- Change Pass Modal (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('#changepass').on('click', function () {

                $('#appointmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });

    </script>

    <!-- Profile Image Modal (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('#profilebtn').on('click', function () {

                $('#profilemodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });

    </script>

    <!-- Detail Modal (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('#add-btn').on('click', function () {

                $('#detailmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });

    </script>


    <!-- Edit Detail Modal (JS FUNCTION) -->

    <script>
        $(document).ready(function () {

            $('#editbtn').on('click', function () {

                $('#Edetailmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();
            });
        });

    </script>


</body>
</html>