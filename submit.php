<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ims";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the JSON input from the request body
$data = json_decode(file_get_contents("php://input"), true);

// Extract borrower name and devices
$borrowerName = $conn->real_escape_string($data['borrowerName']);
$devices = $data['devices']; // This is an array of `its_device`

// Update the device_selection and set consumed to Yes based on its_device
foreach ($devices as $device) {
    $device = $conn->real_escape_string($device); // Sanitize input
    $sql = "UPDATE table_inventory SET consumed = 'Yes', borrowers_name = '$borrowerName' WHERE its_device = '$device' AND consumed = 'No'";

    if (!$conn->query($sql)) {
        echo json_encode(["success" => false, "error" => $conn->error]);
        $conn->close();
        exit;
    }
}

// Close the connection
$conn->close();

// Respond with success
echo json_encode(["success" => true]);
?>
