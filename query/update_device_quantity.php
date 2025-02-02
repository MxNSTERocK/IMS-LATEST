<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

$deviceName = $_POST['deviceName'] ?? '';
$updatedCount = (int)$_POST['updatedCount'];

if ($deviceName && $updatedCount >= 0) {
    $sql = "UPDATE table_inventory SET quantity = ? WHERE its_device = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $updatedCount, $deviceName);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
}
?>