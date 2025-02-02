<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

date_default_timezone_set('Asia/Manila');

// Decode the incoming JSON data
$data = json_decode(file_get_contents("php://input"), true);

// Check if all required fields are present
if (!isset($data['borrowerName']) || !isset($data['borrowerEmail']) || !isset($data['dateReturn']) || !isset($data['borrowersDate']) || !isset($data['devices'])) {
    echo json_encode(["success" => false, "error" => "Invalid input data"]);
    exit;
}

$borrowerName = $conn->real_escape_string($data['borrowerName']);
$borrowerEmail = $conn->real_escape_string($data['borrowerEmail']);
$borrowersDate = $conn->real_escape_string($data['borrowersDate']);
$returnDate = $conn->real_escape_string($data['dateReturn']);
$devices = $data['devices'];

foreach ($devices as $device) {
    $deviceId = $conn->real_escape_string($device['id']);

    // Update device status to 'Inactive'
    $sql = "UPDATE table_inventory 
            SET status = 'Inactive', 
                borrowers_name = '$borrowerName', 
                borrowers_date = '$borrowersDate', 
                borrowers_returned_date = '$returnDate', 
                borrowers_email = '$borrowerEmail'
            WHERE id = '$deviceId'";

    if (!$conn->query($sql)) {
        echo json_encode(["success" => false, "error" => $conn->error]);
        exit;
    }
}

// Return a success response
echo json_encode(["success" => true]);
?>