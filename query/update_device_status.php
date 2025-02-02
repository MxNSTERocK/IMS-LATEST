<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

date_default_timezone_set('Asia/Manila');

$deviceName = $_POST['deviceName'] ?? '';
$isActive = (int)$_POST['isActive'];

if ($deviceName) {
    $sql = "UPDATE table_devices SET request_type = ? WHERE device_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $isActive, $deviceName);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
}
?>
