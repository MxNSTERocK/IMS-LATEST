<?php
include 'database.php';

// Include Composer's autoloader to load PhpSpreadsheet
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

if (isset($_POST['report_its_inventory'])) {
    $spreadsheet = new Spreadsheet();

    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle("Inventory Available Device");

    $sheet1->setCellValue('A1', 'Consumable');
    $sheet1->mergeCells('A1:I1');
    $sheet1->setCellValue('A2', 'selection');
    $sheet1->setCellValue('B2', 'name');
    $sheet1->setCellValue('C2', 'borrowers_email');
    $sheet1->setCellValue('D2', 'serial');
    $sheet1->setCellValue('E2', 'borrowers_name');
    $sheet1->setCellValue('F2', 'status');
    $sheet1->setCellValue('G2', 'consumed');
    $sheet1->setCellValue('H2', 'location');
    $sheet1->setCellValue('I2', 'date_deployed');

    $sql = "SELECT * FROM table_consumable_and_peripherals WHERE status = 'Active' AND consumed = 'No'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet1->setCellValue('A' . $rowIndex, $row['selection']);
            $sheet1->setCellValue('B' . $rowIndex, $row['name']);
            $sheet1->setCellValue('C' . $rowIndex, $row['borrowers_email']);
            $sheet1->setCellValue('D' . $rowIndex, $row['serial']);
            $sheet1->setCellValue('E' . $rowIndex, $row['borrowers_name']);
            $sheet1->setCellValue('F' . $rowIndex, $row['status']);
            $sheet1->setCellValue('G' . $rowIndex, $row['consumed']);
            $sheet1->setCellValue('H' . $rowIndex, $row['location']);
            $sheet1->setCellValue('I' . $rowIndex, $row['date_deployed']);
            $rowIndex++;
        }
    }

    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle("Request Consumable Consumed");

    $sheet2->setCellValue('A1', 'Consumable');
    $sheet2->mergeCells('A1:I1');
    $sheet2->setCellValue('A2', 'selection');
    $sheet2->setCellValue('B2', 'name');
    $sheet2->setCellValue('C2', 'borrowers_email');
    $sheet2->setCellValue('D2', 'serial');
    $sheet2->setCellValue('E2', 'borrowers_name');
    $sheet2->setCellValue('F2', 'status');
    $sheet2->setCellValue('G2', 'consumed');
    $sheet2->setCellValue('H2', 'location');
    $sheet2->setCellValue('I2', 'date_deployed');

    $sql = "SELECT * FROM table_consumable_and_peripherals WHERE status = 'Inactive' AND consumed = 'Yes'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet2->setCellValue('A' . $rowIndex, $row['selection']);
            $sheet2->setCellValue('B' . $rowIndex, $row['name']);
            $sheet2->setCellValue('C' . $rowIndex, $row['borrowers_email']);
            $sheet2->setCellValue('D' . $rowIndex, $row['serial']);
            $sheet2->setCellValue('E' . $rowIndex, $row['borrowers_name']);
            $sheet2->setCellValue('F' . $rowIndex, $row['status']);
            $sheet2->setCellValue('G' . $rowIndex, $row['consumed']);
            $sheet2->setCellValue('H' . $rowIndex, $row['location']);
            $sheet2->setCellValue('I' . $rowIndex, $row['date_deployed']);
            $rowIndex++;
        }
    }

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="report_consumable.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');

    $conn->close();
    exit;
}
?>