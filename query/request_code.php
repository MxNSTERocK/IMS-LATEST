<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

date_default_timezone_set('Asia/Manila');

// Decode the incoming JSON data
$data = json_decode(file_get_contents("php://input"), true);

// Check if all required fields are present
if (!isset($data['borrowerName']) || !isset($data['borrowerEmail']) || !isset($data['dateReturn']) || !isset($data['dateDeployed']) || !isset($data['devices'])) {
    echo json_encode(["success" => false, "error" => "Invalid input data"]);
    exit;
}

$borrowerName = $conn->real_escape_string($data['borrowerName']);
$borrowerEmail = $conn->real_escape_string($data['borrowerEmail']);
$dateDeployed = $conn->real_escape_string($data['dateDeployed']);
$returnDate = $conn->real_escape_string($data['dateReturn']);
$devices = $data['devices'];

$deviceDetails = []; // Array to store device details for the email

foreach ($devices as $device) {
    $deviceId = $conn->real_escape_string($device['id']);

    // Update device status to 'Inactive'
    $sql = "UPDATE table_inventory 
            SET status = 'Inactive', 
                approval = 'pending', 
                borrowers_name = '$borrowerName', 
                borrowers_returned_date = '$returnDate', 
                borrowers_email = '$borrowerEmail'
            WHERE id = '$deviceId'";

    if (!$conn->query($sql)) {
        echo json_encode(["success" => false, "error" => $conn->error]);
        exit;
    }

    // Fetch device details from the database
    $deviceSql = "SELECT * FROM table_inventory WHERE id = '$deviceId'";
    $deviceResult = $conn->query($deviceSql);
    if ($deviceResult && $deviceResult->num_rows > 0) {
        $deviceData = $deviceResult->fetch_assoc();

        // Make sure the fields are populated correctly
        $deviceName = isset($deviceData['its_device']) ? htmlspecialchars($deviceData['its_device']) : 'N/A';
        $serial = isset($deviceData['serial']) ? htmlspecialchars($deviceData['serial']) : 'N/A';
        $brand = isset($deviceData['brand']) ? htmlspecialchars($deviceData['brand']) : 'N/A';

        // Store the device details for email
        $deviceDetails[] = [
            'deviceName' => $deviceName,
            'serial' => $serial,
            'brand' => $brand
        ];
    } else {
        echo json_encode(["success" => false, "error" => "Device not found in the database"]);
        exit;
    }
}

// Sending email after successful request submission
try {
    // Instantiate PHPMailer
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'feucavite.its@gmail.com';
    $mail->Password = 'jztr kyjn easy vzhy';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Set sender and recipient
    $mail->setFrom('feucavite.its@gmail.com', 'ITS Team');
    $mail->addAddress($borrowerEmail);  // Send email to the borrower

    // Set email subject
    $mail->Subject = 'Device Request Submitted for Approval';

    // HTML Body with styling and proper structure
    $bodyContent = "
    <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .device-info { font-weight: bold; }
                ul { list-style-type: none; padding: 0; }
                li { margin-bottom: 10px; }
            </style>
        </head>
        <body>
            <p>Good day,</p>
            <p>Your device request has been submitted and is waiting for approval.</p>
            <p><span class='device-info'>Requested device information:</span></p>
            <ul>
            
            &nbsp;";
    
    foreach ($deviceDetails as $device) {
        $bodyContent .= "
        <li><strong>Device Name:</strong> {$device['deviceName']}</li>
        <li><strong>Serial:</strong> {$device['serial']}</li>
        <li><strong>Brand:</strong> {$device['brand']}</li>
        <li><strong>Date Borrowed:</strong> $dateDeployed</li>
        <li><strong>Expected Return Date:</strong> $returnDate</li>
        <li>_______________________________________________________</li>
        ";
        
    }

    $bodyContent .= "</ul>
    <p>Thank you.</p>
    </body>
    </html>";

    $mail->Body = $bodyContent;
    $mail->isHTML(true);  // Set email format to HTML

    // Send the email
    $mail->send();
    // Fetch updated active devices after successful submission
    $activeDevices = [];
    $sql = "SELECT * FROM table_inventory WHERE status = 'Active'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $activeDevices[] = [
                'id' => $row['id'],
                'name' => htmlspecialchars($row['its_device'], ENT_QUOTES, 'UTF-8'),
                'serial' => htmlspecialchars($row['serial'], ENT_QUOTES, 'UTF-8')
            ];
        }
    }

    // Return the updated list of active devices
    echo json_encode(["success" => true, "activeDevices" => $activeDevices]);

} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => "Mailer Error: {$mail->ErrorInfo}"]);
}
