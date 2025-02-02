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
$rptgp = $_POST['rptgp'] ?? 'N/A';
$date = $_POST['date'] ?? 'N/A';
$purpose = $_POST['purpose'] ?? 'N/A';
$items = $_POST['items'] ?? [];
$from = $_POST['from'] ?? 'N/A';
$to = $_POST['to'] ?? 'N/A';
$focal = $_POST['focal'] ?? 'N/A';
$requestor = $_POST['requestor'] ?? 'N/A';
$head = $_POST['head'] ?? 'N/A';
$custodian = $_POST['custodian'] ?? 'N/A';
$guard = $_POST['guard'] ?? 'N/A';
$veeps = $_POST['veeps'] ?? 'N/A';

$gatepass = isset($_POST['gatepass']) ? '•' : '';
$borrow = isset($_POST['borrow']) ? '•' : '';
$transfer = isset($_POST['transfer']) ? '•' : '';

// Create new Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Applicant\'s Copy'); // Rename first tab to "Applicant's Copy"

// Set column widths for Applicant's Copy sheet
$sheet->getColumnDimension('A')->setWidth(5);
$sheet->getColumnDimension('B')->setWidth(10);
$sheet->getColumnDimension('C')->setWidth(12);
$sheet->getColumnDimension('D')->setWidth(50);
$sheet->getColumnDimension('E')->setWidth(10);
$sheet->getColumnDimension('F')->setWidth(15);
$sheet->getColumnDimension('G')->setWidth(25);
$sheet->getColumnDimension('H')->setWidth(25);

// Set row heights
$sheet->getRowDimension(1)->setRowHeight(30);
$sheet->getRowDimension(2)->setRowHeight(50);
$sheet->getRowDimension(3)->setRowHeight(25);

// Insert and position logo
$drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
$drawing->setPath('assets/img/feu-logo.png'); // Update with the correct logo path
$drawing->setHeight(150); // Adjust logo size
$drawing->setCoordinates('B2'); // Place in column B
$drawing->setOffsetX(5); // Fine-tune horizontal offset
$drawing->setWorksheet($sheet);

// Merge cells for header text
$sheet->mergeCells('C2:F2');
$sheet->mergeCells('C3:F3');

// Add text and style
$sheet->setCellValue('C2', 'FAR EASTERN COLLEGE-SILANG, INC');
$sheet->getStyle('C2')->getFont()->setBold(true)->setName('Arial')->setSize(14);
$sheet->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

$sheet->setCellValue('C3', 'REQUEST FOR PROPERTY TRANSFER & GATE PASS');
$sheet->getStyle('C3')->getFont()->setName('Arial')->setSize(12);
$sheet->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

// Additional content
$sheet->setCellValue('G1', 'PROPERTY DEPARTMENT');
$sheet->setCellValue('E7', 'RPTGP #: ' . $rptgp);
$sheet->setCellValue('G6', 'Gate Pass    ' . $gatepass);

$sheet->setCellValue('G7', 'Borrow         ' . $borrow);
$sheet->setCellValue('E8', 'Date: ' . $date);
$sheet->setCellValue('G8', 'Transfer          ' . $transfer);

$sheet->setCellValue('A9', 'Qty');
$sheet->setCellValue('B9', 'Unit');
$sheet->setCellValue('C9', 'Prop No.');
$sheet->setCellValue('D9', 'Item & Description');
$sheet->setCellValue('E9', 'Return');
$sheet->setCellValue('F9', 'Date');
$sheet->setCellValue('G9', 'Printed Name & Signature');

$id = $_POST['id']; // Get the ID from the URL

$query = "
SELECT 
    clearance.device_name, 
    clearance.serial, 
    inventory.brand, 
    inventory.model FROM table_clearance AS clearance INNER JOIN 
    table_inventory AS inventory ON clearance.device_id = inventory.id WHERE clearance.id = $id";

$result = $conn->query($query);

$row = 10; // Start adding data after the header
while ($data = $result->fetch_assoc()) {
    $sheet->setCellValue("A$row", '1'); // Default quantity
    $sheet->setCellValue("B$row", 'Unit'); // Placeholder unit
    $sheet->setCellValue("C$row", ''); // Placeholder Prop No.
    $sheet->setCellValue("D$row", $data['device_name'] . "\n" . $data['serial'] . "\n" . $data['brand'] . "\n" . $data['model']);
    $sheet->getStyle("D$row")->getAlignment()
        ->setWrapText(true)
        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
        ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);


    $sheet->setCellValue("E$row", ''); // Placeholder Return
    $sheet->setCellValue("F$row", ''); // Placeholder Date
    $sheet->setCellValue("G$row", ''); // Placeholder Printed Name & Signature
    $row++;
}

// Add extra rows for manual data entry
for ($i = 0; $i < 5; $i++) {
    $sheet->setCellValue("A$row", '');
    $sheet->setCellValue("B$row", '');
    $sheet->setCellValue("C$row", '');
    $sheet->setCellValue("D$row", '');
    $sheet->setCellValue("E$row", '');
    $sheet->setCellValue("F$row", '');
    $sheet->setCellValue("G$row", '');
    $row++;
}

// Query to fetch the borrower's name from the database
$borrowerQuery = "SELECT borrowers_name FROM table_clearance LIMIT 1"; // Adjust table name and conditions as needed
$borrowerResult = $conn->query($borrowerQuery);

if ($borrowerResult && $borrowerData = $borrowerResult->fetch_assoc()) {
    $borrowersName = $borrowerData['borrowers_name'];
} else {
    $borrowersName = 'No Data'; // Fallback text if no data is found
}

$sheet->setCellValue('A17', 'Purpose: _______' . $purpose . '__________________________________________________________________________________________');
$sheet->setCellValue('A18', 'LOCATION OF ASSET: ' . $locationFrom);
$sheet->setCellValue('E18', 'DESTINATION OF ASSET: ' . $locationTo);
$sheet->setCellValue('A19', 'From: ' . $from . ' ________________________________________________');
$sheet->setCellValue('E19', 'To: ' . $to . ' _____________________________________');
$sheet->setCellValue('A20', 'Dept./Ins./Office: ' . $focal . '______________________________________');
$sheet->setCellValue('E20', 'Dept./Ins./Office: ' . $borrowersName);
$sheet->setCellValue('C21', 'Focal Person/Printed Name & Signature : ');
$sheet->setCellValue('E21', 'Requestor/Office/Printed Name & Signature');
$sheet->setCellValue('A23', 'Requested by:');
$sheet->setCellValue('E23', 'Noted by: ');
$sheet->setCellValue('A24', 'Dept./Ins./Office: ' . $head . '___________________________________');
$sheet->setCellValue('E24', 'Sig over Printed Name: ' . $custodian . '____________________________');
$sheet->setCellValue('C25', 'Req Printed & Signature/ Sig of Dept Head: ');
$sheet->setCellValue('E25', 'Property Custodian/Req Printed & Signature:');
$sheet->setCellValue('A27', 'Witness by: ');
$sheet->setCellValue('E27', 'Approved by: ');
$sheet->setCellValue('A28', 'Guard on Duty :  ' . $guard . '_______________________');
$sheet->setCellValue('E28', 'Sig over Printed Name: DR. MYRNA P. QUINTO_');

// Apply underline formatting to the name only
$sheet->getStyle('E28')->getFont()->applyFromArray([
    'underline' => Font::UNDERLINE_SINGLE, // Underlines the text
]);

$sheet->setCellValue('C29', 'Req Printed & Signature/ Sig of Dept Head');
$sheet->setCellValue('E29', 'Executive Director (for Permanent Transfer Only)');
$sheet->setCellValue('G31', "Applicant\'s Copy");
$sheet->setCellValue('G32', 'Version 2024');

// Apply table borders
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];
$sheet->getStyle("A9:G" . ($row - 1))->applyFromArray($styleArray);

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////




















// // Create additional sheets
// $sheet2 = $spreadsheet->createSheet(1); // Create at position 1 (second tab)
// $sheet2->setTitle('Security Guard Copy'); // Rename second tab to "Security Guard Copy"

// // Set column widths for Security Guard Copy sheet
// $sheet2->getColumnDimension('A')->setWidth(5);
// $sheet2->getColumnDimension('B')->setWidth(10);
// $sheet2->getColumnDimension('C')->setWidth(12);
// $sheet2->getColumnDimension('D')->setWidth(50);
// $sheet2->getColumnDimension('E')->setWidth(10);
// $sheet2->getColumnDimension('F')->setWidth(15);
// $sheet2->getColumnDimension('G')->setWidth(25);
// $sheet2->getColumnDimension('H')->setWidth(25);

// // Set row heights for Security Guard Copy sheet
// $sheet2->getRowDimension(1)->setRowHeight(30);
// $sheet2->getRowDimension(2)->setRowHeight(50);
// $sheet2->getRowDimension(3)->setRowHeight(25);

// // Insert and position logo for Security Guard Copy sheet
// $drawing2 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
// $drawing2->setPath('assets/img/feu-logo.png'); // Update with the correct logo path
// $drawing2->setHeight(150); // Adjust logo size
// $drawing2->setCoordinates('B2'); // Place in column B
// $drawing2->setOffsetX(5); // Fine-tune horizontal offset
// $drawing2->setWorksheet($sheet2);

// // Merge cells for header text
// $sheet2->mergeCells('C2:F2');
// $sheet2->mergeCells('C3:F3');

// // Add text and style
// $sheet2->setCellValue('C2', 'FAR EASTERN COLLEGE-SILANG, INC');
// $sheet2->getStyle('C2')->getFont()->setBold(true)->setName('Arial')->setSize(14);
// $sheet2->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

// $sheet2->setCellValue('C3', 'REQUEST FOR PROPERTY TRANSFER & GATE PASS');
// $sheet2->getStyle('C3')->getFont()->setName('Arial')->setSize(12);
// $sheet2->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

// // Additional content for Security Guard Copy
// $sheet2->setCellValue('G1', 'PROPERTY DEPARTMENT');
// $sheet2->setCellValue('E7', 'RPTGP #: _____________');
// $sheet2->setCellValue('G6', 'Gate Pass    •');
// $sheet2->setCellValue('G7', 'Borrow         •');
// $sheet2->setCellValue('E8', 'Date: ________________');
// $sheet2->setCellValue('G8', 'Return          •');

// $sheet2->setCellValue('A9', 'Qty');
// $sheet2->setCellValue('B9', 'Unit');
// $sheet2->setCellValue('C9', 'Prop No.');
// $sheet2->setCellValue('D9', 'Item & Description');
// $sheet2->setCellValue('E9', 'Return');
// $sheet2->setCellValue('F9', 'Date');
// $sheet2->setCellValue('G9', 'Printed Name & Signature');

// // Fetch data from database for Security Guard Copy
// $result = $conn->query($query);
// $row = 10; // Start adding data after the header
// while ($data = $result->fetch_assoc()) {
//     $sheet2->setCellValue("A$row", '1'); // Default quantity
//     $sheet2->setCellValue("B$row", 'Unit'); // Placeholder unit
//     $sheet2->setCellValue("C$row", ''); // Placeholder Prop No.
//     $sheet2->setCellValue("D$row", $data['device_name'] . ' (' . $data['serial'] . ')');
//     $sheet2->setCellValue("E$row", ''); // Placeholder Return
//     $sheet2->setCellValue("F$row", ''); // Placeholder Date
//     $sheet2->setCellValue("G$row", ''); // Placeholder Printed Name & Signature
//     $row++;
// }

// // Add extra rows for manual data entry for Security Guard Copy
// for ($i = 0; $i < 5; $i++) {
//     $sheet2->setCellValue("A$row", '');
//     $sheet2->setCellValue("B$row", '');
//     $sheet2->setCellValue("C$row", '');
//     $sheet2->setCellValue("D$row", '');
//     $sheet2->setCellValue("E$row", '');
//     $sheet2->setCellValue("F$row", '');
//     $sheet2->setCellValue("G$row", '');
//     $row++;
// }

// // Query to fetch the borrower's name from the database for Security Guard Copy sheet
// $borrowerResult = $conn->query($borrowerQuery);
// $borrowersName = $borrowerResult && $borrowerData = $borrowerResult->fetch_assoc() ? $borrowerData['borrowers_name'] : 'No Data';

// $sheet2->setCellValue('A17', 'Purpose: __________________________________________________________________________________________________');
// $sheet2->setCellValue('A18', 'LOCATION OF ASSET');
// $sheet2->setCellValue('E18', 'DESTINATION OF ASSET');
// $sheet2->setCellValue('A19', 'From: ___________________________________________________');
// $sheet2->setCellValue('E19', 'To: _____________________________________');
// $sheet2->setCellValue('A20', 'Dept./Ins./Office: _________________________________________');
// $sheet2->setCellValue('E20', 'Dept./Ins./Office: _' . $borrowersName . '___________');
// $sheet2->setCellValue('C21', 'Focal Person/Printed Name & Signature');
// $sheet2->setCellValue('E21', 'Requestor/Office/Printed Name & Signature');
// $sheet2->setCellValue('A23', 'Requested by:');
// $sheet2->setCellValue('E23', 'Noted by: ');
// $sheet2->setCellValue('A24', 'Dept./Ins./Office:______________________________________');
// $sheet2->setCellValue('E24', 'Sig over Printed Name:_MS._SONIA BEDUA ____');
// $sheet2->setCellValue('C25', 'Req Printed & Signature/ Sig of Dept Head');
// $sheet2->setCellValue('E25', 'Property Custodian/Req Printed & Signature');
// $sheet2->setCellValue('A27', 'Witness by: ');
// $sheet2->setCellValue('E27', 'Approved by: ');
// $sheet2->setCellValue('A28', 'Guard on Duty: __________________________________________');
// $sheet2->setCellValue('E28', 'Sig over Printed Name: DR. MYRNA P. QUINTO_');

// // Apply underline formatting to the name only for Security Guard Copy
// $sheet2->getStyle('E28')->getFont()->applyFromArray([
//     'underline' => Font::UNDERLINE_SINGLE, // Underlines the text
// ]);

// $sheet2->setCellValue('C29', 'Req Printed & Signature/ Sig of Dept Head');
// $sheet2->setCellValue('E29', 'Executive Director (for Permanent Transfer Only)');
// $sheet2->setCellValue('G31', "Property Custodian Copy ");
// $sheet2->setCellValue('G32', 'Version 2024');

// // Apply table borders for Security Guard Copy
// $sheet2->getStyle("A9:G" . ($row - 1))->applyFromArray($styleArray);

// // Create the third sheet
// $sheet3 = $spreadsheet->createSheet(2); // Create at position 2 (third tab)
// $sheet3->setTitle('Focal Person Copy'); // Rename third tab to "Admin Copy"

// // Set column widths for Admin Copy sheet
// $sheet3->getColumnDimension('A')->setWidth(5);
// $sheet3->getColumnDimension('B')->setWidth(10);
// $sheet3->getColumnDimension('C')->setWidth(12);
// $sheet3->getColumnDimension('D')->setWidth(50);
// $sheet3->getColumnDimension('E')->setWidth(10);
// $sheet3->getColumnDimension('F')->setWidth(15);
// $sheet3->getColumnDimension('G')->setWidth(25);
// $sheet3->getColumnDimension('H')->setWidth(25);

// // Set row heights for Admin Copy sheet
// $sheet3->getRowDimension(1)->setRowHeight(30);
// $sheet3->getRowDimension(2)->setRowHeight(50);
// $sheet3->getRowDimension(3)->setRowHeight(25);

// // Insert and position logo for Admin Copy sheet
// $drawing3 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
// $drawing3->setPath('assets/img/feu-logo.png'); // Update with the correct logo path
// $drawing3->setHeight(150); // Adjust logo size
// $drawing3->setCoordinates('B2'); // Place in column B
// $drawing3->setOffsetX(5); // Fine-tune horizontal offset
// $drawing3->setWorksheet($sheet3);

// // Merge cells for header text
// $sheet3->mergeCells('C2:F2');
// $sheet3->mergeCells('C3:F3');

// // Add text and style
// $sheet3->setCellValue('C2', 'FAR EASTERN COLLEGE-SILANG, INC');
// $sheet3->getStyle('C2')->getFont()->setBold(true)->setName('Arial')->setSize(14);
// $sheet3->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

// $sheet3->setCellValue('C3', 'REQUEST FOR PROPERTY TRANSFER & GATE PASS');
// $sheet3->getStyle('C3')->getFont()->setName('Arial')->setSize(12);
// $sheet3->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

// // Additional content for Admin Copy
// $sheet3->setCellValue('G1', 'PROPERTY DEPARTMENT');
// $sheet3->setCellValue('E7', 'RPTGP #: _____________');
// $sheet3->setCellValue('G6', 'Gate Pass    •');
// $sheet3->setCellValue('G7', 'Borrow         •');
// $sheet3->setCellValue('E8', 'Date: ________________');
// $sheet3->setCellValue('G8', 'Return          •');

// $sheet3->setCellValue('A9', 'Qty');
// $sheet3->setCellValue('B9', 'Unit');
// $sheet3->setCellValue('C9', 'Prop No.');
// $sheet3->setCellValue('D9', 'Item & Description');
// $sheet3->setCellValue('E9', 'Return');
// $sheet3->setCellValue('F9', 'Date');
// $sheet3->setCellValue('G9', 'Printed Name & Signature');

// // Fetch data from database for Admin Copy
// $result = $conn->query($query);
// $row = 10; // Start adding data after the header
// while ($data = $result->fetch_assoc()) {
//     $sheet3->setCellValue("A$row", '1'); // Default quantity
//     $sheet3->setCellValue("B$row", 'Unit'); // Placeholder unit
//     $sheet3->setCellValue("C$row", ''); // Placeholder Prop No.
//     $sheet3->setCellValue("D$row", $data['device_name'] . ' (' . $data['serial'] . ')'); // Item description with serial
//     $sheet3->setCellValue("E$row", ''); // Placeholder Return
//     $sheet3->setCellValue("F$row", ''); // Placeholder Date
//     $sheet3->setCellValue("G$row", ''); // Placeholder Printed Name & Signature
//     $row++;
// }

// // Add extra rows for manual data entry for Admin Copy
// for ($i = 0; $i < 5; $i++) {
//     $sheet3->setCellValue("A$row", '');
//     $sheet3->setCellValue("B$row", '');
//     $sheet3->setCellValue("C$row", '');
//     $sheet3->setCellValue("D$row", '');
//     $sheet3->setCellValue("E$row", '');
//     $sheet3->setCellValue("F$row", '');
//     $sheet3->setCellValue("G$row", '');
//     $row++;
// }

// // Query to fetch the borrower's name from the database for Admin Copy sheet
// $borrowerResult = $conn->query($borrowerQuery);
// if ($borrowerResult && $borrowerData = $borrowerResult->fetch_assoc()) {
//     $borrowersName = $borrowerData['borrowers_name'];
// } else {
//     $borrowersName = 'No Data';  // Set a default value if no data found.
// }
// $sheet3->setCellValue('A17', 'Purpose: __________________________________________________________________________________________________');
// $sheet3->setCellValue('A18', 'LOCATION OF ASSET');
// $sheet3->setCellValue('E18', 'DESTINATION OF ASSET');
// $sheet3->setCellValue('A19', 'From: ___________________________________________________');
// $sheet3->setCellValue('E19', 'To: _____________________________________');
// $sheet3->setCellValue('A20', 'Dept./Ins./Office: _________________________________________');
// $sheet3->setCellValue('E20', 'Dept./Ins./Office: _' . $borrowersName . '___________');
// $sheet3->setCellValue('C21', 'Focal Person/Printed Name & Signature');
// $sheet3->setCellValue('E21', 'Requestor/Office/Printed Name & Signature');
// $sheet3->setCellValue('A23', 'Requested by:');
// $sheet3->setCellValue('E23', 'Noted by: ');
// $sheet3->setCellValue('A24', 'Dept./Ins./Office:______________________________________');
// $sheet3->setCellValue('E24', 'Sig over Printed Name:_MS._SONIA BEDUA ____');
// $sheet3->setCellValue('C25', 'Req Printed & Signature/ Sig of Dept Head');
// $sheet3->setCellValue('E25', 'Property Custodian/Req Printed & Signature');
// $sheet3->setCellValue('A27', 'Witness by: ');
// $sheet3->setCellValue('E27', 'Approved by: ');
// $sheet3->setCellValue('A28', 'Guard on Duty: __________________________________________');
// $sheet3->setCellValue('E28', 'Sig over Printed Name: DR. MYRNA P. QUINTO_');

// // Apply underline formatting to the name only for Admin Copy
// $sheet3->getStyle('E28')->getFont()->applyFromArray([
//     'underline' => Font::UNDERLINE_SINGLE, // Underlines the text
// ]);

// $sheet3->setCellValue('C29', 'Req Printed & Signature/ Sig of Dept Head');
// $sheet3->setCellValue('E29', 'Executive Director (for Permanent Transfer Only)');
// $sheet3->setCellValue('G31', "Property Custodian Copy ");
// $sheet3->setCellValue('G32', 'Version 2024');

// // Apply table borders for Admin Copy
// $sheet3->getStyle("A9:G" . ($row - 1))->applyFromArray($styleArray);


// // Create the fourth sheet
// $sheet4 = $spreadsheet->createSheet(3); // Create at position 3 (fourth tab)
// $sheet4->setTitle('Property Custodian Copy'); // Rename fourth tab to "Property Custodian Copy"

// // Set column widths for Property Custodian Copy sheet
// $sheet4->getColumnDimension('A')->setWidth(5);
// $sheet4->getColumnDimension('B')->setWidth(10);
// $sheet4->getColumnDimension('C')->setWidth(12);
// $sheet4->getColumnDimension('D')->setWidth(50);
// $sheet4->getColumnDimension('E')->setWidth(10);
// $sheet4->getColumnDimension('F')->setWidth(15);
// $sheet4->getColumnDimension('G')->setWidth(25);
// $sheet4->getColumnDimension('H')->setWidth(25);

// // Set row heights for Property Custodian Copy sheet
// $sheet4->getRowDimension(1)->setRowHeight(30);
// $sheet4->getRowDimension(2)->setRowHeight(50);
// $sheet4->getRowDimension(3)->setRowHeight(25);

// // Insert and position logo for Property Custodian Copy sheet
// $drawing4 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
// $drawing4->setPath('assets/img/feu-logo.png'); // Update with the correct logo path
// $drawing4->setHeight(150); // Adjust logo size
// $drawing4->setCoordinates('B2'); // Place in column B
// $drawing4->setOffsetX(5); // Fine-tune horizontal offset
// $drawing4->setWorksheet($sheet4);

// // Merge cells for header text
// $sheet4->mergeCells('C2:F2');
// $sheet4->mergeCells('C3:F3');

// // Add text and style
// $sheet4->setCellValue('C2', 'FAR EASTERN COLLEGE-SILANG, INC');
// $sheet4->getStyle('C2')->getFont()->setBold(true)->setName('Arial')->setSize(14);
// $sheet4->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

// $sheet4->setCellValue('C3', 'REQUEST FOR PROPERTY TRANSFER & GATE PASS');
// $sheet4->getStyle('C3')->getFont()->setName('Arial')->setSize(12);
// $sheet4->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

// // Additional content for Property Custodian Copy
// $sheet4->setCellValue('G1', 'PROPERTY DEPARTMENT');
// $sheet4->setCellValue('E7', 'RPTGP #: _____________');
// $sheet4->setCellValue('G6', 'Gate Pass    •');
// $sheet4->setCellValue('G7', 'Borrow         •');
// $sheet4->setCellValue('E8', 'Date: ________________');
// $sheet4->setCellValue('G8', 'Return          •');

// $sheet4->setCellValue('A9', 'Qty');
// $sheet4->setCellValue('B9', 'Unit');
// $sheet4->setCellValue('C9', 'Prop No.');
// $sheet4->setCellValue('D9', 'Item & Description');
// $sheet4->setCellValue('E9', 'Return');
// $sheet4->setCellValue('F9', 'Date');
// $sheet4->setCellValue('G9', 'Printed Name & Signature');

// // Fetch data from database for Property Custodian Copy
// $result = $conn->query($query);
// $row = 10; // Start adding data after the header
// while ($data = $result->fetch_assoc()) {
//     $sheet4->setCellValue("A$row", '1'); // Default quantity
//     $sheet4->setCellValue("B$row", 'Unit'); // Placeholder unit
//     $sheet4->setCellValue("C$row", ''); // Placeholder Prop No.
//     $sheet4->setCellValue("D$row", $data['device_name'] . ' (' . $data['serial'] . ')'); // Item description with serial
//     $sheet4->setCellValue("E$row", ''); // Placeholder Return
//     $sheet4->setCellValue("F$row", ''); // Placeholder Date
//     $sheet4->setCellValue("G$row", ''); // Placeholder Printed Name & Signature
//     $row++;
// }

// // Add extra rows for manual data entry for Property Custodian Copy
// for ($i = 0; $i < 5; $i++) {
//     $sheet4->setCellValue("A$row", '');
//     $sheet4->setCellValue("B$row", '');
//     $sheet4->setCellValue("C$row", '');
//     $sheet4->setCellValue("D$row", '');
//     $sheet4->setCellValue("E$row", '');
//     $sheet4->setCellValue("F$row", '');
//     $sheet4->setCellValue("G$row", '');
//     $row++;
// }

// // Query to fetch the borrower's name from the database for Property Custodian Copy sheet
// $borrowerResult = $conn->query($borrowerQuery);
// $borrowersName = $borrowerResult && $borrowerData = $borrowerResult->fetch_assoc() ? $borrowerData['borrowers_name'] : 'No Data';

// $sheet4->setCellValue('A17', 'Purpose: __________________________________________________________________________________________________');
// $sheet4->setCellValue('A18', 'LOCATION OF ASSET');
// $sheet4->setCellValue('E18', 'DESTINATION OF ASSET');
// $sheet4->setCellValue('A19', 'From: ___________________________________________________');
// $sheet4->setCellValue('E19', 'To: _____________________________________');
// $sheet4->setCellValue('A20', 'Dept./Ins./Office: _________________________________________');
// $sheet4->setCellValue('E20', 'Dept./Ins./Office: _' . $borrowersName . '___________');
// $sheet4->setCellValue('C21', 'Focal Person/Printed Name & Signature');
// $sheet4->setCellValue('E21', 'Requestor/Office/Printed Name & Signature');
// $sheet4->setCellValue('A23', 'Requested by:');
// $sheet4->setCellValue('E23', 'Noted by: ');
// $sheet4->setCellValue('A24', 'Dept./Ins./Office:______________________________________');
// $sheet4->setCellValue('E24', 'Sig over Printed Name:_MS._SONIA BEDUA ____');
// $sheet4->setCellValue('C25', 'Req Printed & Signature/ Sig of Dept Head');
// $sheet4->setCellValue('E25', 'Property Custodian/Req Printed & Signature');
// $sheet4->setCellValue('A27', 'Witness by: ');
// $sheet4->setCellValue('E27', 'Approved by: ');
// $sheet4->setCellValue('A28', 'Guard on Duty: __________________________________________');
// $sheet4->setCellValue('E28', 'Sig over Printed Name: DR. MYRNA P. QUINTO_');

// // Apply underline formatting to the name only for Property Custodian Copy
// $sheet4->getStyle('E28')->getFont()->applyFromArray([
//     'underline' => Font::UNDERLINE_SINGLE, // Underlines the text
// ]);

// $sheet4->setCellValue('C29', 'Req Printed & Signature/ Sig of Dept Head');
// $sheet4->setCellValue('E29', 'Executive Director (for Permanent Transfer Only)');
// $sheet4->setCellValue('G31', "Property Custodian Copy ");
// $sheet4->setCellValue('G32', 'Version 2024');

// // Apply table borders for Property Custodian Copy
// $sheet4->getStyle("A9:G" . ($row - 1))->applyFromArray($styleArray);

// Write the file
$writer = new Xlsx($spreadsheet);
$filename = 'property_transfer_request_' . date('Ymd_His') . '.xlsx';
$writer->save($filename);

// Redirect to download
header('Location: ' . $filename);
exit();