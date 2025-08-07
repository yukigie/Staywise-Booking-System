<?php
	require 'db_con.php';
	
	$sql = "SELECT user, message, timestamp FROM messages ORDER BY timestamp ASC";
	$result = $connection->query($sql);

	$messages = array();

	if ($result->num_rows > 0) {
	    while($row = $result->fetch_assoc()) {
	        $messages[] = $row;
	    }
	}

	echo json_encode($messages);

	$connection->close();
?>
