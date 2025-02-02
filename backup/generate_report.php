require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

// Static data
$data = [
    ['Qty' => 1, 'Unit' => 'pcs', 'PropNo' => 'DELL 24 inch', 'Description' => 's/n CN-086Y7p-fcc-fC00-299-AC3x-A01'],
];

// Format
$format = isset($_GET['format']) && in_array($_GET['format'], ['xlsx', 'xls']) ? $_GET['format'] : 'xlsx';

// Create new spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set header titles
$sheet->setCellValue('A1', 'FAR EASTERN COLLEGE-SILANG, INC');
$sheet->mergeCells('A1:H1');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

$sheet->setCellValue('A2', 'PROPERTY DEPARTMENT');
$sheet->mergeCells('A2:H2');
$sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
$sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

$sheet->setCellValue('A3', 'REQUEST FOR PROPERTY TRANSFER & GATE PASS');
$sheet->mergeCells('A3:H3');
$sheet->getStyle('A3')->getFont()->setBold(true)->setSize(12);
$sheet->getStyle('A3')->getAlignment()->setHorizontal('center');

// Add RPTGP # and Date
$sheet->setCellValue('G4', 'RPTGP #:');
$sheet->setCellValue('H4', '__________');
$sheet->setCellValue('G5', 'Date:');
$sheet->setCellValue('H5', date('d/m/Y'));

// Add table headers
$headers = ['Qty', 'Unit', 'Prop No.', 'Item & Description', 'Return', 'Date', 'Printed Name & Signature'];
$column = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($column . '7', $header);
    $sheet->getStyle($column . '7')->getFont()->setBold(true);
    $sheet->getStyle($column . '7')->getBorders()->getAllBorders()->setBorderStyle('thin');
    $column++;
}

// Add data
$row = 8;
foreach ($data as $item) {
    $sheet->setCellValue('A' . $row, $item['Qty']);
    $sheet->setCellValue('B' . $row, $item['Unit']);
    $sheet->setCellValue('C' . $row, $item['PropNo']);
    $sheet->setCellValue('D' . $row, $item['Description']);
    $sheet->getStyle('A' . $row . ':H' . $row)->getBorders()->getAllBorders()->setBorderStyle('thin');
    $row++;
}

// Add Purpose for Replacement Section
$sheet->setCellValue('A11', 'Purpose');
$sheet->mergeCells('A11:H11');
$sheet->getStyle('A11')->getFont()->setBold(true);

// Add other placeholders for sections like signatures
$sheet->setCellValue('A13', 'Requested by:');
$sheet->setCellValue('C13', 'Approved by:');
$sheet->mergeCells('C13:D13');

// Adjust column widths
foreach (range('A', 'H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Generate file
if ($format === 'xlsx') {
    $fileName = 'gatepass.xlsx';
    $writer = new Xlsx($spreadsheet);
    $contentType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
} else {
    $fileName = 'gatepass.xls';
    $writer = new Xls($spreadsheet);
    $contentType = 'application/vnd.ms-excel';
}

// Set headers
header('Content-Type: ' . $contentType);
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

// Save file
$writer->save('php://output');
exit;
