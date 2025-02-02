<?php
ob_start();
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
file_put_contents('debug.log', json_encode($_POST));
include '../database.php';
include '../activity_logger.php';

require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);

$response = [
    'success' => false, 
    'message' => 'An unexpected error occurred.',
    'activeDevices' => []
];

if (!isset($data['borrowers_email'], $data['borrowers_name'], $data['date_deployed'], $data['borrowers_returned_date'], $data['selectedDevices']) || !is_array($data['selectedDevices'])) {
    $response['message'] = 'Invalid JSON input or missing data.';
    echo json_encode($response);
    exit;
}

$borrowers_email = $conn->real_escape_string($data['borrowers_email']);
$borrowers_name = $conn->real_escape_string($data['borrowers_name']);
$date_deployed = $conn->real_escape_string($data['date_deployed']);
$pending = 'pending';
$date_returned = $conn->real_escape_string($data['borrowers_returned_date']);
$selectedDevices = $data['selectedDevices'];
$user_role = $conn->real_escape_string($data['user_role']);
$gatepass = $conn->real_escape_string($data['gatepass']);

$devicesString = implode(', ', $selectedDevices);

$conn->begin_transaction();

try {
    // Insert borrow request into table_borrow and get the inserted ID
    // $borrowRequestQuery = "INSERT INTO table_borrow (borrowers_email, borrowers_name, date_deployed, returned_date, is_pending, devices) 
    //                        VALUES ('$borrowers_email', '$borrowers_name', '$date_deployed', '$date_returned', '$pending', '$devicesString')";
    // if (!$conn->query($borrowRequestQuery)) {
    //     throw new Exception('Error submitting borrow request: ' . $conn->error);
    // }

    $borrowId = $conn->insert_id; // Get the ID of the last inserted row

    // Insert records into table_clearance for each selected device
    foreach ($selectedDevices as $deviceName) {
        // Fetch device details from table_inventory including serial and device_name
        $deviceQuery = "SELECT id, its_device, serial, model FROM table_inventory WHERE its_device = '$deviceName' AND status = 'Active' LIMIT 1";
        $deviceResult = $conn->query($deviceQuery);

        if ($deviceResult && $deviceResult->num_rows > 0) {
            $device = $deviceResult->fetch_assoc();
            $deviceId = $device['id'];
            $deviceSelection = $device['its_device'];
            $serial = $device['serial'];  // Serial from table_inventory
            $model = $device['model'];  // Model from table_inventory

            // Insert into table_clearance with borrow_id
            // Insert into table_clearance with borrow_id
            $clearanceQuery = "INSERT INTO table_clearance (
    clearance_id, 
    borrowers_email, 
    borrowers_name, 
    device_name, 
    borrow_date, 
    returned_date, 
    is_pending, 
    status, 
    user_role, 
    gatepass
) VALUES (
    '$borrowId', 
    '$borrowers_email', 
    '$borrowers_name', 
    '$deviceSelection', 
    NOW(), 
    '$date_returned', 
    'pending', 
    'requested', 
    '$user_role', 
    '$gatepass'
)";

            if (!$conn->query($clearanceQuery)) {
                throw new Exception('Error inserting clearance record: ' . $conn->error);
            }

            // Update the device status in table_inventory to 'Borrowed'
            $updateInventoryQuery = "UPDATE table_inventory 
                                     SET status = 'Active' WHERE id = '$deviceId' AND status = 'Active'";

            if (!$conn->query($updateInventoryQuery)) {
                throw new Exception('Error updating device status in inventory: ' . $conn->error);
            }
        }
    }

    // Commit transaction
    $conn->commit();

    // Fetch all active devices for the response
    $activeDevicesQuery = "SELECT * FROM table_inventory WHERE status = 'Active'";
    $activeDevicesResult = $conn->query($activeDevicesQuery);
    $activeDevices = [];

    while ($device = $activeDevicesResult->fetch_assoc()) {
        $activeDevices[] = $device;
    }

    $response['success'] = true;
    $response['message'] = 'Email sent Successfully!';
    $response['activeDevices'] = $activeDevices;

    // Send email notification
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'feucavite.its@gmail.com';
        $mail->Password = 'jztr kyjn easy vzhy';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('feucavite.its@gmail.com', 'FEU CAVITE Teams');
        $mail->addAddress($borrowers_email); // Send to the borrower’s email
        $mail->isHTML(true);
        $mail->Subject = 'Request Device';
        // Prepare the email content
        $bodyContent = "
<body>
    <p>Good day,</p>
    <p>Your device borrow request has been submitted and is waiting for approval.</p>
    <p><span class='device-info'>Borrowed device information:</span></p>
    <ul>
";

        // Loop through the selected devices and build the list items
        foreach ($selectedDevices as $deviceName) {
            // Fetch device details (name, serial, brand) from the database
            $deviceQuery = "SELECT its_device, serial, brand FROM table_inventory WHERE its_device = '$deviceName' LIMIT 1";
            $deviceResult = $conn->query($deviceQuery);

            if ($deviceResult && $deviceResult->num_rows > 0) {
                $device = $deviceResult->fetch_assoc();

                $deviceName = $device['its_device'];
                $serial = $device['serial'];
                $brand = $device['brand'];

                $bodyContent .= "
        <li><strong>Device Name:</strong> $deviceName</li>
        <li><strong>Date Borrowed:</strong> $date_deployed</li>
        <li><strong>Expected Return Date:</strong> $date_returned</li>
    ";
            }
        }

        // Close the list and body
        $bodyContent .= "</ul></body>";

        // Now assign this content to the email body
        $mail->Body = $bodyContent;


        $mail->send();
    } catch (Exception $e) {
        // If email sending fails, log the error and continue
        $response['message'] .= ' Email notification failed: ' . $e->getMessage();
    }
} catch (Exception $e) {
    $conn->rollback();
    $response['message'] = $e->getMessage();
}

echo json_encode($response);