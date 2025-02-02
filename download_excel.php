<?php
include 'database.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $role = $_GET['role'] ?? null;
    $building = $_GET['building'] ?? null;
    $floor = $_GET['floor'] ?? null;
    $room = $_GET['room'] ?? null;

    // Base query
    $query = "SELECT id, its_device, serial, borrowers_email, borrowers_name, location, user_role 
              FROM table_inventory 
              WHERE 1=1";
    $params = [];
    $types = '';

    // Add filters dynamically
    if (!empty($role)) {
        $query .= " AND user_role = ?";
        $params[] = $role;
        $types .= 's';
    }
    
    if (!empty($building)) {
        $query .= " AND location LIKE ?";
        $params[] = $building . '-%';
        $types .= 's';
    }
    
    // Ensure floor and room filters are only added if building exists
    // if (!empty($building) && !empty($floor)) {
    //     $query .= " AND location LIKE ?";
    //     $params[] = '%-' . $floor . '-%';
    //     $types .= 's';
    // }
    
    // if (!empty($building) && !empty($room)) {
    //     $query .= " AND location LIKE ?";
    //     $params[] = '%-' . $room;
    //     $types .= 's';
    // }
    

    // Debugging: Log query and parameters
    error_log("Generated Query: $query");
    error_log("Query Parameters: " . json_encode($params));

    // Prepare and execute the query
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if data exists
    if ($result->num_rows === 0) {
        error_log("No data found for the provided filters.");
        die('No data found matching the selected filters.');
    }

    // Create Excel file
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set headers
    $sheet->setCellValue('A1', 'ID');
    $sheet->setCellValue('B1', 'Device Name');
    $sheet->setCellValue('C1', 'Serial');
    $sheet->setCellValue('D1', 'Borrower Email');
    $sheet->setCellValue('E1', 'Borrower Name');
    $sheet->setCellValue('F1', 'Location');
    $sheet->setCellValue('G1', 'User Role');

    // Populate rows
    $rowIndex = 2;
    while ($row = $result->fetch_assoc()) {
        $sheet->setCellValue('A' . $rowIndex, $row['id']);
        $sheet->setCellValue('B' . $rowIndex, $row['its_device']);
        $sheet->setCellValue('C' . $rowIndex, $row['serial']);
        $sheet->setCellValue('D' . $rowIndex, $row['borrowers_email']);
        $sheet->setCellValue('E' . $rowIndex, $row['borrowers_name']);
        $sheet->setCellValue('F' . $rowIndex, $row['location']);
        $sheet->setCellValue('G' . $rowIndex, $row['user_role']);
        $rowIndex++;
    }

    // Output Excel file
    $writer = new Xlsx($spreadsheet);

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="filtered_report.xlsx"');
    $writer->save('php://output');
    exit;
}
?>
