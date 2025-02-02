<?php
ob_start();
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $borrowerEmail = $_POST['borrowers_email'];
    $borrowerName = $_POST['borrowers_name'];
    $dateDeployed = $_POST['date_deployed'];
    $returnDate = $_POST['borrowers_returned_date'];
    $selectedDevices = json_decode($_POST['selectedDevices']); // List of selected devices

    // Insert borrower request into database (assuming you have a table for it)
    $insertRequestSql = "INSERT INTO table_borrow_requests (borrower_email, borrower_name, date_deployed, return_date) 
                         VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insertRequestSql);
    $stmt->bind_param('ssss', $borrowerEmail, $borrowerName, $dateDeployed, $returnDate);
    $stmt->execute();

    // Update inventory and device status for each selected device
    foreach ($selectedDevices as $deviceName) {
        // Update the inventory table to mark the device as borrowed
        $updateInventorySql = "UPDATE table_inventory SET is_borrowed = 1 WHERE its_device = ? AND is_borrowed = 0 LIMIT 1";
        $stmt = $conn->prepare($updateInventorySql);
        $stmt->bind_param('s', $deviceName);
        $stmt->execute();

        // If no devices are left, update the device status to out of stock
        $checkDeviceSql = "SELECT COUNT(*) as device_count FROM table_inventory WHERE its_device = ? AND is_borrowed = 0";
        $stmt = $conn->prepare($checkDeviceSql);
        $stmt->bind_param('s', $deviceName);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        if ($row['device_count'] == 0) {
            $updateDeviceSql = "UPDATE table_devices SET request_type = 0 WHERE device_name = ?";
            $stmt = $conn->prepare($updateDeviceSql);
            $stmt->bind_param('s', $deviceName);
            $stmt->execute();
        }
    }

    echo json_encode(['success' => true]);
}

?>