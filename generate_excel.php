<?php
include 'query/auth.php';
include 'database.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Font;

// Fetch form data
$rptgp = $_POST['rptgp'] ?? ''; // RPTGP number
$date = $_POST['date'] ?? '';
$purpose = $_POST['purpose'] ?? '';
$location = $_POST['location'] ?? '';
$destination = $_POST['destination'] ?? '';
$items = $_POST['items'] ?? []; // Items as an array of rows
$from = $_POST['from'] ?? '';
$to = $_POST['to'] ?? '';
$requestor = $_POST['requestor'] ?? '';
$focal_person = $_POST['focal_person'] ?? '';
 
// Create a new spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Applicant's Copy");

// Header Section
$sheet->mergeCells('C2:F2');
$sheet->setCellValue('C2', 'FAR EASTERN COLLEGE-SILANG, INC');
$sheet->getStyle('C2')->getFont()->setBold(true)->setName('Arial')->setSize(14);
$sheet->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->mergeCells('C3:F3');
$sheet->setCellValue('C3', 'REQUEST FOR PROPERTY TRANSFER & GATE PASS');
$sheet->getStyle('C3')->getFont()->setName('Arial')->setSize(12);
$sheet->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A6', "RPTGP #: $rptgp");
$sheet->setCellValue('F6', "Date: $date");

// Table Headers
$sheet->setCellValue('A9', 'Qty')
      ->setCellValue('B9', 'Unit')
      ->setCellValue('C9', 'Prop No.')
      ->setCellValue('D9', 'Item & Description')
      ->setCellValue('E9', 'Return')
      ->setCellValue('F9', 'Date')
      ->setCellValue('G9', 'Printed Name & Signature');

// Add Items to the Table
$row = 10; // Start populating data from row 10
foreach ($items as $item) {
    $sheet->setCellValue("A$row", $item['qty'] ?? '');
    $sheet->setCellValue("B$row", $item['unit'] ?? '');
    $sheet->setCellValue("C$row", $item['prop_no'] ?? '');
    $sheet->setCellValue("D$row", $item['description'] ?? '');
    $sheet->setCellValue("E$row", $item['return'] ?? '');
    $sheet->setCellValue("F$row", $item['date'] ?? '');
    $sheet->setCellValue("G$row", $item['signature'] ?? '');
    $row++;
}

// Footer Section
$sheet->setCellValue('A20', "Purpose: $purpose");
$sheet->setCellValue('A22', "From: $from");
$sheet->setCellValue('A23', "To: $to");
$sheet->setCellValue('A24', "Requestor/Office: $requestor");
$sheet->setCellValue('A25', "Focal Person: $focal_person");

// Generate Excel file
$writer = new Xlsx($spreadsheet);
$filename = "Applicant_Copy.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');
$writer->save('php://output');
exit;
?>
