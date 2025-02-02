<?php
include 'database.php';

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if a table is selected via GET request
$table = isset($_GET['table']) ? $_GET['table'] : 'table_inventory'; // Default to 'table_inventory'

// Query data based on selected table
$sql = "SELECT * FROM `$table`";
$result = $conn->query($sql);

if ($result === false) {
    die("SQL Error: " . $conn->error); // Output SQL error
}

if ($result->num_rows > 0) {
    // Set headers for CSV export
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $table . '.csv');

    $output = fopen("php://output", "w");

    // Fetch column names
    $fields = $result->fetch_fields();
    $headers = [];
    foreach ($fields as $field) {
        $headers[] = $field->name;
    }
    fputcsv($output, $headers);

    // Fetch rows and write to CSV
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
    fclose($output);
} else {
    // Output error if no data is found
    echo "No data found in the table '$table'.";
}

// Close connection
$conn->close();
?>
