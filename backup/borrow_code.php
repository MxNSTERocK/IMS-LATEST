<?php



// header('Content-Type: application/json');

// $rawData = file_get_contents("php://input");
// $data = json_decode($rawData, true);

// $response = [
//     'success' => false,
//     'message' => 'An unexpected error occurred.',
//     'activeDevices' => []
// ];

// if (!isset($data['borrowers_email'], $data['borrowers_name'], $data['date_deployed'], $data['borrowers_returned_date'], $data['selectedDevices']) || !is_array($data['selectedDevices'])) {
//     $response['message'] = 'Invalid JSON input or missing data.';
//     echo json_encode($response);
//     exit;
// }

// $borrowers_email = $conn->real_escape_string($data['borrowers_email']);
// $borrowers_name = $conn->real_escape_string($data['borrowers_name']);
// $date_deployed = $conn->real_escape_string($data['date_deployed']);
// $pending = 'pending';
// $date_returned = $conn->real_escape_string($data['borrowers_returned_date']);
// $selectedDevices = $data['selectedDevices'];

// $devicesString = implode(', ', $selectedDevices);

// $conn->begin_transaction();

// try {
//     // Insert borrow request into table_borrow
//     $borrowRequestQuery = "INSERT INTO table_borrow (borrowers_email, borrowers_name, date_deployed, returned_date, is_pending ,devices) 
//                            VALUES ('$borrowers_email', '$borrowers_name', '$date_deployed', '$date_returned', '$pending' ,'$devicesString')";
//     if (!$conn->query($borrowRequestQuery)) {
//         throw new Exception('Error submitting borrow request: ' . $conn->error);
//     }

//     // Insert records into table_clearance for each selected device
//     foreach ($selectedDevices as $deviceName) {
//         $deviceQuery = "SELECT * FROM table_inventory WHERE its_device = '$deviceName' AND status = 'Active' LIMIT 1";
//         $deviceResult = $conn->query($deviceQuery);

//         if ($deviceResult && $deviceResult->num_rows > 0) {
//             $device = $deviceResult->fetch_assoc();
//             $deviceId = $device['id'];
//             $deviceSelection = $device['device_selection'];

//             // Insert into table_clearance
//             $clearanceQuery = "INSERT INTO table_clearance (borrowers_email, borrowers_name, device_id, device_name, borrow_date, status)
//                                VALUES ('$borrowers_email', '$borrowers_name', '$deviceId', '$deviceSelection', NOW(), 'borrowed')";

//             if (!$conn->query($clearanceQuery)) {
//                 throw new Exception('Error inserting clearance record: ' . $conn->error);
//             }

//             // Update the device status in table_inventory to 'borrowed'
//             $updateInventoryQuery = "UPDATE table_inventory SET status = 'borrowed', borrowers_name = '$borrowers_name', borrowers_email = '$borrowers_email' 
//                                      WHERE device_selection = '$deviceName' AND status = 'Active'";

//             if (!$conn->query($updateInventoryQuery)) {
//                 throw new Exception('Error updating device status in inventory: ' . $conn->error);
//             }
//         }
//     }

//     // Commit transaction
//     $conn->commit();

//     // Fetch all active devices for the response
//     $activeDevicesQuery = "SELECT * FROM table_inventory WHERE status = 'Active'";
//     $activeDevicesResult = $conn->query($activeDevicesQuery);
//     $activeDevices = [];

//     while ($device = $activeDevicesResult->fetch_assoc()) {
//         $activeDevices[] = $device;
//     }

//     $response['success'] = true;
//     $response['message'] = 'Borrow request processed successfully!';
//     $response['activeDevices'] = $activeDevices;
// } catch (Exception $e) {
//     $conn->rollback();
//     $response['message'] = $e->getMessage();
// }

// echo json_encode($response);

////////////////////////////////////////// WORKING ////////////////////////////////////////////////////////////////

// SENDING EMAIL 

// session_start();
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// include '../database.php';
// include '../activity_logger.php';

// require '../vendor/autoload.php';

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// date_default_timezone_set('Asia/Manila');

// if (isset($_POST['deviceType'])) {
//     $deviceType = $conn->real_escape_string($_POST['deviceType']);

//     $sql = "UPDATE table_inventory
//             SET status = 'Inactive' 
//             WHERE its_device = '$deviceType' AND status = 'Active'
//             LIMIT 1";

//     if ($conn->query($sql) === TRUE) {
//         echo json_encode([
//             'success' => true,
//             'message' => "$deviceType has been successfully borrowed."
//         ]);
//     } else {
//         echo json_encode([
//             'success' => false,
//             'message' => "Error: " . $conn->error
//         ]);
//     }
// } else {
//     echo json_encode([
//         'success' => false,
//         'message' => 'No device type specified.'
//     ]);
// }

// // Close the database connection
// $conn->close();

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
