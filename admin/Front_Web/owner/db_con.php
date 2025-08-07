<?php
$hostname = "localhost";
$username ="root";
$password = "";
$database = "db_realestate";

//Create Connection
$connection = new mysqli($hostname, $username, $password, $database);

//check connection
if ($connection->connect_error) {
	die("Connection Failed: " . $connection->connect_error);
}