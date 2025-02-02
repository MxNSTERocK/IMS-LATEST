<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'database.php';
// include '../activity_logger.php';

header('Content-Type: application/json');

$query = "SELECT DISTINCT pc_set_name FROM table_inventory WHERE pc_set_name IS NOT NULL ORDER BY pc_set_name";
$result = mysqli_query($conn, $query);

$pc_sets = [];
while ($row = mysqli_fetch_assoc($result)) {
    $pc_sets[] = $row;
}

echo json_encode($pc_sets);
?>