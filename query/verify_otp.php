<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';


if (isset($_POST['otp'], $_POST['email'])) {
    $otp = $_POST['otp'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Retrieve the user's OTP and expiration time from the database
    $query = "SELECT otp, otp_expires FROM table_users WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $dbOtp = $user['otp'];
        $otpExpires = $user['otp_expires'];

        // Check if the OTP is valid and not expired
        if ($otp === $dbOtp && strtotime($otpExpires) > time()) {
            // OTP is valid
            echo json_encode(['status' => 200, 'message' => 'OTP verified successfully.']);
        } else {
            echo json_encode(['status' => 400, 'message' => 'Invalid or expired OTP.']);
        }
    } else {
        echo json_encode(['status' => 404, 'message' => 'Email not found.']);
    }
} else {
    echo json_encode(['status' => 400, 'message' => 'Invalid request.']);
}
?>
