<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

ob_clean();

$response = ['icon' => 'error', 'message' => 'Invalid request.'];


if (isset($_POST['request_peripheral']) && $_POST['request_peripheral'] === "true") {
    
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $response = ['icon' => 'error', 'message' => 'Invalid CSRF token.'];
        echo json_encode($response);
        exit;
    }

    // Get and sanitize form data
    $peripheralValue = $_POST['peripheral_value'];
    $requestor = mysqli_real_escape_string($conn, $_POST['requestor']);
    $measure = (int)$_POST['measure'];
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $dateRequested = $_POST['date_requested'];

    // Validate date format
    if (!DateTime::createFromFormat('Y-m-d', $dateRequested)) {
        $response = ['icon' => 'error', 'message' => 'Invalid date format.'];
        echo json_encode($response);
        exit;
    }

    // Split and validate consumable data
    $peripheralData = explode('|', $peripheralValue);
    if (count($peripheralData) < 5) {
        $response = ['icon' => 'error', 'message' => 'Invalid peripheral data.'];
        echo json_encode($response);
        exit;
    }

    $peripheralID = (int)$peripheralData[0];
    $peripheral = mysqli_real_escape_string($conn, $peripheralData[1]);
    $brand = mysqli_real_escape_string($conn, $peripheralData[2]);
    $model = mysqli_real_escape_string($conn, $peripheralData[3]);
    $availableQuantity = (int)$peripheralData[4];

    // Check if requested measure exceeds available stock
    if ($measure > $availableQuantity) {
        $response = ['icon' => 'error', 'message' => 'Requested measure exceeds available stock.'];
        echo json_encode($response);
        exit;
    }

    // Use transaction for consistency
    mysqli_begin_transaction($conn);
    try {
        // Insert into the requested peripheral table
        $insertQuery = "INSERT INTO table_requested_peripheral (peripheral, requestor, measure, department, date_requested) 
                        VALUES ('$peripheral', '$requestor','$measure', '$department', '$dateRequested')";
        if (!mysqli_query($conn, $insertQuery)) {
            throw new Exception('Failed to insert request.');
        }

        // Update inventory quantity
        $updateQuery = "UPDATE table_peripheral 
                        SET measure = measure - $measure 
                        WHERE id = $peripheralID";
        if (!mysqli_query($conn, $updateQuery)) {
            throw new Exception('Failed to update inventory.');
        }

        mysqli_commit($conn);
        $response = ['icon' => 'success', 'message' => 'Request successfully processed.'];
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $response = ['icon' => 'error', 'message' => $e->getMessage()];
    }
}

// Ensure single clean JSON response
echo json_encode($response);
exit;
?>