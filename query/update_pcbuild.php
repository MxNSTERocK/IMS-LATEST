<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';

// header('Content-Type: application/json');

// if (isset($_POST['set_PcName'])) {

//     $inv = $_POST['inv_no'] ?? '';
//     $po = $_POST['po_no'] ?? '';
//     $dr = $_POST['dr_no'] ?? '';
//     $rf = $_POST['rf_no'] ?? '';
//     $useful = $_POST['useful'] ?? '';
//     $pc_set_name = $_POST['pc_set_name'] ?? '';

//     $monitor_id = $_POST['monitor_id'] ?? '';
//     $system_unit_id = $_POST['system_unit_id'] ?? '';
//     $keyboard_id = $_POST['keyboard_id'] ?? '';
//     $mouse_id = $_POST['mouse_id'] ?? '';
//     $avr_id = $_POST['avr_id'] ?? '';

//     if (empty($inv) || empty($po) || empty($dr) || empty($rf) || empty($useful) || empty($pc_set_name)) {
//         $response['message'] = 'All fields are required.';
//         echo json_encode($response);
//         exit;
//     }

//     mysqli_begin_transaction($conn);

//     try {
//         $query = "UPDATE table_inventory SET inv_no = ?, po_no = ?, dr_no = ?, rf_no = ?, useful_life = ?, pc_set_name = ? WHERE id = ?";
//         $stmt = $conn->prepare($query);

//         // Update Monitor
//         if (!empty($monitor_id)) {
//             $stmt->bind_param('ssssssi', $inv, $po, $dr, $rf, $useful, $pc_set_name, $monitor_id);
//             $stmt->execute();
//         }

//         // Update System Unit
//         if (!empty($system_unit_id)) {
//             $stmt->bind_param('ssssssi', $inv, $po, $dr, $rf, $useful, $pc_set_name, $system_unit_id);
//             $stmt->execute();
//         }

//         // Update Keyboard
//         if (!empty($keyboard_id)) {
//             $stmt->bind_param('ssssssi', $inv, $po, $dr, $rf, $useful, $pc_set_name, $keyboard_id);
//             $stmt->execute();
//         }

//         // Update Mouse
//         if (!empty($mouse_id)) {
//             $stmt->bind_param('ssssssi', $inv, $po, $dr, $rf, $useful, $pc_set_name, $mouse_id);
//             $stmt->execute();
//         }

//         // Update AVR
//         if (!empty($avr_id)) {
//             $stmt->bind_param('ssssssi', $inv, $po, $dr, $rf, $useful, $pc_set_name, $avr_id);
//             $stmt->execute();
//         }

//         mysqli_commit($conn);

//         $response['success'] = true;
//         $response['message'] = 'Devices successfully updated!';
//     } catch (Exception $e) {
//         mysqli_rollback($conn);
//         $response['success'] = false;
//         $response['message'] = 'Error: ' . $e->getMessage();
//     }

//     echo json_encode($response);
//     exit;
// }
