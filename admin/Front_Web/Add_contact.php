<?php 
require_once('db_con.php');
if($_SERVER['REQUEST_METHOD'] !='POST'){
    echo "<script> alert('Error: No data to save.'); location.replace('./') </script>";
    $connection->close();
    exit;
}
extract($_POST);
$allday = isset($allday);

if(empty($id)){
    $sql = "INSERT INTO `tbl_feedback` (`Full_Name`,`Email`,`Phone`,`Subject`,`Message`) VALUES ('$Full_Name','$Email','$Phone','$Subject','$Message')";

    $sql1 = "INSERT INTO `tbl_contact` (`Name`,`Phone`,`Email`) VALUES ('$Full_Name','$Phone','$Email')";
}

$save = $connection->query($sql);
$save1 = $connection->query($sql1);

if($save && $save1){
    echo "<script> alert('Your Feeback Has Been Sent, The Agent Will Promptly See and Response With It Thru Your Email. Thank You For Your Time & Efforts!'); location.replace('Contact.php') </script>";
}else{
    echo "<pre>";
    echo "An Error occured.<br>";
    echo "Error: ".$connection->error."<br>";
    echo "SQL: ".$sql."<br>";
    echo "</pre>";
}
$connection->close();
?>