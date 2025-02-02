<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

if (isset($_POST['request_consumable']) && $_POST['request_consumable'] === "true") {
    // Validate CSRF token
    if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode(['icon' => 'error', 'message' => 'Invalid CSRF token.']);
        exit;
    }

    // Get and sanitize form data
    $consumableValue = $_POST['consumable_value'];
    $requestor = mysqli_real_escape_string($conn, $_POST['requestor']);
    $quantity = (int)$_POST['quantity']; // Cast quantity as integer
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $dateRequested = $_POST['date_requested'];

    // Validate date format
    if (!DateTime::createFromFormat('Y-m-d', $dateRequested)) {
        echo json_encode(['icon' => 'error', 'message' => 'Invalid date format.']);
        exit;
    }

    // Split the consumableValue and sanitize
    $consumableData = explode('|', $consumableValue);
    if (count($consumableData) < 4) {
        echo json_encode(['icon' => 'error', 'message' => 'Invalid consumable data.']);
        exit;
    }

    // Assign values to variables and sanitize them
    $consumable = mysqli_real_escape_string($conn, $consumableData[1]);
    $brand = mysqli_real_escape_string($conn, $consumableData[2]);
    $model = mysqli_real_escape_string($conn, $consumableData[3]);
    $availableQuantity = (int)$consumableData[4]; // Cast available quantity as integer

    // Check if requested quantity is valid
    if ($quantity > $availableQuantity) {
        echo json_encode(['icon' => 'error', 'message' => 'Requested quantity exceeds available stock.']);
        exit;
    }

    // Use a transaction for consistency
    mysqli_begin_transaction($conn);
    try {
        // Insert request into the requested consumable table
        $insertQuery = "INSERT INTO table_requested_consumable (consumable, requestor, quantity, department, date_requested) 
                        VALUES ('$consumable', '$requestor' ,'$quantity', '$department', '$dateRequested')";
        if (!mysqli_query($conn, $insertQuery)) {
            throw new Exception('Failed to insert request.');
        }

        // Update inventory: decrease available quantity
        $updateQuery = "UPDATE table_consumable 
                        SET quantity = quantity - $quantity 
                        WHERE id = " . (int)$consumableData[0]; // Use the consumable ID to update
        if (!mysqli_query($conn, $updateQuery)) {
            throw new Exception('Failed to update inventory.');
        }

        mysqli_commit($conn);
        echo json_encode(['icon' => 'success', 'message' => 'Request successfully processed.']);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(['icon' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['icon' => 'error', 'message' => 'Invalid request.']);
}

// ADD PERIPHERAL

if (isset($_POST['add_peripheral'])) {
    // Ensure no extra output
    ob_clean();
    header('Content-Type: application/json');

    $res = ['status' => 500, 'message' => 'Unknown error'];

    try {
        // Validate CSRF token
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            throw new Exception('Invalid CSRF token');
        }

        // Required fields
        $required_fields = ['peripheral', 'brand', 'model', 'measure', 'measurement', 'project', 'status', 'date_requested'];
        $missing_fields = [];

        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
                $missing_fields[] = ucfirst($field);
            }
        }

        if (!empty($missing_fields)) {
            throw new Exception('Required fields missing: ' . implode(', ', $missing_fields));
        }

        // Database Connection Check
        if (!$conn) {
            throw new Exception('Database connection error.');
        }

        // Sanitize Inputs
        $peripheral = mysqli_real_escape_string($conn, trim($_POST['peripheral']));
        $brand = mysqli_real_escape_string($conn, trim($_POST['brand']));
        $model = mysqli_real_escape_string($conn, trim($_POST['model']));
        $measure = mysqli_real_escape_string($conn, trim($_POST['measure']));
        $measurement = mysqli_real_escape_string($conn, trim($_POST['measurement']));
        $project = mysqli_real_escape_string($conn, trim($_POST['project']));
        $status = mysqli_real_escape_string($conn, trim($_POST['status']));
        $date_requested = mysqli_real_escape_string($conn, trim($_POST['date_requested']));

        // Prepare SQL statement
        $stmt = $conn->prepare("INSERT INTO table_peripheral 
            (peripheral, brand, model, measure, measurement, project, status, date_requested) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt) {
            throw new Exception("SQL Prepare Error: " . $conn->error);
        }

        // Bind and execute
        if (!$stmt->bind_param("ssssssss", $peripheral, $brand, $model, $measure, $measurement, $project, $status, $date_requested)) {
            throw new Exception("Binding Error: " . $stmt->error);
        }

        if (!$stmt->execute()) {
            throw new Exception("Execute Error: " . $stmt->error);
        }

        if ($stmt->affected_rows === 0) {
            throw new Exception("No records inserted.");
        }

        // Log Activity
        logUserActivity($_SESSION['id'], $_SESSION['email'], "Added Peripheral: $peripheral", session_id());

        $res = ['status' => 200, 'message' => 'Peripheral added successfully'];

        $stmt->close();
    } catch (Exception $e) {
        error_log($e->getMessage());
        $res = ['status' => 422, 'message' => $e->getMessage()];
    }

    // Ensure clean output
    echo json_encode($res, JSON_UNESCAPED_UNICODE);
    exit;
}
