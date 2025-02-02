<?php
include '../query/auth.php'; // No output here
include '../database.php';   // No output here

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

if (isset($_GET['download'])) {
    // Fetch data from database
    $sql = "SELECT its_device, brand, model, serial, price, remarks FROM table_inventory WHERE status = 'Dispose'";
    $result = $conn->query($sql);

    if (!$result) {
        die("Query failed: " . $conn->error);
    }

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->getSheetView()->setZoomScale(85);

    $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(11);

    $sheet->mergeCells('A7:A9');
    $sheet->setCellValue('A7', 'LOGO HERE');
    $sheet->getStyle('A7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('B7:E8');
    $sheet->setCellValue('B7', 'FAR EASTERN COLLEGE - CAVITE');
    $sheet->getStyle('B7')->getFont()->setBold(true)->setSize(16);
    $sheet->getStyle('B7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    $sheet->mergeCells('G5:H5');
    $sheet->setCellValue('G5', 'FEUC-FADF-002 2024 NOV 28');
    $sheet->getStyle('G5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('G5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->getStyle('G9')->getBorders()->getLeft()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('G9')->getBorders()->getRight()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('G9')->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('G9')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);

    $sheet->getStyle('G10')->getBorders()->getLeft()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('G10')->getBorders()->getRight()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('G10')->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('G10')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);

    $sheet->getStyle('G11')->getBorders()->getLeft()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('G11')->getBorders()->getRight()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('G11')->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('G11')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);

    $sheet->getStyle('A47:H47')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('A47:H47')->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('A47:H47')->getBorders()->getRight()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('A47:H47')->getBorders()->getLeft()->setBorderStyle(Border::BORDER_THIN);

    $sheet->getStyle('A60:H60')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('A60:H60')->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('A60:H60')->getBorders()->getRight()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('A60:H60')->getBorders()->getLeft()->setBorderStyle(Border::BORDER_THIN);

    $sheet->setCellValue('G7', 'FADF No. :');
    $sheet->setCellValue('H7', '                                               ');
    $sheet->getStyle('H7')->getFont()->setUnderline(true);

    $sheet->setCellValue('H9', 'CAPEX');
    $sheet->setCellValue('H10', 'NON CAPEX');
    $sheet->setCellValue('H11', 'CONSUMABLES');

    $sheet->getStyle('H9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('H9')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    $sheet->getStyle('H10')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('H10')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    $sheet->getStyle('H11')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('H11')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('B9:E9');
    $sheet->setCellValue('B9', 'FIXED ASSETS DISPOSAL FORM');
    $sheet->getStyle('B9')->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle('B9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    $headers = ['Property No.', 'Qty', 'Item Description', 'Brand', 'Model', 'Serial', 'Amount', 'Reason'];
    $col = 'A';

    foreach ($headers as $header) {
        $sheet->setCellValue($col . '13', $header);
        $sheet->getStyle($col . '13')->getFont()->setBold(true);
        $sheet->getStyle($col . '13')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($col . '13')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle($col . '13')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('D9D9D9');
        $col++;
    }

    $row = 14;
    while (($data = $result->fetch_assoc()) && $row <= 43) {
        $sheet->setCellValue('A' . $row, 'PROP-' . sprintf('%04d', $row - 13));
        $sheet->setCellValue('B' . $row, '1');
        $sheet->setCellValue('C' . $row, $data['its_device']);
        $sheet->setCellValue('D' . $row, $data['brand']);
        $sheet->setCellValue('E' . $row, $data['model']);
        $sheet->setCellValue('F' . $row, $data['serial']);
        $sheet->setCellValue('G' . $row, $data['price']);
        $sheet->setCellValue('H' . $row, $data['remarks']);
        $row++;
    }

    while ($row <= 43) {
        $sheet->fromArray(array_fill(0, 8, ''), null, 'A' . $row);
        $row++;
    }

    // PROPERTY NO.
    $sheet->getStyle('A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    // QTY
    $sheet->getStyle('B')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    // Item Description
    $sheet->getStyle('C')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('C')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    // Brand
    $sheet->getStyle('D')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('D')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    // Model
    $sheet->getStyle('E')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('E')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    // Serial
    $sheet->getStyle('F')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('F')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    // Amount
    $sheet->getStyle('G')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('G')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    // Reason
    $sheet->getStyle('H')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('H')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->getStyle('A13:H43')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

    $sheet->mergeCells('A45:D45');
    $sheet->setCellValue('A45', 'Note: Attached is an image of the item(s) that must be disposed of');
    $sheet->getStyle('A45')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A45')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('A47:H47');
    $sheet->setCellValue('A47', 'APRROVAL');
    $sheet->getStyle('A47')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A47')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->setCellValue('A49', 'Initiated by:');
    $sheet->getStyle('A49')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A49')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->setCellValue('B49', '                                                                               ');
    $sheet->getStyle('B49')->getFont()->setUnderline(true);
    $sheet->mergeCells('B49:C49');

    $sheet->mergeCells('B50:C50');
    $sheet->setCellValue('B50', 'FOCAL Person/Printed Name & Signature');

    $sheet->setCellValue('A53', 'Initiated by:');
    $sheet->getStyle('A53')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A53')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('B53:C53');
    $sheet->setCellValue('B53', '                                                                               ');
    $sheet->getStyle('B53')->getFont()->setUnderline(true);
    $sheet->mergeCells('B54:C54');
    $sheet->setCellValue('B54', 'FOCAL Person/Printed Name & Signature');

    $sheet->setCellValue('F49', 'Verified by:');
    $sheet->getStyle('F49')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('F49')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('G49:H49');
    $sheet->setCellValue('G49', '                                                                               ');
    $sheet->getStyle('G49')->getFont()->setUnderline(true);

    $sheet->mergeCells('G50:H50');
    $sheet->setCellValue('G50', 'Property Custodian/Printed Name & Signature');

    $sheet->setCellValue('F53', 'Approve by:');
    $sheet->getStyle('F53')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('F53')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('G53:H53');
    $sheet->setCellValue('G53', '                                                                               ');
    $sheet->getStyle('G53')->getFont()->setUnderline(true);

    $sheet->mergeCells('G54:H54');
    $sheet->setCellValue('G54', 'Accounting Officer/Printed Name & Signature');

    $sheet->mergeCells('G57:H57');
    $sheet->setCellValue('F57', 'Noted by');

    $sheet->mergeCells('G58:H58');
    $sheet->setCellValue('G58', 'Executive Director/Printed Name & Signature');

    $sheet->setCellValue('G57', '                                                                               ');
    $sheet->getStyle('G57')->getFont()->setUnderline(true);

    $sheet->mergeCells('A60:H60');
    $sheet->setCellValue('A60', 'DISAPPROVE');
    $sheet->getStyle('A60')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A60')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->setCellValue('A63', 'Transported by   :');

    $sheet->mergeCells('B63:C63');
    $sheet->mergeCells('B64:C64');
    $sheet->setCellValue('B63', '                                                                               ');
    $sheet->getStyle('B63')->getFont()->setUnderline(true);
    $sheet->setCellValue('B64', 'Printed Name & Signature');
    $sheet->getStyle('B64')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B64')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->setCellValue('A67', 'Company   :');
    $sheet->mergeCells('B67:C67');
    $sheet->setCellValue('B67', '                                                                               ');
    $sheet->getStyle('B67')->getFont()->setUnderline(true);
    $sheet->getStyle('B67')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B67')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->setCellValue('A69', 'Contact no.   :');
    $sheet->setCellValue('B69', '                                                                               ');
    $sheet->getStyle('B69')->getFont()->setUnderline(true);
    $sheet->mergeCells('B69:C69');

    $sheet->setCellValue('A71', 'Email Address   :');
    $sheet->mergeCells('B71:C71');
    $sheet->setCellValue('B71', '                                                                               ');
    $sheet->getStyle('B71')->getFont()->setUnderline(true);

    $sheet->setCellValue('F64', 'Official Receipt no   :');
    $sheet->mergeCells('G64:H64');
    $sheet->setCellValue('G64', '                                                                               ');
    $sheet->getStyle('G64')->getFont()->setUnderline(true);

    $sheet->setCellValue('F67', 'Amount   :');
    $sheet->mergeCells('G67:H67');
    $sheet->setCellValue('G67', '                                                                               ');
    $sheet->getStyle('G67')->getFont()->setUnderline(true);

    $columnWidths = [20, 10, 30, 15, 15, 20, 15, 25];
    $col = 'A';
    foreach ($columnWidths as $width) {
        $sheet->getColumnDimension($col)->setWidth($width);
        $col++;
    }

    // Save the file to the browser for download
    ob_end_clean();
    $writer = new Xlsx($spreadsheet);
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="asset_disposal_form.xlsx"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
    exit();
}
?>

<html>

<head>
    <title>Download Disposal Form</title>
</head>

<body>
    <form method="get">
        <button type="submit" name="download">Download Disposal Form</button>
    </form>
</body>

</html>