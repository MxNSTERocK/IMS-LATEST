<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$response = [];  // Initialize response array

// Handle update_approval request
if (isset($_POST['update_approval'])) {
    $id = $_POST['id'] ?? null; // Clearance ID
    $approval_status = $_POST['approval_status'] ?? null; // Approval status
    $device_value = $_POST['device_value'] ?? null; // Combined device ID, serial, brand and model 
    $its_device = $_POST['device_name'] ?? null; // Its device identifier
    $its_device = $_POST['its_device'] ?? null;
    $borrow_date = $_POST['borrow_date'] ?? ''; // Get borrow_date from POST
    $returned_date = $_POST['returned_date'] ?? ''; // Get returned_date from POST

    $inventory_id = $device_serial = null;

    // Split device_value into ID, serial, model, and brand
    if ($device_value) {
        list($inventory_id, $device_serial, $device_model, $device_brand) = explode('|', $device_value);
    }

// Validate required fields
if (!$id || !$approval_status) {
    $response = ['status' => 400, 'message' => 'Clearance ID and approval status are required'];
} elseif ($approval_status === 'approve' && (!$inventory_id || !$device_serial)) {
    $response = ['status' => 400, 'message' => 'Device ID and serial are required for approval'];
} elseif ($approval_status === 'disapprove' && empty($its_device)) {
    $response = ['status' => 400, 'message' => 'Its_device is required for disapproval'];
} else {
    // Check if clearance request exists
    $query = "SELECT * FROM table_clearance WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $clearance_request = mysqli_fetch_assoc($result);
        $borrowers_email = $clearance_request['borrowers_email'];
        $borrowers_name = $clearance_request['borrowers_name'];
        $date_deployed = $clearance_request['borrow_date'];

            $mail = new PHPMailer(true);

            // Email configuration
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'feucavite.its@gmail.com';
            $mail->Password   = 'jztr kyjn easy vzhy';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Recipient
            $mail->setFrom('feucavite.its@gmail.com', 'FEUC teams');
            $mail->addAddress($borrowers_email, $borrowers_name);

            // Check approval status
            if ($approval_status === 'approve') {
                // Fetch the gatepass value for the clearance
                $gatepass_query = "SELECT gatepass FROM table_clearance WHERE id = ?";    
                $gatepass_stmt = mysqli_prepare($conn, $gatepass_query);

                mysqli_stmt_bind_param($gatepass_stmt, 'i', $id);
                mysqli_stmt_execute($gatepass_stmt);
                $gatepass_result = mysqli_stmt_get_result($gatepass_stmt);

                if ($gatepass_row = mysqli_fetch_assoc($gatepass_result)) {
                    $gatepass = $gatepass_row['gatepass'];

                    // Update inventory and clearance status for approval
                    $inventory_update_query = "
                        UPDATE table_inventory 
                        SET borrowers_email = ?, borrowers_name = ?, status = 'borrowed', is_borrowed = 1, borrowers_date = ? 
                        WHERE id = ?";
                    $inventory_stmt = mysqli_prepare($conn, $inventory_update_query);
                    mysqli_stmt_bind_param($inventory_stmt, 'sssi', $borrowers_email, $borrowers_name, $date_deployed, $inventory_id);

                    if (!mysqli_stmt_execute($inventory_stmt)) {
                        $response = ['status' => 500, 'message' => 'Failed to update inventory'];
                    }

            // Update clearance for approval
            $clearance_update_query = "
                UPDATE table_clearance 
                SET status = 'borrowed', is_pending = 'done', approval_status = 'approved', 
                    device_id = ?, serial = ?, brand = ?, model = ?
                WHERE id = ?";

                $clearance_stmt = mysqli_prepare($conn, $clearance_update_query);
                mysqli_stmt_bind_param($clearance_stmt, 'isssi', $inventory_id, $device_serial, $device_brand, $device_model, $id);

                if (!mysqli_stmt_execute($clearance_stmt)) {
                    $response = ['status' => 500, 'message' => 'Failed to update clearance'];
                }
    
                    // Customize email content based on gatepass value
                    if ($gatepass === 'yes') {
                        $mail->isHTML(true);  // Set email format to HTML
                        $mail->Subject = 'Waiting for Property Custodian Approval';
                        $mail->Body = "Dear {$borrowers_name},<br><br>
                            I would like to inform you that your requested device, {$its_device}, has been <span style='font-size: 20px; font-weight: bold; font-style: italic; color: green;'>approved</span>.<br>
                            Here is the information of the requested device:<br><br>
                            Device: {$its_device}<br>
                            Serial: {$device_serial}<br>
                            Date borrowed: {$borrow_date}<br>
                            Expected return date: {$returned_date}<br><br>
                            <span style='font-size: 20px; font-weight: bold; color: red;'>Please go to the Property custodian to approve your request.</span><br><br>
                            Thank you!";
                    } else { // gatepass === 'no'
                        $mail->isHTML(true);  // Set email format to HTML
                        $mail->Subject = 'Approval Notification';
                        $mail->Body = "Dear {$borrowers_name},<br><br>
                            I would like to inform you that your requested device, {$its_device}, has been <span style='font-size: 20px; font-weight: bold; font-style: italic; color: red;'>approved</span>.<br>
                            Here is the information of the requested device:<br><br>
                            Device: {$its_device}<br>
                            Serial: {$device_serial}<br>
                            Date borrowed: {$borrow_date}<br>
                            Expected return date: {$returned_date}<br><br>
                            You may claim your requested device at the designated department.<br><br>
                            Thank you!";
                    }
                } else {
                    $response = ['status' => 404, 'message' => 'Clearance gatepass value not found'];
                }
            } elseif ($approval_status === 'disapprove') {
                // Begin transaction for atomic updates
                mysqli_begin_transaction($conn);

                // Update clearance for disapproval
                $clearance_update_query = "
                    UPDATE table_clearance 
                    SET status = 'disapproved', approval_status = 'disapproved', is_pending = 'done', device_id = NULL, serial = NULL 
                    WHERE id = ?";
                $clearance_stmt = mysqli_prepare($conn, $clearance_update_query);
                mysqli_stmt_bind_param($clearance_stmt, 'i', $id);

                if (!mysqli_stmt_execute($clearance_stmt)) {
                    // Rollback if clearance update fails
                    mysqli_rollback($conn);
                    $response = ['status' => 500, 'message' => 'Failed to update clearance'];
                } else {
                    // Update table_inventory for the disapproved device (set mark_borrowed = 0 for the selected device)
                    $inventory_update_query = "
                        UPDATE table_inventory 
                        SET mark_borrowed = 0 
                        WHERE its_device = ? 
                        LIMIT 1";  // Limit the update to 1 row
                    $inventory_stmt = mysqli_prepare($conn, $inventory_update_query);
                    mysqli_stmt_bind_param($inventory_stmt, 's', $its_device);

                    if (!mysqli_stmt_execute($inventory_stmt)) {
                        // Rollback if inventory update fails
                        mysqli_rollback($conn);
                        $response = ['status' => 500, 'message' => 'Failed to update inventory'];
                    } else {
                        // Update table_devices to set request_type = 1 for the selected device
                        $devices_update_query = "
                            UPDATE table_devices 
                            SET request_type = 1 
                            WHERE device_name = ?";
                        $devices_stmt = mysqli_prepare($conn, $devices_update_query);
                        mysqli_stmt_bind_param($devices_stmt, 's', $its_device);

                        if (!mysqli_stmt_execute($devices_stmt)) {
                            // Rollback if devices update fails
                            mysqli_rollback($conn);
                            $response = ['status' => 500, 'message' => 'Failed to update device status'];
                        } else {
                            // Commit transaction if all queries are successful
                            mysqli_commit($conn);

                            // Email content for disapproval
                            $mail->isHTML(true);  // Set email format to HTML
                            $mail->Subject = 'Disapprove Notification';
                            $mail->Body = "Dear {$borrowers_name},<br><br>
                            We regret to inform you that your requested device, {$its_device}, has been <span style='font-size: 20px; font-weight: bold; font-style: italic; color: red;'>disapproved</span>.<br>
                            Here is the information of the requested device:<br><br>
                            Device: {$its_device}<br>
                            Date borrowed: {$borrow_date}<br>
                            Expected return date: {$returned_date}<br><br>
                            <br><br>
                            Thank you!";

                            $response = ['status' => 200, 'message' => 'Device disapproved and updated successfully'];
                        }
                    }
                }
            } else {
                $response = ['status' => 500, 'message' => 'Failed to fetch inventory data'];
            }

            // Send email
            try {
                $mail->send();
                $response = ['status' => 200, 'message' => 'Request processed successfully and email sent.'];
            } catch (Exception $e) {
                $response = ['status' => 500, 'message' => 'Failed to send email: ' . $mail->ErrorInfo];
            }
        } else {
            $response = ['status' => 404, 'message' => 'Clearance request not found'];
        }
    }
        // Return the response as JSON
        echo json_encode($response);
}

if (isset($_POST['property_approval'])) {
    $id = $_POST['id'];
    $approval_status = $_POST['approval_status'];
    $borrowers_name = $_POST['borrowers_name'];
    $borrowers_email = $_POST['borrowers_email'];
    $its_device = $_POST['its_device'];
    $device_serial = $_POST['device_serial'];
    $borrow_date = $_POST['borrow_date'];
    $returned_date = $_POST['returned_date'];

    if (!empty($id) && in_array($approval_status, ['approve', 'disapprove'])) {
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Update clearance table
            $query = "UPDATE table_clearance SET approval_property = ?, gatepass = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);

            if (!$stmt) {
                throw new Exception('Failed to prepare the clearance update query.');
            }

            mysqli_stmt_bind_param($stmt, 'ssi', $approval_status, $approval_status, $id);

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception('Failed to update the clearance record.');
            }

            mysqli_stmt_close($stmt);

            // If disapproved, update inventory and devices tables
            if ($approval_status == 'disapprove') {
                // Update inventory table
                $inventory_query = "UPDATE table_inventory 
                                  SET status = 'Active', 
                                      mark_borrowed = 0, 
                                      is_borrowed = 0 
                                  WHERE its_device = ?";
                $inventory_stmt = mysqli_prepare($conn, $inventory_query);

                if (!$inventory_stmt) {
                    throw new Exception('Failed to prepare the inventory update query.');
                }

                mysqli_stmt_bind_param($inventory_stmt, 's', $its_device);

                if (!mysqli_stmt_execute($inventory_stmt)) {
                    throw new Exception('Failed to update the inventory record.');
                }

                mysqli_stmt_close($inventory_stmt);

                // Update devices table
                $devices_query = "UPDATE table_devices 
                                SET request_type = 1 
                                WHERE device_name = ?";
                $devices_stmt = mysqli_prepare($conn, $devices_query);

                if (!$devices_stmt) {
                    throw new Exception('Failed to prepare the devices update query.');
                }

                mysqli_stmt_bind_param($devices_stmt, 's', $its_device);

                if (!mysqli_stmt_execute($devices_stmt)) {
                    throw new Exception('Failed to update the devices record.');
                }

                mysqli_stmt_close($devices_stmt);
            }

            // Email logic
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'feucavite.its@gmail.com';
                $mail->Password   = 'jztr kyjn easy vzhy';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('feucavite.its@gmail.com', 'Property Management');
                $mail->addAddress($borrowers_email, $borrowers_name);

                $mail->isHTML(true);
                if ($approval_status == 'approve') {
                    $mail->Subject = "Device Request Approved";
                    $mail->Body    = "Dear {$borrowers_name},<br><br>
                        I would like to inform you that your requested device, {$its_device}, has been 
                        <span style='font-size: 20px; font-weight: bold; font-style: italic; color: green;'>approved</span>.<br>
                        Here is the information of the requested device:<br><br>
                        Device: {$its_device}<br>
                        Serial: {$device_serial}<br>
                        Date borrowed: {$borrow_date}<br>
                        Expected return date: {$returned_date}<br><br>
                        <span style='font-size: 20px; font-weight: bold; color: red;'>Please go to the Designated Department to claim your request.</span><br><br>
                        Thank you!";
                } else {
                    $mail->Subject = "Device Request Disapproved";
                    $mail->Body    = "Dear {$borrowers_name},<br><br>
                        We regret to inform you that your requested device, {$its_device}, has been 
                        <span style='font-size: 20px; font-weight: bold; font-style: italic; color: red;'>disapproved</span>.<br>
                        Here is the information of the requested device:<br><br>
                        Device: {$its_device}<br>
                        Serial: {$device_serial}<br>
                        Date borrowed: {$borrow_date}<br>
                        Expected return date: {$returned_date}<br><br>
                        Thank you!";
                }

                $mail->send();
                
                // If everything is successful, commit the transaction
                mysqli_commit($conn);

                $response = [
                    'status' => 200,
                    'message' => "Request successfully {$approval_status}d and email sent."
                ];
            } catch (Exception $e) {
                // Rollback transaction if email fails
                mysqli_rollback($conn);
                
                $response = [
                    'status' => 500,
                    'message' => "Failed to send email. Error: " . $mail->ErrorInfo
                ];
            }
        } catch (Exception $e) {
            // Rollback transaction if any database operation fails
            mysqli_rollback($conn);
            
            $response = [
                'status' => 500,
                'message' => $e->getMessage()
            ];
        }
    } else {
        $response = [
            'status' => 400,
            'message' => 'Invalid request.'
        ];
    }

    // Return the response as JSON
    echo json_encode($response);
}