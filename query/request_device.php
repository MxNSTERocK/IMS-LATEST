<?php
ob_start();
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the device name from the POST request
    $deviceName = $_POST['deviceName'];

    // Step 1: Check the available devices for the requested device
    $checkSql = "SELECT COUNT(*) as device_count FROM table_inventory WHERE its_device = ? AND mark_borrowed = 0";
    $stmt = $conn->prepare($checkSql);
    $stmt->bind_param('s', $deviceName);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $deviceCount = $row['device_count'];

    // Debugging: Print the available devices count
    // echo "Device Count (Available): " . $deviceCount . "<br>";

    if ($deviceCount > 0) {
        // Step 2: Mark one device as borrowed (update the `mark_borrowed` column)
        $updateInventorySql = "UPDATE table_inventory SET mark_borrowed = 1 WHERE its_device = ? AND mark_borrowed = 0 LIMIT 1";
        $stmt = $conn->prepare($updateInventorySql);
        $stmt->bind_param('s', $deviceName);
        $stmt->execute();

        // Debugging: Check if the update was successful
        // echo "Inventory update executed.<br>";
        // echo "Affected Rows in Inventory Update: " . $stmt->affected_rows . "<br>";  // Debugging line

        // Step 3: Check the remaining available devices in table_inventory
        $checkAvailableSql = "SELECT COUNT(*) as available_count FROM table_inventory WHERE its_device = ? AND mark_borrowed = 0";
        $stmt = $conn->prepare($checkAvailableSql);
        $stmt->bind_param('s', $deviceName);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $availableCount = $row['available_count'];

        // Debugging: Print available devices after the borrow action
        // echo "Available Count after Borrow: " . $availableCount . "<br>";

        // Step 4: Update request_type based on available devices count
        if ($availableCount == 0) {
            $updateDeviceSql = "UPDATE table_devices SET request_type = 0 WHERE device_name = ?";
            $stmt = $conn->prepare($updateDeviceSql);
            $stmt->bind_param('s', $deviceName);
            $stmt->execute();

            // Debugging: Print the result of the update query
            // echo "Request Type updated to 0 due to no available devices.<br>";
            // echo "Affected Rows in Request Type Update (No Devices): " . $stmt->affected_rows . "<br>"; // Debugging line
        } else {
            $updateDeviceSql = "UPDATE table_devices SET request_type = 1 WHERE device_name = ?";
            $stmt = $conn->prepare($updateDeviceSql);
            $stmt->bind_param('s', $deviceName);
            $stmt->execute();

            // Debugging: Print the result of the update query
            echo "Request Type updated to 1 due to available devices.<br>";
            // echo "Affected Rows in Request Type Update (Devices Available): " . $stmt->affected_rows . "<br>"; // Debugging line
        }

        // Return the updated device count to the client
        echo json_encode(['success' => true, 'deviceCount' => $availableCount]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No devices available!']);
    }
} 

// For the PUT request where the device is returned
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Handle device return when a device is removed from the selection
    $deviceName = $_POST['deviceName'];

    // Check if the device is currently borrowed
    $checkSql = "SELECT COUNT(*) as device_count FROM table_inventory WHERE its_device = ? AND mark_borrowed = 1";
    $stmt = $conn->prepare($checkSql);
    $stmt->bind_param('s', $deviceName);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $borrowedCount = $row['device_count'];

    // echo "Borrowed Device Count: " . $borrowedCount . "<br>";  // Debug output

    if ($borrowedCount > 0) {
        // Mark one device as returned (update `mark_borrowed` column to 0)
        $updateInventorySql = "UPDATE table_inventory SET mark_borrowed = 0 WHERE its_device = ? AND mark_borrowed = 1 LIMIT 1";
        $stmt = $conn->prepare($updateInventorySql);
        $stmt->bind_param('s', $deviceName);
        $stmt->execute();

        // Check the remaining available devices in table_inventory
        $checkAvailableSql = "SELECT COUNT(*) as available_count FROM table_inventory WHERE its_device = ? AND mark_borrowed = 0";
        $stmt = $conn->prepare($checkAvailableSql);
        $stmt->bind_param('s', $deviceName);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $availableCount = $row['available_count'];

        // Debugging: Print available devices after returning the device
        // echo "Available Device Count after Return: " . $availableCount . "<br>";

        // Step 4: Update request_type based on available devices count
        if ($availableCount > 0) {
            // Update the device's request_type to 1 (Available)
            $updateDeviceSql = "UPDATE table_devices SET request_type = 1 WHERE device_name = ?";
            $stmt = $conn->prepare($updateDeviceSql);
            $stmt->bind_param('s', $deviceName);
            $stmt->execute();

            // Debugging: Print the result of the update query
            // echo "Request Type updated to 1 (Devices Available after return).<br>";
        } else {
            // No available devices, set request_type to 0 (Not Available)
            $updateDeviceSql = "UPDATE table_devices SET request_type = 0 WHERE device_name = ?";
            $stmt = $conn->prepare($updateDeviceSql);
            $stmt->bind_param('s', $deviceName);
            $stmt->execute();

            // Debugging: Print the result of the update query
            // echo "Request Type updated to 0 (No available devices after return).<br>";
        }

        // Return success response
        echo json_encode(['success' => true, 'message' => 'Device returned successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No borrowed devices found to return!']);
    }
}
?>