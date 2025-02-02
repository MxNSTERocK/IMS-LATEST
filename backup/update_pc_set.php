<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'database.php';
include 'activity_logger.php';

header('Content-Type: application/json');

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get devices by type and optional PC set name
    if (isset($_POST['action']) && $_POST['action'] === 'get_devices') {
        try {
            $deviceType = $_POST['device_type'];
            $pcSetName = isset($_POST['pc_set_name']) ? $_POST['pc_set_name'] : null;

            $query = "SELECT * FROM table_inventory WHERE its_device = ?";
            $params = [$deviceType];
            $types = "s";

            if ($pcSetName !== null) {
                $query .= " AND pc_set_name = ?";
                $params[] = $pcSetName;
                $types .= "s";
            } else {
                $query .= " AND (pc_set_name IS NULL OR pc_set_name = '')";
            }

            $stmt = mysqli_prepare($conn, $query);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, $types, ...$params);

                if (mysqli_stmt_execute($stmt)) {
                    $result = mysqli_stmt_get_result($stmt);
                    $devices = [];

                    while ($row = mysqli_fetch_assoc($result)) {
                        $devices[] = $row;
                    }

                    echo json_encode([
                        'success' => true,
                        'devices' => $devices
                    ]);
                } else {
                    throw new Exception("Error executing query: " . mysqli_error($conn));
                }

                mysqli_stmt_close($stmt);
            } else {
                throw new Exception("Error preparing statement: " . mysqli_error($conn));
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    // Update device PC set
    else if (isset($_POST['device_id'])) {
        try {
            $deviceId = $_POST['device_id'];
            $pcSetName = $_POST['pc_set_name'] === 'null' ? null : $_POST['pc_set_name'];

            // First check if the device exists
            $checkQuery = "SELECT * FROM table_inventory WHERE id = ?";
            $checkStmt = mysqli_prepare($conn, $checkQuery);

            if (!$checkStmt) {
                throw new Exception("Error preparing check statement: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param($checkStmt, "i", $deviceId);

            if (!mysqli_stmt_execute($checkStmt)) {
                throw new Exception("Error executing check query: " . mysqli_error($conn));
            }

            $result = mysqli_stmt_get_result($checkStmt);

            if (mysqli_num_rows($result) === 0) {
                throw new Exception("Device not found");
            }

            mysqli_stmt_close($checkStmt);

            // Update the device
            $updateQuery = "UPDATE table_inventory SET pc_set_name = ? WHERE id = ?";
            $updateStmt = mysqli_prepare($conn, $updateQuery);

            if (!$updateStmt) {
                throw new Exception("Error preparing update statement: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param($updateStmt, "si", $pcSetName, $deviceId);

            if (!mysqli_stmt_execute($updateStmt)) {
                throw new Exception("Error executing update query: " . mysqli_error($conn));
            }

            if (mysqli_stmt_affected_rows($updateStmt) > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Device updated successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'message' => 'No changes were necessary'
                ]);
            }

            mysqli_stmt_close($updateStmt);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Missing required parameters'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}

// Add error logging
function logError($message)
{
    error_log(date('Y-m-d H:i:s') . " - Error: " . $message . "\n", 3, "error.log");
}

// Close database connection if it exists
if (isset($conn)) {
    mysqli_close($conn);
}
