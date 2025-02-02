<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

// In pullout.php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pullout_deploy_device'])) {
    header('Content-Type: application/json');

    // Sanitize inputs
    $id = $_POST['id'];
    $borrowers_date = $_POST['borrowers_date'];
    $status = $_POST['status'];

    if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode([
            'status' => 403, 
            'message' => 'Invalid CSRF token.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $sql = "UPDATE table_inventory SET 
            borrowers_name = NULL, 
            borrowers_email = NULL, 
            borrowers_date = ?, 
            borrowers_returned_date = NULL, 
            status = ?, 
            is_borrowed = 0, 
            mark_borrowed = 0 
            WHERE id = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssi", $borrowers_date, $status, $id);
        if ($stmt->execute()) {
            echo json_encode([
                'status' => 200, 
                'message' => 'Device pullout updated successfully'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'status' => 500, 
                'message' => 'Failed to update device pullout'
            ], JSON_UNESCAPED_UNICODE);
        }
        $stmt->close();
    } else {
        echo json_encode([
            'status' => 500, 
            'message' => 'Error preparing query'
        ], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode([
        'status' => 400, 
        'message' => 'Invalid request'
    ], JSON_UNESCAPED_UNICODE);
}