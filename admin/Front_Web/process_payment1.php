<?php
// Database connection
require_once('db_con.php');

session_start();

// Get the form data
$card_number = $_POST['card_number'];
$expiration = $_POST['expiration'];
$cvv = $_POST['cvv'];
$zip_code = $_POST['zip_code'];

// Initialize the response
$response = array('success' => false, 'errors' => array());

// Check the card number
$query = "SELECT * FROM mock_payment WHERE card_number = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("s", $card_number);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    $response['errors']['card_number'] = 'Card Number is incorrect';
}

// Check the expiration date
$query = "SELECT * FROM mock_payment WHERE expiration = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("s", $expiration);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    $response['errors']['expiration'] = 'Expiration date is incorrect';
}

// Check the CVV
$query = "SELECT * FROM mock_payment WHERE cvv = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("s", $cvv);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    $response['errors']['cvv'] = 'CVV is incorrect';
}

// Check the zip code
$query = "SELECT * FROM mock_payment WHERE zip_code = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("s", $zip_code);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    $response['errors']['zip_code'] = 'Zip Code is incorrect';
}

// If there are no errors, set success to true
if (empty($response['errors'])) {
    $response['success'] = true;
}

echo json_encode($response);

$stmt->close();
$connection->close();
?>