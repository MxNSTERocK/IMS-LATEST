<?php
session_start();
error_reporting(0);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

file_put_contents('debug.log', print_r($_POST, true), FILE_APPEND);

require '../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ob_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'send_otp') {
        $email = mysqli_real_escape_string($conn, $_POST['email']);

        $query = "SELECT * FROM table_users WHERE email='$email' AND status='active'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $otp = rand(1000, 9999);
            $expires = date("Y-m-d H:i:s", strtotime('+5 minutes'));

            $updateQuery = "UPDATE table_users SET otp='$otp', otp_expires='$expires' WHERE email='$email'";
            mysqli_query($conn, $updateQuery);

            $mail = new PHPMailer(true);
            
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'feucavite.its@gmail.com';
                $mail->Password   = 'jztr kyjn easy vzhy';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('feucavite.its@gmail.com', 'ITS TEAMS');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Your OTP Code';
                $mail->Body    = "Your OTP code is: <strong>$otp</strong>";

                $mail->send();
                echo json_encode(['status' => 200, 'message' => 'OTP sent successfully.']);
            } catch (Exception $e) {
                echo json_encode(['status' => 500, 'message' => 'Failed to send OTP: ' . $mail->ErrorInfo]);
            }
        } else {
            echo json_encode(['status' => 404, 'message' => 'Email not found.']);
        }
    } elseif ($_POST['action'] === 'reset_password') {
        if (isset($_POST['email'], $_POST['password'])) {
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $password = $_POST['password'];

            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            if ($hashed_password === false) {
                echo json_encode(['status' => 500, 'message' => 'Error hashing password']);
                exit;
            }

            // Use prepared statement
            $stmt = $conn->prepare("UPDATE table_users SET password = ? WHERE email = ?");
            $stmt->bind_param('ss', $hashed_password, $email);

            if ($stmt->execute()) {
                echo json_encode(['status' => 200, 'message' => 'Password reset successful']);
            } else {
                echo json_encode(['status' => 500, 'message' => 'Error updating password']);
            }

            $stmt->close();
        } else {
            echo json_encode(['status' => 400, 'message' => 'Invalid request.']);
        }
    } else {
        echo json_encode(['status' => 400, 'message' => 'Invalid action.']);
    }
} else {
    echo json_encode(['status' => 400, 'message' => 'Invalid request.']);
}

ob_end_flush();
?>
