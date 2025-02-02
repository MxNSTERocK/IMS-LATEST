<?php
ob_start();
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
file_put_contents('debug.log', json_encode($_POST));
include '../database.php';
include '../activity_logger.php';

header('Content-Type: application/json');

// Fetch all borrowed devices
if (isset($_GET['borrowers_email'])) {
    $borrowers_email = $conn->real_escape_string($_GET['borrowers_email']);

    $historyQuery = "SELECT c.*, i.its_device, i.status AS inventory_status 
                     FROM table_clearance c
                     JOIN table_inventory i ON c.device_id = i.id
                     WHERE c.borrowers_email = '$borrowers_email'
                     ORDER BY c.borrow_date DESC";

    $historyResult = $conn->query($historyQuery);
    $borrowHistory = [];

    while ($row = $historyResult->fetch_assoc()) {
        $borrowHistory[] = $row;
    }

    echo json_encode([
        'success' => true,
        'borrowHistory' => $borrowHistory
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Borrower email not provided.'
    ]);
} 

$conn->close();
exit();
?>