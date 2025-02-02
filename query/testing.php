<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json'); 

$response = [
    'status' => 500,
    'message' => 'An unknown error occurred.'
];

/////////////////////////////////////////////////// APPROVAL NOTIFICATION FOR PRPOPERTY CUSTODIAN ////////////////////////////////////////////

$user_role = $_SESSION['user_role'];

if (isset($_POST['update_approval'])) {
    $id = $_POST['id'];
    $approval_status = $_POST['approval_status'];

    // TABLE_INVENTORY 

    if ($user_role === 'admin') {
        $borrow = 'approved';
        $approval = $approval_status === 'approve' ? 'approved' : 'disapproved';
        $status = $approval_status === 'approve' ? 'Issued' : 'Active';
        $update_stmt = $conn->prepare("UPDATE table_inventory SET borrow = ?, status = ?, approval = ? WHERE id = ?");
        $update_stmt->bind_param("ssss", $borrow, $status, $approval, $id);

    }  elseif ($user_role === 'fts custodian') {
        $borrow = $approval_status === 'approve' ? 'approved' : 'disapproved';
        $status = $approval_status === 'approve' ? 'Issued' : 'Active';
        $update_stmt = $conn->prepare("UPDATE table_inventory SET borrow = ?, status = ? WHERE id = ?");
        $update_stmt->bind_param("sss", $borrow, $status, $id);

    }  elseif ($user_role === 'eao custodian') {
        $borrow = $approval_status === 'approve' ? 'approved' : 'disapproved';
        $status = $approval_status === 'approve' ? 'Issued' : 'Active';
        $update_stmt = $conn->prepare("UPDATE table_inventory SET borrow = ?, status = ? WHERE id = ?");
        $update_stmt->bind_param("sss", $borrow, $status, $id);

    }  elseif ($user_role === 'hrm custodian') {
        $borrow = $approval_status === 'approve' ? 'approved' : 'disapproved';
        $status = $approval_status === 'approve' ? 'Issued' : 'Active';
        $update_stmt = $conn->prepare("UPDATE table_inventory SET borrow = ?, status = ? WHERE id = ?");
        $update_stmt->bind_param("sss", $borrow, $status, $id);

    }  elseif ($user_role === 'nursing custodian') {
        $borrow = $approval_status === 'approve' ? 'approved' : 'disapproved';
        $status = $approval_status === 'approve' ? 'Issued' : 'Active';
        $update_stmt = $conn->prepare("UPDATE table_inventory SET borrow = ?, status = ? WHERE id = ?");
        $update_stmt->bind_param("sss", $borrow, $status, $id);

    }  elseif ($user_role === 'deans custodian') {
        $borrow = $approval_status === 'approve' ? 'approved' : 'disapproved';
        $status = $approval_status === 'approve' ? 'Issued' : 'Active';
        $update_stmt = $conn->prepare("UPDATE table_inventory SET borrow = ?, status = ? WHERE id = ?");
        $update_stmt->bind_param("sss", $borrow, $status, $id);

    }  else if ($user_role === 'property custodian') { 
        $approval = $approval_status === 'approve' ? 'approved' : 'disapproved';
        $status = $approval_status === 'approve' ? 'Issued' : 'Active';
        $update_stmt = $conn->prepare("UPDATE table_inventory SET approval = ?, status = ? WHERE id = ?");
        $update_stmt->bind_param("ssi", $approval, $status, $id);
    }
    
    if ($update_stmt->execute() && $update_stmt->affected_rows > 0) {
        $response['status'] = 200;
        $response['message'] = ucfirst($approval_status) . ' successful.';

        if ($approval_status === 'approve' || $approval_status === 'disapprove') {
            $stmt = $conn->prepare("SELECT * FROM table_inventory WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $device = $result->fetch_assoc();
            $borrowerEmail = $device['borrowers_email'] ?? null;
            $borrowerName = $device['borrowers_name'] ?? null;
            $deviceName = $device['its_device'] ?? 'Unknown Device';
            $deviceSerial = $device['serial'] ?? 'Unknown Serial';
            $deviceSelection = $device['brand'] ?? 'Unknown Category';

            if ($borrowerEmail && $borrowerName) {
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'feucavite.its@gmail.com';
                    $mail->Password = 'jztr kyjn easy vzhy';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('feucavite.its@gmail.com', 'Device Request System');
                    $mail->addAddress($borrowerEmail, $borrowerName);

                    $emailSubject = $approval_status === 'approve' ? 'Your Request Approved' : 'Your Request Disapproved';

                    $emailBody = "
                        <html>
                        <head>
                            <style>
                                .status-approved {
                                    font-weight: bold;
                                    color: green;
                                }
                                .status-disapproved {
                                    font-weight: bold;
                                    color: red;
                                }
                            </style>
                        </head>
                        <body>
                            <p>Hello $borrowerName,</p>
                            <p>Your request for the following device has been 
                                <span class='" . ($approval_status === 'approve' ? 'status-approved' : 'status-disapproved') . "'>" . ucfirst($approval_status) . "</span>:
                            </p>
                            <p>Device Name: $deviceName</p>
                            <p>Serial Number: $deviceSerial</p>
                            <p>Category: $deviceSelection</p>
                            <p>Thank you.</p>
                        </body>
                        </html>
                    ";

                    $mail->Subject = $emailSubject;
                    $mail->Body    = $emailBody;
                    $mail->isHTML(true);

                    $mail->send();
                    $response['message'] .= ' Email sent successfully.';
                } catch (Exception $e) {
                    $response['status'] = 500;
                    $response['message'] = 'Failed to send email. Error: ' . $mail->ErrorInfo;
                }
            }
        }
    } else {
        $response['message'] = 'No changes made to the database.';
    }
    $stmt->close();
    echo json_encode($response);
    exit;
}
