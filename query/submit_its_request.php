<?php
ob_start();
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $borrowersEmail = $_POST['borrowers_email'];
    $borrowersName = $_POST['borrowers_name'];
    $dateDeployed = $_POST['date_deployed'];
    $borrowersReturnedDate = $_POST['borrowers_returned_date'];
    $selectedDevices = $_POST['selected_devices'];

    // Sanitize the inputs to avoid SQL injection
    $borrowersEmail = mysqli_real_escape_string($conn, $borrowersEmail);
    $borrowersName = mysqli_real_escape_string($conn, $borrowersName);
    $dateDeployed = mysqli_real_escape_string($conn, $dateDeployed);
    $borrowersReturnedDate = mysqli_real_escape_string($conn, $borrowersReturnedDate);
    $selectedDevices = mysqli_real_escape_string($conn, $selectedDevices);

    // Insert the data into the database
    $sql = "INSERT INTO table_device_requests (borrowers_email, borrowers_name, date_deployed, borrowers_returned_date, selected_devices)
            VALUES ('$borrowersEmail', '$borrowersName', '$dateDeployed', '$borrowersReturnedDate', '$selectedDevices')";

    if (mysqli_query($conn, $sql)) {
        echo "Request submitted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}