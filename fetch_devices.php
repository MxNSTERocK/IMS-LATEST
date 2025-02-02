<?php
include 'database.php';

// Fetch devices where device_selection and consumed are both 'No'
$sql = "SELECT * FROM table_consumable_and_peripherals WHERE status = 'Active' AND consumed = 'No'";
$result = $conn->query($sql);

$values = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $values[] = $row;
    }
}
 
// Respond with the updated devices
echo json_encode(['devices' => $values]);

$conn->close();
?>