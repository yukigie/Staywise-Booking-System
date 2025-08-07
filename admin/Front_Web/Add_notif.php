<?php 
require_once('db_con.php');

session_start();

$email = $_SESSION['email'];
$ID = $_SESSION['ID'];

if($_SERVER['REQUEST_METHOD'] !='POST'){
    echo "<script> alert('Error: No data to save.'); location.replace('./') </script>";
    $connection->close();
    exit;
}
extract($_POST);
$allday = isset($allday);

if(empty($id)){
    
    $sql = "INSERT INTO `tbl_notification` (`ID`,`Notif_Name`,`Message`,`Time`,`Active`,`Email`) 

    VALUES ('','You Booked A Reservation','You Sucessfully Booked A Reservation In Naic Cavite',NOW(),1,'$email')";

  }

$save = $connection->query($sql);

if($save){
    echo "<script>location.replace('./') </script>";
}else{
    echo "<pre>";
    echo "An Error occured.<br>";
    echo "Error: ".$connection->error."<br>";
    echo "SQL: ".$sql."<br>";
    echo "</pre>";
}
$connection->close();
?>