<!-- can delete -->

<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

if (isset($_GET['id'])) {
$id = mysqli_real_escape_string($conn, $_GET['id']);
    // For borrowers
    $borrower_query = "SELECT * FROM table_borrowers_users WHERE id='$id'";
    $borrower_query_run = mysqli_query($conn, $borrower_query);

    if (mysqli_num_rows($borrower_query_run) == 1) {
        $borrower = mysqli_fetch_array($borrower_query_run);
        $res = [
            'status' => 200,
            'message' => 'Borrower fetched successfully',
            'data' => [
                'borrowers_firstname' => isset($borrower['firstname']) ? $borrower['firstname'] : null,
                'borrowers_lastname' => isset($borrower['lastname']) ? $borrower['lastname'] : null,
                'borrowers_email' => isset($borrower['email']) ? $borrower['email'] : null,
                'borrowers_department' => isset($borrower['department']) ? $borrower['department'] : null,
                'borrowers_status' => isset($borrower['status']) ? $borrower['status'] : null,
            ]
        ];
        echo json_encode($res);
        return;
    }
}