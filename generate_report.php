<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'database.php';
include 'activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reportType = $_POST['reportType'] ?? 'inventory'; // Determine which report to generate
    $role = $_POST['role'] ?? null;
    $borrowers_email = $_POST['borrowers_email'] ?? null;
    $borrowers_name = $_POST['borrowers_name'] ?? null;
    $status = $_POST['status'] ?? null;

    // Base query
    if ($reportType === 'inventory') {
        $query = "SELECT * FROM table_inventory WHERE 1=1";
    } elseif ($reportType === 'request') {
        $query = "SELECT * FROM table_clearance WHERE 1=1";
    } else {
        echo "<tr><td colspan='6'>Invalid report type.</td></tr>";
        exit;
    }

    $params = [];
    $types = '';

    // Add filters dynamically for inventory
    if ($reportType === 'inventory') {
        if ($role) {
            $query .= " AND user_role = ?";
            $params[] = $role;
            $types .= 's';
        }
        // Other inventory-specific filters (if any)
    }

    // Add filters dynamically for request
    if ($reportType === 'request') {
        if ($role) {
            $query .= " AND role = ?";
            $params[] = $role;
            $types .= 's';
        }
        if ($borrowers_email) {
            $query .= " AND borrowers_email = ?";
            $params[] = $borrowers_email;
            $types .= 's';
        }
        if ($borrowers_name) {
            $query .= " AND borrowers_name = ?";
            $params[] = $borrowers_name;
            $types .= 's';
        }
        if ($status) {
            $query .= " AND status = ?";
            $params[] = $status;
            $types .= 's';
        }
    }

    // Prepare and execute the query
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    // Generate table rows
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($reportType === 'inventory') {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['its_device']}</td>
                        <td>{$row['serial']}</td>
                        <td>{$row['borrowers_date']}</td>
                        <td>{$row['location']}</td>
                        <td>{$row['user_role']}</td>
                      </tr>";
            } elseif ($reportType === 'request') {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['borrowers_name']}</td>
                        <td>{$row['borrowers_email']}</td>
                        <td>{$row['device_name']}</td>
                        <td>{$row['serial']}</td>
                        <td>{$row['borrow_date']}</td>
                        <td>{$row['status']}</td>
                      </tr>";
            }
        }
    } else {
        $colspan = ($reportType === 'inventory') ? 6 : 7;
        echo "<tr><td colspan='{$colspan}'>No records found.</td></tr>";
    }

    $stmt->close();
}
$conn->close();

