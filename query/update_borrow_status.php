<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['serial'])) {
    $selectedSerial = $_POST['serial'];

    // Fetch the `its_device` for the selected serial
    $deviceQuery = "SELECT its_device FROM table_inventory WHERE serial = '$selectedSerial'";
    $deviceResult = mysqli_query($conn, $deviceQuery);

    if ($deviceResult && mysqli_num_rows($deviceResult) > 0) {
        $deviceRow = mysqli_fetch_assoc($deviceResult);
        $itsDevice = $deviceRow['its_device'];

        // Begin a transaction
        mysqli_begin_transaction($conn);

        try {
            // Reset `mark_borrowed` for the previously borrowed device (only one) in the same `its_device` group
            $resetQuery = "
                UPDATE table_inventory
                SET mark_borrowed = 0
                WHERE its_device = '$itsDevice' AND mark_borrowed = 1
            ";
            mysqli_query($conn, $resetQuery);

            // Set `mark_borrowed = 1` for the selected `serial`
            $updateQuery = "
                UPDATE table_inventory
                SET mark_borrowed = 1
                WHERE serial = '$selectedSerial'
            ";
            mysqli_query($conn, $updateQuery);

            // Commit the transaction
            mysqli_commit($conn);

            echo json_encode(['status' => 200, 'message' => 'Borrow status updated successfully']);
        } catch (Exception $e) {
            // Rollback transaction on error
            mysqli_rollback($conn);
            echo json_encode(['status' => 500, 'message' => 'Failed to update borrow status']);
        }
    } else {
        echo json_encode(['status' => 404, 'message' => 'Device not found']);
    }
} else {
    echo json_encode(['status' => 400, 'message' => 'Invalid request']);
}
?>
