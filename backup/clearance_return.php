// if (isset($_POST['update_borrow_device'])) {
//     // Get form data
//     $id = $_POST['id'];
//     $status = $_POST['status']; // Ensure the status is coming correctly from the form

//     // Check for CSRF token (Optional security measure)
//     if ($_POST['csrf_token'] != $_SESSION['csrf_token']) {
//         echo json_encode(['status' => 403, 'message' => 'CSRF token mismatch']);
//         exit;
//     }

//     // Validate required fields
//     if (empty($id) || empty($status)) {
//         echo json_encode(['status' => 422, 'message' => 'Required fields are missing']);
//         exit;
//     }

//     // Start a transaction to ensure both updates happen together
//     $conn->begin_transaction();

//     try {
//         // Prepare the SQL query to update the status in table_clearance
//         $sql = "UPDATE table_clearance SET status = ? WHERE id = ?";
//         if ($stmt = $conn->prepare($sql)) {
//             // Bind parameters
//             $stmt->bind_param('si', $status, $id);
//             if (!$stmt->execute()) {
//                 throw new Exception("Failed to update table_clearance");
//             }

//             // Fetch device_name from table_clearance
//             $get_device_name_query = "SELECT device_name FROM table_clearance WHERE id = ?";
//             if ($stmt = $conn->prepare($get_device_name_query)) {
//                 $stmt->bind_param('i', $id);
//                 $stmt->execute();
//                 $result = $stmt->get_result();
//                 $device_data = $result->fetch_assoc();

//                 if ($device_data) {
//                     $device_name = $device_data['device_name'];

//                     // Prepare the query to update table_devices where device_name matches
//                     $update_request_type_sql = "UPDATE table_devices 
//                                                SET request_type = 1 
//                                                WHERE device_name = ?";

//                     if ($stmt = $conn->prepare($update_request_type_sql)) {
//                         $stmt->bind_param('s', $device_name);
//                         if (!$stmt->execute()) {
//                             throw new Exception("Failed to update table_devices request_type");
//                         }
//                     } else {
//                         throw new Exception("Failed to prepare update statement for table_devices");
//                     }
//                 } else {
//                     throw new Exception("Device name not found in table_clearance");
//                 }
//             } else {
//                 throw new Exception("Failed to fetch device name from table_clearance");
//             }
//         } else {
//             throw new Exception("Failed to prepare table_clearance update statement");
//         }

//         // Commit the transaction if all updates were successful
//         $conn->commit();

//         // Fetch the updated data from table_clearance
//         $updated_query = "SELECT * FROM table_clearance WHERE id = ?";
//         if ($stmt = $conn->prepare($updated_query)) {
//             $stmt->bind_param('i', $id);
//             $stmt->execute();
//             $result = $stmt->get_result();
//             $updated_data = $result->fetch_assoc();

//             // Return the updated data
//             echo json_encode([
//                 'status' => 200,
//                 'message' => 'Device status updated successfully',
//                 'data' => $updated_data // Send the updated data back
//             ]);
//         } else {
//             throw new Exception("Failed to fetch updated data from table_clearance");
//         }
//     } catch (Exception $e) {
//         // Rollback the transaction if any errors occur
//         $conn->rollback();

//         // Return the error message
//         echo json_encode(['status' => 500, 'message' => $e->getMessage()]);
//     }

//     // Close the statement and the connection
//     $stmt->close();
//     $conn->close();
//     exit;
// }