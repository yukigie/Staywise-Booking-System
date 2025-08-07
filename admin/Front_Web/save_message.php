<?php
    
    require 'db_con.php';

    $user = $_POST['user'];
    $message = $_POST['message'];

    $sql = "INSERT INTO messages (user, message) VALUES ('$user', '$message')";

    if ($connection->query($sql) === TRUE) {
        echo "Message saved successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $connection->error;
    }

    $connection->close();
?>

