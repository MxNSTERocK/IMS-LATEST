<?php
include '../database.php';

header('Content-Type: application/json');
$response = [
    'consumable' => '',  // Dynamically generated consumable HTML
    'peripheral' => ''   // Dynamically generated peripheral HTML
];

// Example SQL to fetch devices
$sql_consumables = "SELECT * FROM table_consumable_and_peripherals WHERE selection = 'consumable' AND status = 'Active'";
$result_consumables = $conn->query($sql_consumables);
if ($result_consumables->num_rows > 0) {
    while ($row = $result_consumables->fetch_assoc()) {
        $response['consumable'] .= "<button class='device-button' data-serial='{$row['serial']}'>{$row['name']}<br>{$row['serial']}</button>";
    }
}

$sql_peripherals = "SELECT * FROM table_consumable_and_peripherals WHERE selection = 'Peripheral' AND status = 'Active'";
$result_peripherals = $conn->query($sql_peripherals);
if ($result_peripherals->num_rows > 0) {
    while ($row = $result_peripherals->fetch_assoc()) {
        $response['peripheral'] .= "<button class='device-button' data-serial='{$row['serial']}'>{$row['name']}<br>{$row['serial']}</button>";
    }
}

echo json_encode($response);