<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../database.php';
include '../activity_logger.php';

if (isset($_POST['toggle'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $table = mysqli_real_escape_string($conn, $_POST['table']); // Pass the table name dynamically

    // List of allowed tables to prevent SQL injection
    $allowed_tables = [
        'table_users',
        'table_location',
        'table_borrowers_users',
        'table_user_role',
        'table_devices',
        'table_department',
        'table_consumables',
        'table_peripherals'
    ];

    if (!in_array($table, $allowed_tables, true)) {
        $res = [
            'status' => 400,
            'message' => 'Invalid table name'
        ];
    } else {
        $query = "UPDATE $table SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($query);

        if ($stmt) {
            $stmt->bind_param('si', $status, $id);

            if ($stmt) {
                $stmt->bind_param('si', $status, $id);
                $stmt->execute();

                if ($stmt->affected_rows > 0) {
                    logUserActivity($_SESSION['id'], $_SESSION['email'], "Status toggle to: $status in $table", session_id());
                    $res = [
                        'status' => 200,
                        'message' => 'Status updated successfully'
                    ];
                } else {
                    // Differentiate between no match and no change
                    $check_query = "SELECT id FROM $table WHERE id = ?";
                    $check_stmt = $conn->prepare($check_query);
                    $check_stmt->bind_param('i', $id);
                    $check_stmt->execute();
                    $check_stmt->store_result();

                    if ($check_stmt->num_rows === 0) {
                        $res = [
                            'status' => 404,
                            'message' => 'No matching record found'
                        ];
                    } else {
                        $res = [
                            'status' => 204,
                            'message' => 'Status unchanged'
                        ];
                    }
                    $check_stmt->close();
                }

                $stmt->close();
            } else {
                $res = [
                    'status' => 500,
                    'message' => 'Failed to prepare statement: ' . $conn->error
                ];
            }
        } else {
            $res = [
                'status' => 500,
                'message' => 'Failed to prepare statement: ' . $conn->error
            ];
        }
    }
} else {
    $res = [
        'status' => 400,
        'message' => 'Invalid input'
    ];
}

header('Content-Type: application/json');
echo json_encode($res);

if (json_last_error() !== JSON_ERROR_NONE) {
    error_log("JSON Encode Error: " . json_last_error_msg(), 3, "errors.log");
}
