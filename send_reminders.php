<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';

require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Function to send reminder email
function sendReminderEmails() {
    global $pdo; // Access the PDO connection

    // Query to get borrowers whose return date has passed and email has not been sent
    $query = "SELECT borrowers_email FROM table_inventory WHERE borrowers_returned_date < CURDATE() AND sent = false";
    $stmt = $pdo->query($query);

    // Check if there are any borrowers to notify
    if ($stmt->rowCount() > 0) {
        // Loop through each borrower and send an email
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $email = $row['borrowers_email'];

            // PHPMailer setup to send the email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; // Gmail SMTP server
                $mail->SMTPAuth = true;
                $mail->Username = 'your_email@gmail.com'; // Your Gmail address
                $mail->Password = 'your_app_password'; // Gmail app password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Set email details
                $mail->setFrom('your_email@gmail.com', 'Device Request System');
                $mail->addAddress($email); // Borrower's email
                $mail->Subject = 'Reminder: Return Your Borrowed Item';
                $mail->Body    = 'This is a reminder to return your borrowed item.';

                // Send the email
                $mail->send();
                echo "Reminder sent to: $email\n";

                // Update database to mark the email as sent
                $updateQuery = "UPDATE table_inventory SET sent = true WHERE borrowers_email = ?";
                $updateStmt = $pdo->prepare($updateQuery);
                $updateStmt->execute([$email]);

            } catch (Exception $e) {
                echo "Error sending email to $email: {$mail->ErrorInfo}\n";
            }
        }
    } else {
        echo "No overdue borrowers to notify.\n";
    }
}

// Call the function to send emails
sendReminderEmails();
?>
