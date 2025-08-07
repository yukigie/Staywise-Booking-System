<?php
$hostname = "localhost";
$username ="root";
$password = "";
$database = "db_realestate";

//Create Connection
$con = new mysqli($hostname, $username, $password, $database);

//check connection
if ($con->connect_error) {
	die("Connection Failed: " . $con->connect_error);
}