<?php 
require_once('db_con.php');

session_start();

   $email = $_SESSION['email'];


if($_SERVER['REQUEST_METHOD'] !='POST'){
    echo "<script> alert('Error: No data to save.'); location.replace('./') </script>";
    $connection->close();
    exit;
}
extract($_POST);
$allday = isset($allday);

if(empty($id)){
    $sql = "INSERT INTO `schedule_list` (`title`,`description`,`start_datetime`,`end_datetime`,`first_name`,`last_name`,`email`,`phone`,`address`,`status`,`city`,`owner_email`,`Guest`) VALUES ('$title','$description','$start_datetime','$end_datetime','$first_name','$last_name','$email2','$phone','$address','$status','$city','$email','$guest')";

    $sql1 = "INSERT INTO `tbl_contact` (`Name`,`Phone`,`Email`) VALUES ('$last_name','$phone','$email')";

}else{
    $sql = "UPDATE `schedule_list` set `title` = '{$title}', `description` = '{$description}', `start_datetime` = '{$start_datetime}', `end_datetime` = '{$end_datetime}', `first_name` = '{$first_name}', `last_name` = '{$last_name}', `email` = '{$email}', `phone` = '{$phone}' where `id` = '{$id}'";

    $sql1 = "UPDATE `schedule_list` set `title` = '{$title}', `description` = '{$description}', `start_datetime` = '{$start_datetime}', `end_datetime` = '{$end_datetime}', `first_name` = '{$first_name}', `last_name` = '{$last_name}', `email` = '{$email}', `phone` = '{$phone}' where `id` = '{$id}'";
}
$save = $connection->query($sql);
$save1 = $connection->query($sql1);

if($save && $save1){
    echo "<script> alert('Schedule Successfully Saved.'); location.replace('Owner_Appointments.php') </script>";
}else{
    echo "<pre>";
    echo "An Error occured.<br>";
    echo "Error: ".$connection->error."<br>";
    echo "SQL: ".$sql."<br>";
    echo "</pre>";
}
$connection->close();
?>