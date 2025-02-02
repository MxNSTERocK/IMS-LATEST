<?php
// activity_logger.php

function logUserActivity($userId, $email, $activity, $sessionId, $oldValue = null, $newValue = null) {
    global $conn; // Use the database connection
    $ip_address = $_SERVER['REMOTE_ADDR']; // Get user's IP address
    $user_agent = $_SERVER['HTTP_USER_AGENT']; // Get browser and OS information
    $hostname = gethostbyaddr($ip_address); // Get hostname from IP address

    $stmt = $conn->prepare("INSERT INTO table_user_activity (user_id, email, activity, ip_address, user_agent, session_id, hostname, old_value, new_value) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($conn->error));
    }
    $stmt->bind_param('issssssss', $userId, $email, $activity, $ip_address, $user_agent, $sessionId, $hostname, $oldValue, $newValue);
    if ($stmt->execute() === false) {
        die('Execute failed: ' . htmlspecialchars($stmt->error));
    }
    $stmt->close();
}

?>
