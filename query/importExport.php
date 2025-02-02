<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

//////////////////////////////////////////////// IMPORT AND EXPORT ////////////////////////////////////////////////////////

if (isset($_POST['table']) && $_FILES['file']['tmp_name']) {
    $table = $_POST['table'];
    $filename = $_FILES['file']['tmp_name'];
    $file = fopen($filename, "r");

    // Skip the header row
    fgetcsv($file);

    $successCount = 0;
    $errorCount = 0;

    // Function to process `table_inventory` rows
    function processInventoryRow($row)
    {
        global $conn; // Add this to access the database connection
    
        // Log the exact column count and contents
        error_log("Inventory Row Column Count: " . count($row));
        error_log("Row Contents: " . print_r($row, true));
    
        // Ensure all values are properly escaped to prevent SQL injection
        $escapedRow = array_map(function($value) use ($conn) {
            return $conn->real_escape_string($value);
        }, $row);
    
        // List out all column names explicitly
        $columns = [
            'id', 'property_tag', 'device_selection', 'its_device', 'brand', 'model', 
            'serial', 'mac', 'hostname', 'location', 'os', 'product', 'status', 
            'remarks', 'processor', 'keyboard', 'mouse', 'ram_type', 'ram_size', 
            'storage1', 'size1', 'storage2', 'size2', 'monitor_brand1', 
            'monitor_serial1', 'monitor_brand2', 'monitor_serial2', 'price', 
            'supplier', 'purchase', 'warranty', 'borrowers_name', 'borrowers_email', 
            'borrowers_date', 'borrowers_returned_date', 'approval', 'is_borrowed', 
            'mark_borrowed', 'device_status', 'borrow', 'storage_units1', 
            'storage_units2', 'inv_no', 'po_no', 'dr_no', 'rf_no', 'useful_life', 
            'pc_set_name', 'user_role'
        ];
    
        // Verify column count matches
        if (count($row) === count($columns)) {
            // Construct the INSERT query dynamically
            $columnList = implode(', ', $columns);
            $placeholders = implode(', ', array_fill(0, count($columns), "'%s'"));
            
            $sql = sprintf(
                "INSERT INTO table_inventory ($columnList) VALUES ($placeholders)",
                ...$escapedRow
            );
    
            return $sql;
        }
        
        // Log detailed error if column count doesn't match
        error_log("Column count mismatch. Expected " . count($columns) . ", got " . count($row));
        return false;
    }
    
    // Function to process `table_clearance` rows
    function processClearanceRow($row)
    {
        // Ensure the row has exactly 18 columns as expected
        if (count($row) === 18) {
            return sprintf(
                "INSERT INTO table_clearance (
                    id, clearance_id, device_id, borrowers_email, borrowers_name, device_name, model, brand, serial, 
                    is_pending, approval_status, approval_property, gatepass, borrow_date, returned_date, 
                    return_date, status, user_role
                ) VALUES (
                    '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', 
                    '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s'
                )",
                $row[0], $row[1], $row[2], $row[3], $row[4], $row[5], $row[6], $row[7], $row[8],
                $row[9], $row[10], $row[11], $row[12], $row[13], $row[14], $row[15], $row[16], $row[17]
            );
        }
        return false; // Return false if the row doesn't have the expected column count
    }
    

    // Loop through CSV rows and process based on table selection
    while (($row = fgetcsv($file)) !== false) {
        $sql = false;
        if ($table === 'table_inventory') {
            $sql = processInventoryRow($row);
        } elseif ($table === 'table_clearance') {
            $sql = processClearanceRow($row);
        }

        if ($sql) {
            if ($conn->query($sql)) {
                $successCount++;
            } else {
                $errorCount++;
                error_log("SQL Error: " . $conn->error . " | Query: " . $sql);
            }
        } else {
            $errorCount++;
        }
    }

    fclose($file);

    echo json_encode([
        'status' => 'success',
        'message' => "Data imported: $successCount rows successfully, $errorCount errors.",
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No file uploaded or table not selected.']);
}

?>