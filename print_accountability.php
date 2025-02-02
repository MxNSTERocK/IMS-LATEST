<?php
include 'query/auth.php'; // No output here
include 'database.php';   // No output here

require('vendor/setasign/fpdf/fpdf.php');

$id = $_GET['id'];
$user_role = $_SESSION['user_role'];
$firstname = $_SESSION['firstname'];

// Database query to fetch data
$query = "SELECT * FROM table_inventory WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('assets/img/feu-logo.png', 40, 5, 25);
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 20, 'Far Eastern College - Cavite', 0, 1, 'C');
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, -7, 'Fixed Assets Accountability Form', 0, 1, 'C');
        $this->Ln(10);
    }
}

$pdf = new PDF();
$pdf->AddPage();

$rightMargin = 10;
$pageWidth = 210;

$faafNoY = 20 + 15;

$pdf->SetXY($pageWidth - 20 - 60, $faafNoY);
$pdf->Cell(20, 10, 'FAAF NO.:', 0, 0);
$pdf->Cell(50, 10, '', 'B', 1);

$pdf->Ln(-1);

$pdf->SetXY($pageWidth - 20 - 60, $pdf->GetY());
$pdf->Cell(20, 10, 'DATE:', 0, 0);
$pdf->Cell(50, 8, '', 'B', 1);

$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 10, 'DESCRIPTION OF PROPERTY', 1, 1, 'C');

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Property Code', 1, 0, 'C');
$pdf->Cell(20, 10, 'Qty.', 1, 0, 'C');
$pdf->Cell(75, 10, 'Item Description', 1, 0, 'C');
$pdf->Cell(30, 10, 'Acquisition Cost', 1, 0, 'C');
$pdf->Cell(25, 10, 'Total', 1, 1, 'C');

$itemsQuery = "SELECT * FROM table_inventory WHERE id = ?";
$itemsStmt = $conn->prepare($itemsQuery);
$itemsStmt->bind_param("i", $id);
$itemsStmt->execute();
$itemsResult = $itemsStmt->get_result();

while ($item = $itemsResult->fetch_assoc()) {
    $pdf->Cell(40, 10, '', 1, 0);
    $pdf->Cell(20, 10, '', 1, 0);
    $pdf->Cell(75, 10, $item['its_device'] . ' (' . $item['serial'] . ') ' . $item['model'], 1, 0, 'L');
    $pdf->Cell(30, 10, '', 1, 0);
    $pdf->Cell(25, 10, '', 1, 1);
}

$rowsLeft = 4 - $itemsResult->num_rows;
for ($i = 0; $i < $rowsLeft; $i++) {
    $pdf->Cell(40, 10, '', 1, 0);
    $pdf->Cell(20, 10, '', 1, 0);
    $pdf->Cell(75, 10, '', 1, 0);
    $pdf->Cell(30, 10, '', 1, 0);
    $pdf->Cell(25, 10, '', 1, 1);
}

$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$headerWidth = 140;
$headerX = ($pdf->GetPageWidth() - $headerWidth) / 2;
$pdf->SetX($headerX);
$pdf->Cell($headerWidth, 10, 'ACKNOWLEDGEMENT', 1, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$text = "I assume complete responsibility for the property listed above and certify that it shall be used only in the official business of Far Eastern College.";
$width = 140;
$x = ($pdf->GetPageWidth() - $width) / 2;
$pdf->SetX($x);
$pdf->MultiCell($width, 8, $text, 1, 'C');

$pdf->Ln(15);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(30, 8, 'NAME:', 0, 0);
$pdf->Cell(60, 8, isset($data['borrowers_name']) ? strtoupper($data['borrowers_name']) : '', 'B', 0, 0); // Convert Borrower Name to uppercase
$pdf->Cell(30, 8, 'DATE:', 0, 0, 'C');
$pdf->Cell(60, 8, isset($data['borrowers_date']) ? $data['borrowers_date'] : '', 'B', 1);

$pdf->Cell(30, 8, 'DEPARTMENT:', 0, 0);
$pdf->Cell(60, 8, '', 'B', 0, 0);
$pdf->Cell(30, 8, 'POSITION:', 0, 0, 'C');
$pdf->Cell(60, 8, '', 'B', 1);

$pdf->Cell(30, 8, 'LOCATION:', 0, 0);
$pdf->Cell(60, 8, '', 'B', 0, 0);
$pdf->Cell(30, 8, 'SIGNATURE:', 0, 0, 'C');
$pdf->Cell(60, 8, '', 'B', 1);

$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(95, 10, 'PROPERTY ASSIGNMENT DETAIL', 0, 0, 'L');
$pdf->Cell(95, 10, 'FEC Inventory Assets and Maintenance System', 0, 1, 'L');

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(45, 8, 'NOTED BY:', 0, 0);
$pdf->Cell(45, 8, $firstname, 'B', 0);
$pdf->Cell(45, 8, 'ASSET NAME:', 0, 0);
$pdf->Cell(45, 8, '', 'B', 1);

$pdf->Cell(45, 8, 'RELEASED BY:', 0, 0);
$pdf->Cell(45, 8, $firstname, 'B', 0);
$pdf->Cell(45, 8, 'ASSET TAG:', 0, 0);
$pdf->Cell(45, 8, '', 'B', 1);

$pdf->Cell(45, 8, 'RECEIVED BY:', 0, 0);
$pdf->Cell(45, 8, isset($data['borrowers_name']) ? $data['borrowers_name'] : '', 'B', 0, 0);
$pdf->Cell(45, 8, 'CHECKED & ENCODED BY:', 0, 0);
$pdf->Cell(45, 8, '', 'B', 1);

$pdf->Ln(10);

$pdf->Output();
