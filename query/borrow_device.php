<?php
// SENDING EMAIL

session_start();
error_reporting(E_ALL);
ob_clean();  // Clears any unwanted output from the buffer
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

date_default_timezone_set('Asia/Manila');

// ob_start();

// header('Content-Type: application/json');

// Ensure the deviceId is set and safe

if (isset($_POST['returnDeviceId'])) {
    $deviceId = $conn->real_escape_string($_POST['returnDeviceId']);

    // Update the clearance table: Mark as returned
    $returnQuery = "UPDATE table_clearance 
                    SET return_date = NOW(), status = 'returned' 
                    WHERE device_id = '$deviceId' AND status = 'borrowed' 
                    LIMIT 1";

    if ($conn->query($returnQuery) === TRUE) {
        // Update the device status in table_inventory
        $updateInventoryQuery = "UPDATE table_inventory 
                                 SET status = 'Active', borrowers_name = NULL, borrowers_email = NULL 
                                 WHERE id = '$deviceId' AND status = 'borrowed'";

        if ($conn->query($updateInventoryQuery) === TRUE) {
            echo json_encode([
                'success' => true,
                'message' => 'Device returned successfully!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error updating inventory status: ' . $conn->error
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error updating clearance status: ' . $conn->error
        ]);
    }
}

// Flush the output buffer and send the response
ob_end_flush();

$conn->close();
exit();


// $data = json_decode(file_get_contents("php://input"), true);

// if (!isset($data['borrowerName']) || !isset($data['borrowerEmail']) || !isset($data['dateReturn']) || !isset($data['dateDeployed']) || !isset($data['devices'])) {
//     echo json_encode(["success" => false, "error" => "Invalid input data"]);
//     exit;
// }

// $borrowerName = $conn->real_escape_string($data['borrowerName']);
// $borrowerEmail = $conn->real_escape_string($data['borrowerEmail']);
// $dateDeployed = $conn->real_escape_string($data['dateDeployed']);
// $returnDate = $conn->real_escape_string($data['dateReturn']);
// $devices = $data['devices'];

// $deviceDetails = [];

// foreach ($devices as $device) {
//     $deviceId = $conn->real_escape_string($device['id']);

//     $sql = "UPDATE table_inventory 
//             SET status = 'Inactive', 
//                 borrow = 'pending', 
//                 borrowers_name = '$borrowerName', 
//                 borrowers_returned_date = '$returnDate', 
//                 borrowers_email = '$borrowerEmail'
//             WHERE id = '$deviceId'";

//     if (!$conn->query($sql)) {
//         echo json_encode(["success" => false, "error" => $conn->error]);
//         exit;
//     }

//     $deviceSql = "SELECT * FROM table_inventory WHERE id = '$deviceId'";
//     $deviceResult = $conn->query($deviceSql);
//     if ($deviceResult && $deviceResult->num_rows > 0) {
//         $deviceData = $deviceResult->fetch_assoc();

//         $deviceName = isset($deviceData['its_device']) ? htmlspecialchars($deviceData['its_device']) : 'N/A';
//         $serial = isset($deviceData['serial']) ? htmlspecialchars($deviceData['serial']) : 'N/A';
//         $brand = isset($deviceData['brand']) ? htmlspecialchars($deviceData['brand']) : 'N/A';

//         $deviceDetails[] = [
//             'deviceName' => $deviceName,
//             'serial' => $serial,
//             'brand' => $brand
//         ];
//     } else {
//         echo json_encode(["success" => false, "error" => "Device not found in the database"]);
//         exit;
//     }
// }

// try {
//     // Instantiate PHPMailer
//     $mail = new PHPMailer(true);
//     $mail->isSMTP();
//     $mail->Host = 'smtp.gmail.com';
//     $mail->SMTPAuth = true;
//     $mail->Username = 'feucavite.its@gmail.com';
//     $mail->Password = 'jztr kyjn easy vzhy';
//     $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//     $mail->Port = 587;

//     $mail->setFrom('feucavite.its@gmail.com', 'ITS Team');
//     $mail->addAddress($borrowerEmail);

//     $mail->addCC('rlabuanan@feucavite.edu.ph');
//     // $mail->addCC('anothercc@example.com');

//     $mail->Subject = 'Device Request Submitted for Approval';

//     $bodyContent = "
//     <html>
//         <head>
//             <style>
//                 body { font-family: Arial, sans-serif; }
//                 .device-info { font-weight: bold; }
//                 ul { list-style-type: none; padding: 0; }
//                 li { margin-bottom: 10px; }
//             </style>
//         </head>
//         <body>
//             <p>Good day,</p>
//             <p>Your device to borrow has been submitted and is waiting for approval.</p>
//             <p><span class='device-info'>Borrowed device information:</span></p>
//             <ul>
            
//             &nbsp;";

//     foreach ($deviceDetails as $device) {
//         $bodyContent .= "
//         <li><strong>Device Name:</strong> {$device['deviceName']}</li>
//         <li><strong>Serial:</strong> {$device['serial']}</li>
//         <li><strong>Brand:</strong> {$device['brand']}</li>
//         <li><strong>Date Borrowed:</strong> $dateDeployed</li>
//         <li><strong>Expected Return Date:</strong> $returnDate</li>
//         <li>_______________________________________________________</li>
//         ";
//     }

//     $bodyContent .= "</ul>
//     <p>Thank you.</p>
//     </body>
//     </html>";

//     $mail->Body = $bodyContent;
//     $mail->isHTML(true);

//     $mail->send();
//     $activeDevices = [];
//     $sql = "SELECT * FROM table_inventory WHERE status = 'Active'";
//     $result = $conn->query($sql);
//     if ($result && $result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             $activeDevices[] = [
//                 'id' => $row['id'],
//                 'name' => htmlspecialchars($row['its_device'], ENT_QUOTES, 'UTF-8'),
//                 'serial' => htmlspecialchars($row['serial'], ENT_QUOTES, 'UTF-8')
//             ];
//         }
//     }

//     echo json_encode(["success" => true, "activeDevices" => $activeDevices]);
// } catch (Exception $e) {
//     echo json_encode(["success" => false, "error" => "Mailer Error: {$mail->ErrorInfo}"]);
// }
