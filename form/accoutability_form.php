<?php
include '../query/auth.php'; // No output here
include '../database.php';   // No output here

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Border;

// $id = $_GET['id'];

// Prepare SQL query
$id = $_GET['id'];  // Get the ID from the URL
$user_role = $_SESSION['user_role'];
$firstname = $_SESSION['firstname'];

$stmt = $conn->prepare("SELECT * FROM table_clearance WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// Create a new Spreadsheet object
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set column widths
$sheet->getColumnDimension('A')->setWidth(20);
$sheet->getColumnDimension('B')->setWidth(20);
$sheet->getColumnDimension('C')->setWidth(15);
$sheet->getColumnDimension('D')->setWidth(20);
$sheet->getColumnDimension('E')->setWidth(20);

// Set the title
$sheet->mergeCells('A1:E1');
$sheet->setCellValue('A1', 'FAR EASTERN COLLEGE - CAVITE');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->mergeCells('A2:E2');
$sheet->setCellValue('A2', 'PROPERTY ENDORSEMENT/ACCOUNTABILITY FORM');
$sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
$sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Add the endorsement text
$sheet->mergeCells('A4:B4');
$sheet->setCellValue('A4', 'This is to endorse the following property to:');
$sheet->getStyle('A4')->getFont()->setBold(true);

$sheet->mergeCells('C4:E4');
$sheet->setCellValue('C4', '___________'.$data['borrowers_name']. '_______________________________'); // Use "\n" for a new line
$sheet->getStyle('C4')->getFont()->setUnderline(\PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE);

$sheet->mergeCells('C5:D5');
// Add underline for the employer and position fields
$sheet->setCellValue('C5', '(Printed name of employer)');
$sheet->getStyle('C5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('C5')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);


// $sheet->setCellValue('C20', '                                          ');
$sheet->getStyle('C20')->getFont()->setUnderline(\PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE);
$sheet->setCellValue('E5', '(Position)');
$sheet->getStyle('E5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('E5')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);


// Add the table headers
$sheet->mergeCells('A7:A8'); // Merge A7 and A8
$sheet->setCellValue('A7', "Particulars\n(Item Description, Brand, Model & Serial No.)"); // Use "\n" for a new line
$sheet->getStyle('A7')->getFont()->setSize(8); // Set font size to 8


// Table Value
$sheet->setCellValue('A9', $data['device_name'] . ' ' . $data['brand'] . "\n" . $data['model'] . ' ' . $data['serial']);
$sheet->getStyle('A9')->getAlignment()->setWrapText(true);
$sheet->getStyle('A9')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A9')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

$sheet->setCellValue('E9', $data['borrow_date']);
$sheet->getStyle('E9')->getAlignment()->setWrapText(true);
$sheet->getStyle('E9')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('E9')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

$sheet->getStyle('A7')->getAlignment()->setWrapText(true); // Enable text wrapping
$sheet->getStyle('A7')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A7')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
// End of Table Value

$sheet->mergeCells('B7:B8'); // Merge B7 and B8
$sheet->setCellValue('B7', "Property No\n(Barcode Tag)"); // Use "\n" for a new line
$sheet->getStyle('B7')->getAlignment()->setWrapText(true); // Enable text wrapping
$sheet->getStyle('B7')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // Center text horizontally
$sheet->getStyle('B7')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER); // Center text vertically

$sheet->mergeCells('C7:C8');
$sheet->setCellValue('C7', "Quantity"); // Use "\n" for a new line
$sheet->getStyle('C7')->getAlignment()->setWrapText(true); // Enable text wrapping
$sheet->getStyle('C7')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // Center text horizontally
$sheet->getStyle('C7')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER); // Center text vertically

$sheet->setCellValue('C9', "1"); // Use "\n" for a new line|
$sheet->getStyle('C9')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // Center text horizontally
$sheet->getStyle('C9')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER); // Center text vertically

$sheet->mergeCells('D7:E7');
$sheet->setCellValue('D7', 'Acquisition Cost');
$sheet->getStyle('D7')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // Center text horizontally
$sheet->getStyle('D7')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER); // Center text vertically

$sheet->setCellValue('D8', 'Cost');
$sheet->getStyle('D8')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // Center text horizontally
$sheet->getStyle('D8')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER); // Center text vertically

$sheet->setCellValue('E8', 'Date');
$sheet->getStyle('E8')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // Center text horizontally
$sheet->getStyle('E8')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER); // Center text vertically


// Add borders to the table headers
$headerStyle = [
    'borders' => [
        'outline' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];
$sheet->getStyle('A7:E7')->applyFromArray($headerStyle);

// Add borders to the table rows (empty rows for now)
$tableRowsStyle = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];
$sheet->getStyle('A7:E16')->applyFromArray($tableRowsStyle);

// Merge cells for the acknowledgment text
$sheet->mergeCells('D17:E25');
$sheet->setCellValue('D17', 'This is to acknowledge receipt of the above-listed property to be used for university purposes only. I understand that I may be held financially liable for loss or damage to university property under my control if loss or damage results from negligence, intentional act, or failure to exercise reasonable care in safeguarding, maintaining, or servicing said property.');
$sheet->getStyle('D17')->getAlignment()->setWrapText(true);

// Add borders to the acknowledgment section
$acknowledgmentStyle = [
    'borders' => [
        'outline' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];
$sheet->getStyle('D17:E22')->applyFromArray($acknowledgmentStyle);

// Add the endorsed by section
$sheet->setCellValue('A18', 'Endorsed by:');
$sheet->mergeCells('A21:B21'); // Merge cells
$sheet->mergeCells('A20:B20'); // Merge cells
$sheet->setCellValue('A21', 'Name & Signature of Focal Custodian');
$sheet->getStyle('A21')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A21')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

$sheet->setCellValue('A20', '___________JESUSA MINERVA ISO___________'); // Make it Dynamic // get data from database
$sheet->getStyle('A20')->getFont()->setUnderline(\PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE);

// Set some text in cell C20
$sheet->setCellValue('C20', '                                          ');
// Apply underline to the font in cell C20
$sheet->getStyle('C20')->getFont()->setUnderline(\PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE);

$sheet->setCellValue('C21', 'Date');
$sheet->getStyle('C21')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('C21')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

// Add the noted by sections
// Set some text in cell C26
$sheet->setCellValue('C26', '                                ');
// Apply underline to the font in cell C26
$sheet->getStyle('C26')->getFont()->setUnderline(\PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE);

$sheet->mergeCells('A27:B27'); // Merge cells
$sheet->mergeCells('A26:B26'); // Merge cells
$sheet->setCellValue('A27', 'Name & Signature of Department Head');
$sheet->getStyle('A27')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A27')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

$sheet->setCellValue('A26', '___________GILBERT ANYAYAHAN___________'); // Add text to test underlining
$sheet->getStyle('A26')->getFont()->setUnderline(\PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE);

$sheet->setCellValue('C27', 'Date');
$sheet->getStyle('C27')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('C27')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

$sheet->setCellValue('A24', 'Noted by:');

$sheet->mergeCells('D27:E27'); // Merge cells

// Set some text in cell D27
$sheet->setCellValue('D27', '____________________________________________________');
// Apply underline to the font in cell C27
$sheet->getStyle('D27')->getFont()->setUnderline(\PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE);

$sheet->mergeCells('D28:E28'); // Merge cells
$sheet->setCellValue('D28', 'Signature of Employee'); // Set the value

// Center text horizontally and vertically
$sheet->getStyle('D28')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('D28')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

// Add underline for the signature field
// $sheet->getStyle('D34')->getFont()->setUnderline(Font::UNDERLINE_SINGLE);

$sheet->setCellValue('A30', 'Checked by:');

// Set some text in cell C32
$sheet->setCellValue('C32', '                                  ');
// Apply underline to the font in cell C32
$sheet->getStyle('C32')->getFont()->setUnderline(\PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE);
$sheet->setCellValue('C33', 'Date');
$sheet->getStyle('C33')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('C33')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

$sheet->mergeCells('A33:B33'); // Merge cells
$sheet->mergeCells('A32:B32'); // Merge cells
$sheet->setCellValue('A33', 'Name & Signature of Property Custodian');
$sheet->getStyle('A33')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A33')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
$sheet->setCellValue('A32', '___________SONIA "OLIVE" BEDUA___________'); // Add text to test underlining
$sheet->getStyle('A32')->getFont()->setUnderline(\PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE);

$sheet->mergeCells('D32:E32'); // Merge cells
// Set some text in cell C26
$sheet->setCellValue('D32', '___________________________________________________');
// Apply underline to the font in cell C26
$sheet->getStyle('D32')->getFont()->setUnderline(\PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE);

$sheet->mergeCells('D33:E33'); // Merge cells
$sheet->setCellValue('D33', 'Date'); // Set the value

// Center text horizontally and vertically
$sheet->getStyle('D33')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('D33')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

$sheet->getStyle('C22:C35')->getBorders()->getRight()->setBorderStyle(Border::BORDER_THIN);

$sheet->getStyle('E7:E35')->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK);
$sheet->getStyle('A7:A35')->getBorders()->getLeft()->setBorderStyle(Border::BORDER_THICK);
$sheet->getStyle('A35:E35')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THICK);
$sheet->getStyle('A6:E6')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THICK);

// Define the directory to save the file
$directory = '../generated';

// Create the directory if it doesn't exist
if (!is_dir($directory)) {
    mkdir($directory, 0777, true);
}

// Save the file inside the generated folder
$filename = $directory . '/accountability.xlsx';
$writer = new Xlsx($spreadsheet);
$writer->save($filename);

// Set headers for download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . urlencode('property_endorsement.xlsx') . '"');
header('Content-Length: ' . filesize($filename));

// Read the file and send it to the browser
readfile($filename);

exit;
