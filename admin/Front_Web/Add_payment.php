<?php 
require_once('db_con.php');

session_start();

$ID = $_SESSION['ID'];
$email = $_SESSION['email'];

if($_SERVER['REQUEST_METHOD'] !='POST'){
    echo "<script> alert('Error: No data to save.'); location.replace('./') </script>";
    $connection->close();
    exit;
}
extract($_POST);
$allday = isset($allday);

if(empty($id)){
    $sql = "INSERT INTO `tbl_payment` (`Prop_ID`,`Total_Night`,`Total_Cleaning`,`Total_Company`,`Check_In`,`Email`) VALUES ('$ID','$nightfee','$cleaningfee','$servicefee','$indate','$owneremail')";

    $sql1 = "UPDATE schedule_list SET status='Upcoming' WHERE email='$email' AND id='$ID' AND start_datetime='$indate'";
}

$save = $connection->query($sql);
$save1 = $connection->query($sql1);

if($save && $save1){
    echo "<script>location.replace('Pending.php') </script>";
}else{
    echo "<pre>";
    echo "An Error occured.<br>";
    echo "Error: ".$connection->error."<br>";
    echo "SQL: ".$sql."<br>";
    echo "</pre>";
}
$connection->close();
?>