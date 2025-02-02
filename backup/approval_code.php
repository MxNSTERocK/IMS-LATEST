<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

// Recheck the disapprove part where i click the disapprove button set the column is_pending to done to not show in the 
// notification in the other hand approve button clicked the is_pending column set to done which is working

if (isset($_POST['update_approval'])) {
    // Get the data from POST request
    $id = $_POST['id'] ?? null;
    $approval_status = $_POST['approval_status'] ?? null;
    $serial = $_POST['serial'] ?? null;

    // Log the incoming POST data for debugging
    error_log('POST Data: ' . print_r($_POST, true));

    // Validate required fields
    if (!$id || !$approval_status) {
        echo json_encode(['status' => 400, 'message' => 'ID and approval status are required']);
        exit();
    }

    if ($approval_status === 'approve' && empty($serial)) {
        echo json_encode(['status' => 400, 'message' => 'Serial is required for approval']);
        exit();
    }

    // Fetch the borrow request details using prepared statements
    $query = "SELECT * FROM table_borrow WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $borrow_request = mysqli_fetch_assoc($result);
        $emp_name = $borrow_request['borrowers_name'];
        $emp_email = $borrow_request['borrowers_email'];
        $device = $borrow_request['devices'];
        $date_deployed = $borrow_request['date_deployed'];
        $returned_date = $borrow_request['returned_date'];

        // Check if the approval status is already recorded for this request
        $check_query = "SELECT * FROM table_approval WHERE emp_email = ? AND device = ? AND serial = ?";
        $check_stmt = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($check_stmt, 'sss', $emp_email, $device, $serial);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {
            echo json_encode(['status' => 400, 'message' => 'Approval status already recorded for this request']);
            exit();
        }

        // Insert approval status into table_approval
        $insert_query = "INSERT INTO table_approval (emp_name, emp_email, status, device, serial, date_approve) VALUES (?, ?, ?, ?, ?, NOW())";
        $insert_stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($insert_stmt, 'sssss', $emp_name, $emp_email, $approval_status, $device, $serial);

        if (mysqli_stmt_execute($insert_stmt)) {
            if ($approval_status === 'approve') {
                // Update inventory for approved requests
                $inventory_update_query = "
                    UPDATE table_inventory 
                    SET borrowers_email = ?, borrowers_name = ?, status = 'borrowed', is_borrowed = 1, 
                        borrowers_date = ?, borrowers_returned_date = ? 
                    WHERE serial = ?";

                $inventory_stmt = mysqli_prepare($conn, $inventory_update_query);
                mysqli_stmt_bind_param($inventory_stmt, 'sssss', $emp_email, $emp_name, $date_deployed, $returned_date, $serial);

                if (!mysqli_stmt_execute($inventory_stmt)) {
                    echo json_encode(['status' => 500, 'message' => 'Failed to update inventory']);
                    exit();
                }

                // Update clearance table
                $clearance_update_query = "
                    UPDATE table_clearance 
                    SET status = 'borrowed' 
                    WHERE device_id = (SELECT id FROM table_inventory WHERE serial = ?);";

                $clearance_stmt = mysqli_prepare($conn, $clearance_update_query);
                mysqli_stmt_bind_param($clearance_stmt, 's', $serial);

                if (!mysqli_stmt_execute($clearance_stmt)) {
                    echo json_encode(['status' => 500, 'message' => 'Failed to update clearance']);
                    exit();
                }
            }

            // Mark the borrow request as completed
            $borrow_update_query = "UPDATE table_borrow SET is_pending = 'done' WHERE id = ?";
            $borrow_update_stmt = mysqli_prepare($conn, $borrow_update_query);
            mysqli_stmt_bind_param($borrow_update_stmt, 'i', $id);

            if (mysqli_stmt_execute($borrow_update_stmt)) {
                echo json_encode(['status' => 200, 'message' => 'Approval process completed successfully']);
            } else {
                echo json_encode(['status' => 500, 'message' => 'Failed to update borrow request']);
            }
        } else {
            echo json_encode(['status' => 500, 'message' => 'Failed to insert approval status']);
        }
    } else {
        echo json_encode(['status' => 404, 'message' => 'Borrow request not found']);
    }
} else {
    echo json_encode(['status' => 400, 'message' => 'Invalid request']);
}



?>





<?php
if (isset($_POST['update_approval'])) {
    $id = $_POST['id'] ?? null;               // Clearance ID
    $approval_status = $_POST['approval_status'] ?? null; // Approval status
    $device_value = $_POST['device_value'] ?? null;       // Combined device ID and serial
    $its_device = $_POST['device_name'] ?? null;           // Its device identifier
    $its_device = $_POST['its_device'] ?? null;

    $inventory_id = $device_serial = null;

    // Split device_value into ID and serial
    if ($device_value) {
        list($inventory_id, $device_serial) = explode('|', $device_value);
    }

    // Validate required fields
    if (!$id || !$approval_status) {
        echo json_encode(['status' => 400, 'message' => 'Clearance ID and approval status are required']);
        exit();
    }

    if ($approval_status === 'approve' && (!$inventory_id || !$device_serial)) {
        echo json_encode(['status' => 400, 'message' => 'Device ID and serial are required for approval']);
        exit();
    }

    if ($approval_status === 'disapprove' && empty($its_device)) {
        echo json_encode(['status' => 400, 'message' => 'Its_device is required for disapproval']);
        exit();
    }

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

        if ($approval_status === 'approve') {
            // Update inventory
            $inventory_update_query = "
                UPDATE table_inventory 
                SET borrowers_email = ?, borrowers_name = ?, status = 'borrowed', is_borrowed = 1, borrowers_date = ? 
                WHERE id = ?";
            $inventory_stmt = mysqli_prepare($conn, $inventory_update_query);
            mysqli_stmt_bind_param($inventory_stmt, 'sssi', $borrowers_email, $borrowers_name, $date_deployed, $inventory_id);

            if (!mysqli_stmt_execute($inventory_stmt)) {
                echo json_encode(['status' => 500, 'message' => 'Failed to update inventory']);
                exit();
            }

            // Update clearance
            $clearance_update_query = "
                UPDATE table_clearance 
                SET status = 'borrowed', is_pending = 'done', approval_status = 'approved', device_id = ?, serial = ? 
                WHERE id = ?";
            $clearance_stmt = mysqli_prepare($conn, $clearance_update_query);
            mysqli_stmt_bind_param($clearance_stmt, 'isi', $inventory_id, $device_serial, $id);

            if (!mysqli_stmt_execute($clearance_stmt)) {
                echo json_encode(['status' => 500, 'message' => 'Failed to update clearance']);
                exit();
            }
        } elseif ($approval_status === 'disapprove') {
            // Update clearance for disapproval
            $clearance_update_query = "
                UPDATE table_clearance 
                SET status = 'disapproved', approval_status = 'disapproved', is_pending = 'done', device_id = NULL, serial = NULL 
                WHERE id = ?";
            $clearance_stmt = mysqli_prepare($conn, $clearance_update_query);
            mysqli_stmt_bind_param($clearance_stmt, 'i', $id);

            if (!mysqli_stmt_execute($clearance_stmt)) {
                echo json_encode(['status' => 500, 'message' => 'Failed to update clearance']);
                exit();
            }

            // Fetch inventory record where its_device matches the device_name from the form
            $select_inventory_query = "
                SELECT id 
                FROM table_inventory 
                WHERE is_borrowed = 0 
                AND mark_borrowed = 1 
                AND its_device = ? 
                LIMIT 1";
            $select_stmt = mysqli_prepare($conn, $select_inventory_query);
            mysqli_stmt_bind_param($select_stmt, 's', $its_device);
            mysqli_stmt_execute($select_stmt);
            $select_result = mysqli_stmt_get_result($select_stmt);

            if ($row = mysqli_fetch_assoc($select_result)) {
                $selected_inventory_id = $row['id'];

                // Update the inventory to reset mark_borrowed
                $update_mark_borrowed_query = "
                    UPDATE table_inventory 
                    SET mark_borrowed = 0 
                    WHERE id = ?";
                $update_stmt = mysqli_prepare($conn, $update_mark_borrowed_query);
                mysqli_stmt_bind_param($update_stmt, 'i', $selected_inventory_id);

                if (!mysqli_stmt_execute($update_stmt)) {
                    echo json_encode(['status' => 500, 'message' => 'Failed to update inventory mark_borrowed']);
                    exit();
                }
            } else {
                echo json_encode(['status' => 404, 'message' => 'No matching inventory found for its_device']);
                exit();
            }
        }

        echo json_encode(['status' => 200, 'message' => ucfirst($approval_status) . ' process completed successfully']);
    } else {
        echo json_encode(['status' => 404, 'message' => 'Clearance request not found']);
    }
} else {
    echo json_encode(['status' => 400, 'message' => 'Invalid request']);
}
?>