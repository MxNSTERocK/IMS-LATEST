<?php
include 'database.php';

$id = $_GET['id'];

// Fetch user data
$sql = "SELECT * FROM table_users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

echo json_encode($user);

// Close the connection
$stmt->close();
$conn->close();
?>