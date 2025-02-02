<?php
include 'database.php';

// composer require phpoffice/phpspreadsheet:^1.18.0
// zip

// Include Composer's autoloader to load PhpSpreadsheet
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

/////////////////////////////////////////////////////// USERS ///////////////////////////////////////////////////////

if (isset($_POST['report_users'])) {
    $spreadsheet = new Spreadsheet();

    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle("Users Active");

    $sheet1->setCellValue('A1', 'Users Active');
    $sheet1->mergeCells('A1:I1');
    $sheet1->setCellValue('A2', 'employee_id');
    $sheet1->setCellValue('B2', 'firstname');
    $sheet1->setCellValue('C2', 'lastname');
    $sheet1->setCellValue('D2', 'email');
    $sheet1->setCellValue('E2', 'status');
    $sheet1->setCellValue('F2', 'user_role');

    $sql = "SELECT * FROM table_users WHERE status = 'Active'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet1->setCellValue('A' . $rowIndex, $row['employee_id']);
            $sheet1->setCellValue('B' . $rowIndex, $row['firstname']);
            $sheet1->setCellValue('C' . $rowIndex, $row['lastname']);
            $sheet1->setCellValue('D' . $rowIndex, $row['email']);
            $sheet1->setCellValue('E' . $rowIndex, $row['status']);
            $sheet1->setCellValue('F' . $rowIndex, $row['user_role']);
            $rowIndex++;
        }
    }

    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle("Users Inactive");

    $sheet2->setCellValue('A1', 'Users Inactive');
    $sheet2->mergeCells('A1:I1');
    $sheet2->setCellValue('A2', 'employee_id');
    $sheet2->setCellValue('B2', 'firstname');
    $sheet2->setCellValue('C2', 'lastname');
    $sheet2->setCellValue('D2', 'email');
    $sheet2->setCellValue('E2', 'status');
    $sheet2->setCellValue('F2', 'user_role');

    $sql = "SELECT * FROM table_users WHERE status = 'Inactive'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet2->setCellValue('A' . $rowIndex, $row['employee_id']);
            $sheet2->setCellValue('B' . $rowIndex, $row['firstname']);
            $sheet2->setCellValue('C' . $rowIndex, $row['lastname']);
            $sheet2->setCellValue('D' . $rowIndex, $row['email']);
            $sheet2->setCellValue('E' . $rowIndex, $row['status']);
            $sheet2->setCellValue('F' . $rowIndex, $row['user_role']);
            $rowIndex++;
        }
    }

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="users_report.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');

    $conn->close();
    exit;
}

/////////////////////////////////////////////////////// CONSUMABLE ///////////////////////////////////////////////////////

if (isset($_POST['report_request_consumable'])) {
    $spreadsheet = new Spreadsheet();

    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle("Available Consumable");

    $sheet1->setCellValue('A1', 'Available Consumable');
    $sheet1->mergeCells('A1:I1');
    $sheet1->setCellValue('A2', 'selection');
    $sheet1->setCellValue('B2', 'name');
    $sheet1->setCellValue('C2', 'borrowers_email');
    $sheet1->setCellValue('D2', 'serial');
    $sheet1->setCellValue('E2', 'borrowers_name');
    $sheet1->setCellValue('F2', 'status');
    $sheet1->setCellValue('G2', 'status');
    $sheet1->setCellValue('H2', 'location');
    $sheet1->setCellValue('I2', 'date_deployed');

    $sql = "SELECT * FROM table_consumable_and_peripherals WHERE status = 'Active' ";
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
            $sheet1->setCellValue('G' . $rowIndex, $row['status']);
            $sheet1->setCellValue('H' . $rowIndex, $row['location']);
            $sheet1->setCellValue('I' . $rowIndex, $row['date_deployed']);
            $rowIndex++;
        }
    }

    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle("status Consumable");

    $sheet2->setCellValue('A1', 'status Consumable');
    $sheet2->mergeCells('A1:I1');
    $sheet2->setCellValue('A2', 'selection');
    $sheet2->setCellValue('B2', 'name');
    $sheet2->setCellValue('C2', 'borrowers_email');
    $sheet2->setCellValue('D2', 'serial');
    $sheet2->setCellValue('E2', 'borrowers_name');
    $sheet2->setCellValue('F2', 'status');
    $sheet2->setCellValue('G2', 'status');
    $sheet2->setCellValue('H2', 'location');
    $sheet2->setCellValue('I2', 'date_deployed');

    $sql = "SELECT * FROM table_consumable_and_peripherals WHERE status = 'Inactive'";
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
            $sheet2->setCellValue('G' . $rowIndex, $row['status']);
            $sheet2->setCellValue('H' . $rowIndex, $row['location']);
            $sheet2->setCellValue('I' . $rowIndex, $row['date_deployed']);
            $rowIndex++;
        }
    }

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="request_consumable.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');

    $conn->close();
    exit;
}

/////////////////////////////////////////////////////// INVENTORY ///////////////////////////////////////////////////////

if (isset($_POST['report_its_inventory'])) {
    $spreadsheet = new Spreadsheet();

    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle("Inventory Available");

    $sheet1->setCellValue('A1', 'Available Devices');
    $sheet1->mergeCells('A1:I1');
    $sheet1->setCellValue('A2', 'its_device');
    $sheet1->setCellValue('B2', 'brand');
    $sheet1->setCellValue('C2', 'model');
    $sheet1->setCellValue('D2', 'serial');
    $sheet1->setCellValue('E2', 'mac');
    $sheet1->setCellValue('F2', 'hostname');
    $sheet1->setCellValue('G2', 'location');
    $sheet1->setCellValue('H2', 'os');
    $sheet1->setCellValue('I2', 'product');
    $sheet1->setCellValue('J2', 'status');
    $sheet1->setCellValue('K2', 'remarks');
    $sheet1->setCellValue('L2', 'processor');
    $sheet1->setCellValue('M2', 'keyboard');
    $sheet1->setCellValue('N2', 'mouse');
    $sheet1->setCellValue('O2', 'ram_type');
    $sheet1->setCellValue('P2', 'ram_size');
    $sheet1->setCellValue('Q2', 'storage1');
    $sheet1->setCellValue('R2', 'size1');
    $sheet1->setCellValue('S2', 'storage2');
    $sheet1->setCellValue('T2', 'size2');
    $sheet1->setCellValue('U2', 'monitor_brand1');
    $sheet1->setCellValue('V2', 'monitor_serial1');
    $sheet1->setCellValue('W2', 'monitor_brand2');
    $sheet1->setCellValue('X2', 'monitor_serial2');
    $sheet1->setCellValue('Y2', 'price');
    $sheet1->setCellValue('Z2', 'supplier');
    $sheet1->setCellValue('AA2', 'purchase');
    $sheet1->setCellValue('AB2', 'warranty');
    $sheet1->setCellValue('AC2', 'borrowers_name');
    $sheet1->setCellValue('AD2', 'borrowers_email');
    $sheet1->setCellValue('AE2', 'borrowers_date');
    $sheet1->setCellValue('AF2', 'borrowers_returned_date');

    $sql = "SELECT * FROM table_inventory WHERE status = 'Active'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet1->setCellValue('A' . $rowIndex, $row['its_device']);
            $sheet1->setCellValue('B' . $rowIndex, $row['brand']);
            $sheet1->setCellValue('C' . $rowIndex, $row['model']);
            $sheet1->setCellValue('D' . $rowIndex, $row['serial']);
            $sheet1->setCellValue('E' . $rowIndex, $row['mac']);
            $sheet1->setCellValue('F' . $rowIndex, $row['hostname']);
            $sheet1->setCellValue('G' . $rowIndex, $row['location']);
            $sheet1->setCellValue('H' . $rowIndex, $row['os']);
            $sheet1->setCellValue('I' . $rowIndex, $row['product']);
            $sheet1->setCellValue('J' . $rowIndex, $row['status']);
            $sheet1->setCellValue('K' . $rowIndex, $row['processor']);
            $sheet1->setCellValue('L' . $rowIndex, $row['keyboard']);
            $sheet1->setCellValue('M' . $rowIndex, $row['mouse']);
            $sheet1->setCellValue('N' . $rowIndex, $row['ram_type']);
            $sheet1->setCellValue('O' . $rowIndex, $row['ram_size']);
            $sheet1->setCellValue('P' . $rowIndex, $row['storage1']);
            $sheet1->setCellValue('Q' . $rowIndex, $row['size1']);
            $sheet1->setCellValue('R' . $rowIndex, $row['storage2']);
            $sheet1->setCellValue('S' . $rowIndex, $row['size2']);
            $sheet1->setCellValue('T' . $rowIndex, $row['monitor_brand1']);
            $sheet1->setCellValue('U' . $rowIndex, $row['monitor_serial1']);
            $sheet1->setCellValue('V' . $rowIndex, $row['monitor_brand2']);
            $sheet1->setCellValue('W' . $rowIndex, $row['monitor_serial2']);
            $sheet1->setCellValue('X' . $rowIndex, $row['price']);
            $sheet1->setCellValue('Y' . $rowIndex, $row['supplier']);
            $sheet1->setCellValue('Z' . $rowIndex, $row['purchase']);
            $sheet1->setCellValue('AA' . $rowIndex, $row['warranty']);
            $sheet1->setCellValue('AB' . $rowIndex, $row['borrowers_name']);
            $sheet1->setCellValue('AC' . $rowIndex, $row['borrowers_email']);
            $sheet1->setCellValue('AD' . $rowIndex, $row['borrowers_date']);
            $sheet1->setCellValue('AE' . $rowIndex, $row['borrowers_returned_date']);
            $rowIndex++;
        }
    }

    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle("Inventory Issued");

    $sheet2->setCellValue('A1', 'Borrowed Devices');
    $sheet2->mergeCells('A1:I1');
    $sheet2->setCellValue('A2', 'its_device');
    $sheet2->setCellValue('B2', 'brand');
    $sheet2->setCellValue('C2', 'model');
    $sheet2->setCellValue('D2', 'serial');
    $sheet2->setCellValue('E2', 'mac');
    $sheet2->setCellValue('F2', 'hostname');
    $sheet2->setCellValue('G2', 'location');
    $sheet2->setCellValue('H2', 'os');
    $sheet2->setCellValue('I2', 'product');
    $sheet2->setCellValue('J2', 'status');
    $sheet2->setCellValue('K2', 'remarks');
    $sheet2->setCellValue('L2', 'processor');
    $sheet2->setCellValue('M2', 'keyboard');
    $sheet2->setCellValue('N2', 'mouse');
    $sheet2->setCellValue('O2', 'ram_type');
    $sheet2->setCellValue('P2', 'ram_size');
    $sheet2->setCellValue('Q2', 'storage1');
    $sheet2->setCellValue('R2', 'size1');
    $sheet2->setCellValue('S2', 'storage2');
    $sheet2->setCellValue('T2', 'size2');
    $sheet2->setCellValue('U2', 'monitor_brand1');
    $sheet2->setCellValue('V2', 'monitor_serial1');
    $sheet2->setCellValue('W2', 'monitor_brand2');
    $sheet2->setCellValue('X2', 'monitor_serial2');
    $sheet2->setCellValue('Y2', 'price');
    $sheet2->setCellValue('Z2', 'supplier');
    $sheet2->setCellValue('AA2', 'purchase');
    $sheet2->setCellValue('AB2', 'warranty');
    $sheet2->setCellValue('AC2', 'borrowers_name');
    $sheet2->setCellValue('AD2', 'borrowers_email');
    $sheet2->setCellValue('AE2', 'borrowers_date');
    $sheet2->setCellValue('AF2', 'borrowers_returned_date');

    $sql = "SELECT * FROM table_inventory WHERE status = 'Issued'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet2->setCellValue('A' . $rowIndex, $row['its_device']);
            $sheet2->setCellValue('B' . $rowIndex, $row['brand']);
            $sheet2->setCellValue('C' . $rowIndex, $row['model']);
            $sheet2->setCellValue('D' . $rowIndex, $row['serial']);
            $sheet2->setCellValue('E' . $rowIndex, $row['mac']);
            $sheet2->setCellValue('F' . $rowIndex, $row['hostname']);
            $sheet2->setCellValue('G' . $rowIndex, $row['location']);
            $sheet2->setCellValue('H' . $rowIndex, $row['os']);
            $sheet2->setCellValue('I' . $rowIndex, $row['product']);
            $sheet2->setCellValue('J' . $rowIndex, $row['status']);
            $sheet2->setCellValue('K' . $rowIndex, $row['processor']);
            $sheet2->setCellValue('L' . $rowIndex, $row['keyboard']);
            $sheet2->setCellValue('M' . $rowIndex, $row['mouse']);
            $sheet2->setCellValue('N' . $rowIndex, $row['ram_type']);
            $sheet2->setCellValue('O' . $rowIndex, $row['ram_size']);
            $sheet2->setCellValue('P' . $rowIndex, $row['storage1']);
            $sheet2->setCellValue('Q' . $rowIndex, $row['size1']);
            $sheet2->setCellValue('R' . $rowIndex, $row['storage2']);
            $sheet2->setCellValue('S' . $rowIndex, $row['size2']);
            $sheet2->setCellValue('T' . $rowIndex, $row['monitor_brand1']);
            $sheet2->setCellValue('U' . $rowIndex, $row['monitor_serial1']);
            $sheet2->setCellValue('V' . $rowIndex, $row['monitor_brand2']);
            $sheet2->setCellValue('W' . $rowIndex, $row['monitor_serial2']);
            $sheet2->setCellValue('X' . $rowIndex, $row['price']);
            $sheet2->setCellValue('Y' . $rowIndex, $row['supplier']);
            $sheet2->setCellValue('Z' . $rowIndex, $row['purchase']);
            $sheet2->setCellValue('AA' . $rowIndex, $row['warranty']);
            $sheet2->setCellValue('AB' . $rowIndex, $row['borrowers_name']);
            $sheet2->setCellValue('AC' . $rowIndex, $row['borrowers_email']);
            $sheet2->setCellValue('AD' . $rowIndex, $row['borrowers_date']);
            $sheet2->setCellValue('AE' . $rowIndex, $row['borrowers_returned_date']);
            $rowIndex++;
        }
    }

    $sheet3 = $spreadsheet->createSheet();
    $sheet3->setTitle("Inventory Repair");

    $sheet3->setCellValue('A1', 'Repair Devices');
    $sheet3->mergeCells('A1:I1');
    $sheet3->setCellValue('A2', 'its_device');
    $sheet3->setCellValue('B2', 'brand');
    $sheet3->setCellValue('C2', 'model');
    $sheet3->setCellValue('D2', 'serial');
    $sheet3->setCellValue('E2', 'mac');
    $sheet3->setCellValue('F2', 'hostname');
    $sheet3->setCellValue('G2', 'location');
    $sheet3->setCellValue('H2', 'os');
    $sheet3->setCellValue('I2', 'product');
    $sheet3->setCellValue('J2', 'status');
    $sheet3->setCellValue('K2', 'remarks');
    $sheet3->setCellValue('L2', 'processor');
    $sheet3->setCellValue('M2', 'keyboard');
    $sheet3->setCellValue('N2', 'mouse');
    $sheet3->setCellValue('O2', 'ram_type');
    $sheet3->setCellValue('P2', 'ram_size');
    $sheet3->setCellValue('Q2', 'storage1');
    $sheet3->setCellValue('R2', 'size1');
    $sheet3->setCellValue('S2', 'storage2');
    $sheet3->setCellValue('T2', 'size2');
    $sheet3->setCellValue('U2', 'monitor_brand1');
    $sheet3->setCellValue('V2', 'monitor_serial1');
    $sheet3->setCellValue('W2', 'monitor_brand2');
    $sheet3->setCellValue('X2', 'monitor_serial2');
    $sheet3->setCellValue('Y2', 'price');
    $sheet3->setCellValue('Z2', 'supplier');
    $sheet3->setCellValue('AA2', 'purchase');
    $sheet3->setCellValue('AB2', 'warranty');
    $sheet3->setCellValue('AC2', 'borrowers_name');
    $sheet3->setCellValue('AD2', 'borrowers_email');
    $sheet3->setCellValue('AE2', 'borrowers_date');
    $sheet3->setCellValue('AF2', 'borrowers_returned_date');

    $sql = "SELECT * FROM table_inventory WHERE status = 'Repair'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet3->setCellValue('A' . $rowIndex, $row['its_device']);
            $sheet3->setCellValue('B' . $rowIndex, $row['brand']);
            $sheet3->setCellValue('C' . $rowIndex, $row['model']);
            $sheet3->setCellValue('D' . $rowIndex, $row['serial']);
            $sheet3->setCellValue('E' . $rowIndex, $row['mac']);
            $sheet3->setCellValue('F' . $rowIndex, $row['hostname']);
            $sheet3->setCellValue('G' . $rowIndex, $row['location']);
            $sheet3->setCellValue('H' . $rowIndex, $row['os']);
            $sheet3->setCellValue('I' . $rowIndex, $row['product']);
            $sheet3->setCellValue('J' . $rowIndex, $row['status']);
            $sheet3->setCellValue('K' . $rowIndex, $row['processor']);
            $sheet3->setCellValue('L' . $rowIndex, $row['keyboard']);
            $sheet3->setCellValue('M' . $rowIndex, $row['mouse']);
            $sheet3->setCellValue('N' . $rowIndex, $row['ram_type']);
            $sheet3->setCellValue('O' . $rowIndex, $row['ram_size']);
            $sheet3->setCellValue('P' . $rowIndex, $row['storage1']);
            $sheet3->setCellValue('Q' . $rowIndex, $row['size1']);
            $sheet3->setCellValue('R' . $rowIndex, $row['storage2']);
            $sheet3->setCellValue('S' . $rowIndex, $row['size2']);
            $sheet3->setCellValue('T' . $rowIndex, $row['monitor_brand1']);
            $sheet3->setCellValue('U' . $rowIndex, $row['monitor_serial1']);
            $sheet3->setCellValue('V' . $rowIndex, $row['monitor_brand2']);
            $sheet3->setCellValue('W' . $rowIndex, $row['monitor_serial2']);
            $sheet3->setCellValue('X' . $rowIndex, $row['price']);
            $sheet3->setCellValue('Y' . $rowIndex, $row['supplier']);
            $sheet3->setCellValue('Z' . $rowIndex, $row['purchase']);
            $sheet3->setCellValue('AA' . $rowIndex, $row['warranty']);
            $sheet3->setCellValue('AB' . $rowIndex, $row['borrowers_name']);
            $sheet3->setCellValue('AC' . $rowIndex, $row['borrowers_email']);
            $sheet3->setCellValue('AD' . $rowIndex, $row['borrowers_date']);
            $sheet3->setCellValue('AE' . $rowIndex, $row['borrowers_returned_date']);
            $rowIndex++;
        }
    }

    $sheet4 = $spreadsheet->createSheet();
    $sheet4->setTitle("Defective Devices");

    $sheet4->setCellValue('A1', 'Defective Devices');
    $sheet4->mergeCells('A1:I1');
    $sheet4->setCellValue('A2', 'its_device');
    $sheet4->setCellValue('B2', 'brand');
    $sheet4->setCellValue('C2', 'model');
    $sheet4->setCellValue('D2', 'serial');
    $sheet4->setCellValue('E2', 'mac');
    $sheet4->setCellValue('F2', 'hostname');
    $sheet4->setCellValue('G2', 'location');
    $sheet4->setCellValue('H2', 'os');
    $sheet4->setCellValue('I2', 'product');
    $sheet4->setCellValue('J2', 'status');
    $sheet4->setCellValue('K2', 'remarks');
    $sheet4->setCellValue('L2', 'processor');
    $sheet4->setCellValue('M2', 'keyboard');
    $sheet4->setCellValue('N2', 'mouse');
    $sheet4->setCellValue('O2', 'ram_type');
    $sheet4->setCellValue('P2', 'ram_size');
    $sheet4->setCellValue('Q2', 'storage1');
    $sheet4->setCellValue('R2', 'size1');
    $sheet4->setCellValue('S2', 'storage2');
    $sheet4->setCellValue('T2', 'size2');
    $sheet4->setCellValue('U2', 'monitor_brand1');
    $sheet4->setCellValue('V2', 'monitor_serial1');
    $sheet4->setCellValue('W2', 'monitor_brand2');
    $sheet4->setCellValue('X2', 'monitor_serial2');
    $sheet4->setCellValue('Y2', 'price');
    $sheet4->setCellValue('Z2', 'supplier');
    $sheet4->setCellValue('AA2', 'purchase');
    $sheet4->setCellValue('AB2', 'warranty');
    $sheet4->setCellValue('AC2', 'borrowers_name');
    $sheet4->setCellValue('AD2', 'borrowers_email');
    $sheet4->setCellValue('AE2', 'borrowers_date');
    $sheet4->setCellValue('AF2', 'borrowers_returned_date');

    $sql = "SELECT * FROM table_inventory WHERE status = 'Defective'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet4->setCellValue('A' . $rowIndex, $row['its_device']);
            $sheet4->setCellValue('B' . $rowIndex, $row['brand']);
            $sheet4->setCellValue('C' . $rowIndex, $row['model']);
            $sheet4->setCellValue('D' . $rowIndex, $row['serial']);
            $sheet4->setCellValue('E' . $rowIndex, $row['mac']);
            $sheet4->setCellValue('F' . $rowIndex, $row['hostname']);
            $sheet4->setCellValue('G' . $rowIndex, $row['location']);
            $sheet4->setCellValue('H' . $rowIndex, $row['os']);
            $sheet4->setCellValue('I' . $rowIndex, $row['product']);
            $sheet4->setCellValue('J' . $rowIndex, $row['status']);
            $sheet4->setCellValue('K' . $rowIndex, $row['processor']);
            $sheet4->setCellValue('L' . $rowIndex, $row['keyboard']);
            $sheet4->setCellValue('M' . $rowIndex, $row['mouse']);
            $sheet4->setCellValue('N' . $rowIndex, $row['ram_type']);
            $sheet4->setCellValue('O' . $rowIndex, $row['ram_size']);
            $sheet4->setCellValue('P' . $rowIndex, $row['storage1']);
            $sheet4->setCellValue('Q' . $rowIndex, $row['size1']);
            $sheet4->setCellValue('R' . $rowIndex, $row['storage2']);
            $sheet4->setCellValue('S' . $rowIndex, $row['size2']);
            $sheet4->setCellValue('T' . $rowIndex, $row['monitor_brand1']);
            $sheet4->setCellValue('U' . $rowIndex, $row['monitor_serial1']);
            $sheet4->setCellValue('V' . $rowIndex, $row['monitor_brand2']);
            $sheet4->setCellValue('W' . $rowIndex, $row['monitor_serial2']);
            $sheet4->setCellValue('X' . $rowIndex, $row['price']);
            $sheet4->setCellValue('Y' . $rowIndex, $row['supplier']);
            $sheet4->setCellValue('Z' . $rowIndex, $row['purchase']);
            $sheet4->setCellValue('AA' . $rowIndex, $row['warranty']);
            $sheet4->setCellValue('AB' . $rowIndex, $row['borrowers_name']);
            $sheet4->setCellValue('AC' . $rowIndex, $row['borrowers_email']);
            $sheet4->setCellValue('AD' . $rowIndex, $row['borrowers_date']);
            $sheet4->setCellValue('AE' . $rowIndex, $row['borrowers_returned_date']);
            $rowIndex++;
        }
    }

    $sheet5 = $spreadsheet->createSheet();
    $sheet5->setTitle("Inventory Dispose");

    $sheet5->setCellValue('A1', 'Dispose Devices');
    $sheet5->mergeCells('A1:I1');
    $sheet5->setCellValue('A2', 'its_device');
    $sheet5->setCellValue('B2', 'brand');
    $sheet5->setCellValue('C2', 'model');
    $sheet5->setCellValue('D2', 'serial');
    $sheet5->setCellValue('E2', 'mac');
    $sheet5->setCellValue('F2', 'hostname');
    $sheet5->setCellValue('G2', 'location');
    $sheet5->setCellValue('H2', 'os');
    $sheet5->setCellValue('I2', 'product');
    $sheet5->setCellValue('J2', 'status');
    $sheet5->setCellValue('K2', 'remarks');
    $sheet5->setCellValue('L2', 'processor');
    $sheet5->setCellValue('M2', 'keyboard');
    $sheet5->setCellValue('N2', 'mouse');
    $sheet5->setCellValue('O2', 'ram_type');
    $sheet5->setCellValue('P2', 'ram_size');
    $sheet5->setCellValue('Q2', 'storage1');
    $sheet5->setCellValue('R2', 'size1');
    $sheet5->setCellValue('S2', 'storage2');
    $sheet5->setCellValue('T2', 'size2');
    $sheet5->setCellValue('U2', 'monitor_brand1');
    $sheet5->setCellValue('V2', 'monitor_serial1');
    $sheet5->setCellValue('W2', 'monitor_brand2');
    $sheet5->setCellValue('X2', 'monitor_serial2');
    $sheet5->setCellValue('Y2', 'price');
    $sheet5->setCellValue('Z2', 'supplier');
    $sheet5->setCellValue('AA2', 'purchase');
    $sheet5->setCellValue('AB2', 'warranty');
    $sheet5->setCellValue('AC2', 'borrowers_name');
    $sheet5->setCellValue('AD2', 'borrowers_email');
    $sheet5->setCellValue('AE2', 'borrowers_date');
    $sheet5->setCellValue('AF2', 'borrowers_returned_date');

    $sql = "SELECT * FROM table_inventory WHERE status = 'Dispose'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet5->setCellValue('A' . $rowIndex, $row['its_device']);
            $sheet5->setCellValue('B' . $rowIndex, $row['brand']);
            $sheet5->setCellValue('C' . $rowIndex, $row['model']);
            $sheet5->setCellValue('D' . $rowIndex, $row['serial']);
            $sheet5->setCellValue('E' . $rowIndex, $row['mac']);
            $sheet5->setCellValue('F' . $rowIndex, $row['hostname']);
            $sheet5->setCellValue('G' . $rowIndex, $row['location']);
            $sheet5->setCellValue('H' . $rowIndex, $row['os']);
            $sheet5->setCellValue('I' . $rowIndex, $row['product']);
            $sheet5->setCellValue('J' . $rowIndex, $row['status']);
            $sheet5->setCellValue('K' . $rowIndex, $row['processor']);
            $sheet5->setCellValue('L' . $rowIndex, $row['keyboard']);
            $sheet5->setCellValue('M' . $rowIndex, $row['mouse']);
            $sheet5->setCellValue('N' . $rowIndex, $row['ram_type']);
            $sheet5->setCellValue('O' . $rowIndex, $row['ram_size']);
            $sheet5->setCellValue('P' . $rowIndex, $row['storage1']);
            $sheet5->setCellValue('Q' . $rowIndex, $row['size1']);
            $sheet5->setCellValue('R' . $rowIndex, $row['storage2']);
            $sheet5->setCellValue('S' . $rowIndex, $row['size2']);
            $sheet5->setCellValue('T' . $rowIndex, $row['monitor_brand1']);
            $sheet5->setCellValue('U' . $rowIndex, $row['monitor_serial1']);
            $sheet5->setCellValue('V' . $rowIndex, $row['monitor_brand2']);
            $sheet5->setCellValue('W' . $rowIndex, $row['monitor_serial2']);
            $sheet5->setCellValue('X' . $rowIndex, $row['price']);
            $sheet5->setCellValue('Y' . $rowIndex, $row['supplier']);
            $sheet5->setCellValue('Z' . $rowIndex, $row['purchase']);
            $sheet5->setCellValue('AA' . $rowIndex, $row['warranty']);
            $sheet5->setCellValue('AB' . $rowIndex, $row['borrowers_name']);
            $sheet5->setCellValue('AC' . $rowIndex, $row['borrowers_email']);
            $sheet5->setCellValue('AD' . $rowIndex, $row['borrowers_date']);
            $sheet5->setCellValue('AE' . $rowIndex, $row['borrowers_returned_date']);
            $rowIndex++;
        }
    }

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="ITS_inventory.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');

    $conn->close();
    exit;
}

/////////////////////////////////////////////////////// REQUEST DEVICE  ///////////////////////////////////////////////////////

if (isset($_POST['report_request_device'])) {
    $spreadsheet = new Spreadsheet();

    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle("Inventory Available");

    $sheet1->setCellValue('A1', 'Available Devices');
    $sheet1->mergeCells('A1:I1');
    $sheet1->setCellValue('A2', 'its_device');
    $sheet1->setCellValue('B2', 'brand');
    $sheet1->setCellValue('C2', 'model');
    $sheet1->setCellValue('D2', 'serial');
    $sheet1->setCellValue('E2', 'mac');
    $sheet1->setCellValue('F2', 'hostname');
    $sheet1->setCellValue('G2', 'location');
    $sheet1->setCellValue('H2', 'os');
    $sheet1->setCellValue('I2', 'product');
    $sheet1->setCellValue('J2', 'status');
    $sheet1->setCellValue('K2', 'remarks');
    $sheet1->setCellValue('L2', 'processor');
    $sheet1->setCellValue('M2', 'keyboard');
    $sheet1->setCellValue('N2', 'mouse');
    $sheet1->setCellValue('O2', 'ram_type');
    $sheet1->setCellValue('P2', 'ram_size');
    $sheet1->setCellValue('Q2', 'storage1');
    $sheet1->setCellValue('R2', 'size1');
    $sheet1->setCellValue('S2', 'storage2');
    $sheet1->setCellValue('T2', 'size2');
    $sheet1->setCellValue('U2', 'monitor_brand1');
    $sheet1->setCellValue('V2', 'monitor_serial1');
    $sheet1->setCellValue('W2', 'monitor_brand2');
    $sheet1->setCellValue('X2', 'monitor_serial2');
    $sheet1->setCellValue('Y2', 'price');
    $sheet1->setCellValue('Z2', 'supplier');
    $sheet1->setCellValue('AA2', 'purchase');
    $sheet1->setCellValue('AB2', 'warranty');
    $sheet1->setCellValue('AC2', 'borrowers_name');
    $sheet1->setCellValue('AD2', 'borrowers_email');
    $sheet1->setCellValue('AE2', 'borrowers_date');
    $sheet1->setCellValue('AF2', 'borrowers_returned_date');

    $sql = "SELECT * FROM table_inventory WHERE status = 'Active'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet1->setCellValue('A' . $rowIndex, $row['its_device']);
            $sheet1->setCellValue('B' . $rowIndex, $row['brand']);
            $sheet1->setCellValue('C' . $rowIndex, $row['model']);
            $sheet1->setCellValue('D' . $rowIndex, $row['serial']);
            $sheet1->setCellValue('E' . $rowIndex, $row['mac']);
            $sheet1->setCellValue('F' . $rowIndex, $row['hostname']);
            $sheet1->setCellValue('G' . $rowIndex, $row['location']);
            $sheet1->setCellValue('H' . $rowIndex, $row['os']);
            $sheet1->setCellValue('I' . $rowIndex, $row['product']);
            $sheet1->setCellValue('J' . $rowIndex, $row['status']);
            $sheet1->setCellValue('K' . $rowIndex, $row['processor']);
            $sheet1->setCellValue('L' . $rowIndex, $row['keyboard']);
            $sheet1->setCellValue('M' . $rowIndex, $row['mouse']);
            $sheet1->setCellValue('N' . $rowIndex, $row['ram_type']);
            $sheet1->setCellValue('O' . $rowIndex, $row['ram_size']);
            $sheet1->setCellValue('P' . $rowIndex, $row['storage1']);
            $sheet1->setCellValue('Q' . $rowIndex, $row['size1']);
            $sheet1->setCellValue('R' . $rowIndex, $row['storage2']);
            $sheet1->setCellValue('S' . $rowIndex, $row['size2']);
            $sheet1->setCellValue('T' . $rowIndex, $row['monitor_brand1']);
            $sheet1->setCellValue('U' . $rowIndex, $row['monitor_serial1']);
            $sheet1->setCellValue('V' . $rowIndex, $row['monitor_brand2']);
            $sheet1->setCellValue('W' . $rowIndex, $row['monitor_serial2']);
            $sheet1->setCellValue('X' . $rowIndex, $row['price']);
            $sheet1->setCellValue('Y' . $rowIndex, $row['supplier']);
            $sheet1->setCellValue('Z' . $rowIndex, $row['purchase']);
            $sheet1->setCellValue('AA' . $rowIndex, $row['warranty']);
            $sheet1->setCellValue('AB' . $rowIndex, $row['borrowers_name']);
            $sheet1->setCellValue('AC' . $rowIndex, $row['borrowers_email']);
            $sheet1->setCellValue('AD' . $rowIndex, $row['borrowers_date']);
            $sheet1->setCellValue('AE' . $rowIndex, $row['borrowers_returned_date']);
            $rowIndex++;
        }
    }

    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle("Inventory Borrowed");

    $sheet2->setCellValue('A1', 'Borrowed Devices');
    $sheet2->mergeCells('A1:I1');
    $sheet2->setCellValue('A2', 'its_device');
    $sheet2->setCellValue('B2', 'brand');
    $sheet2->setCellValue('C2', 'model');
    $sheet2->setCellValue('D2', 'serial');
    $sheet2->setCellValue('E2', 'mac');
    $sheet2->setCellValue('F2', 'hostname');
    $sheet2->setCellValue('G2', 'location');
    $sheet2->setCellValue('H2', 'os');
    $sheet2->setCellValue('I2', 'product');
    $sheet2->setCellValue('J2', 'status');
    $sheet2->setCellValue('K2', 'remarks');
    $sheet2->setCellValue('L2', 'processor');
    $sheet2->setCellValue('M2', 'keyboard');
    $sheet2->setCellValue('N2', 'mouse');
    $sheet2->setCellValue('O2', 'ram_type');
    $sheet2->setCellValue('P2', 'ram_size');
    $sheet2->setCellValue('Q2', 'storage1');
    $sheet2->setCellValue('R2', 'size1');
    $sheet2->setCellValue('S2', 'storage2');
    $sheet2->setCellValue('T2', 'size2');
    $sheet2->setCellValue('U2', 'monitor_brand1');
    $sheet2->setCellValue('V2', 'monitor_serial1');
    $sheet2->setCellValue('W2', 'monitor_brand2');
    $sheet2->setCellValue('X2', 'monitor_serial2');
    $sheet2->setCellValue('Y2', 'price');
    $sheet2->setCellValue('Z2', 'supplier');
    $sheet2->setCellValue('AA2', 'purchase');
    $sheet2->setCellValue('AB2', 'warranty');
    $sheet2->setCellValue('AC2', 'borrowers_name');
    $sheet2->setCellValue('AD2', 'borrowers_email');
    $sheet2->setCellValue('AE2', 'borrowers_date');
    $sheet2->setCellValue('AF2', 'borrowers_returned_date');

    $sql = "SELECT * FROM table_inventory WHERE status = 'Borrowed'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet2->setCellValue('A' . $rowIndex, $row['its_device']);
            $sheet2->setCellValue('B' . $rowIndex, $row['brand']);
            $sheet2->setCellValue('C' . $rowIndex, $row['model']);
            $sheet2->setCellValue('D' . $rowIndex, $row['serial']);
            $sheet2->setCellValue('E' . $rowIndex, $row['mac']);
            $sheet2->setCellValue('F' . $rowIndex, $row['hostname']);
            $sheet2->setCellValue('G' . $rowIndex, $row['location']);
            $sheet2->setCellValue('H' . $rowIndex, $row['os']);
            $sheet2->setCellValue('I' . $rowIndex, $row['product']);
            $sheet2->setCellValue('J' . $rowIndex, $row['status']);
            $sheet2->setCellValue('K' . $rowIndex, $row['processor']);
            $sheet2->setCellValue('L' . $rowIndex, $row['keyboard']);
            $sheet2->setCellValue('M' . $rowIndex, $row['mouse']);
            $sheet2->setCellValue('N' . $rowIndex, $row['ram_type']);
            $sheet2->setCellValue('O' . $rowIndex, $row['ram_size']);
            $sheet2->setCellValue('P' . $rowIndex, $row['storage1']);
            $sheet2->setCellValue('Q' . $rowIndex, $row['size1']);
            $sheet2->setCellValue('R' . $rowIndex, $row['storage2']);
            $sheet2->setCellValue('S' . $rowIndex, $row['size2']);
            $sheet2->setCellValue('T' . $rowIndex, $row['monitor_brand1']);
            $sheet2->setCellValue('U' . $rowIndex, $row['monitor_serial1']);
            $sheet2->setCellValue('V' . $rowIndex, $row['monitor_brand2']);
            $sheet2->setCellValue('W' . $rowIndex, $row['monitor_serial2']);
            $sheet2->setCellValue('X' . $rowIndex, $row['price']);
            $sheet2->setCellValue('Y' . $rowIndex, $row['supplier']);
            $sheet2->setCellValue('Z' . $rowIndex, $row['purchase']);
            $sheet2->setCellValue('AA' . $rowIndex, $row['warranty']);
            $sheet2->setCellValue('AB' . $rowIndex, $row['borrowers_name']);
            $sheet2->setCellValue('AC' . $rowIndex, $row['borrowers_email']);
            $sheet2->setCellValue('AD' . $rowIndex, $row['borrowers_date']);
            $sheet2->setCellValue('AE' . $rowIndex, $row['borrowers_returned_date']);
            $rowIndex++;
        }
    }

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="request_device.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');

    $conn->close();
    exit;
}

/////////////////////////////////////////////////////// CONSUMABLE ///////////////////////////////////////////////////////

if (isset($_POST['report_request_consumable'])) {
    $spreadsheet = new Spreadsheet();

    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle("Request Consumable Available");

    $sheet1->setCellValue('A1', 'Consumable');
    $sheet1->mergeCells('A1:I1');
    $sheet1->setCellValue('A2', 'selection');
    $sheet1->setCellValue('B2', 'name');
    $sheet1->setCellValue('C2', 'borrowers_email');
    $sheet1->setCellValue('D2', 'serial');
    $sheet1->setCellValue('E2', 'borrowers_name');
    $sheet1->setCellValue('F2', 'status');
    $sheet1->setCellValue('G2', 'status');
    $sheet1->setCellValue('H2', 'location');
    $sheet1->setCellValue('I2', 'date_deployed');

    $sql = "SELECT * FROM table_consumable_and_peripherals WHERE status = 'Active' AND status = 'No'";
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
            $sheet1->setCellValue('G' . $rowIndex, $row['status']);
            $sheet1->setCellValue('H' . $rowIndex, $row['location']);
            $sheet1->setCellValue('I' . $rowIndex, $row['date_deployed']);
            $rowIndex++;
        }
    }

    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle("Request Consumable status");

    $sheet2->setCellValue('A1', 'Consumable');
    $sheet2->mergeCells('A1:I1');
    $sheet2->setCellValue('A2', 'selection');
    $sheet2->setCellValue('B2', 'name');
    $sheet2->setCellValue('C2', 'borrowers_email');
    $sheet2->setCellValue('D2', 'serial');
    $sheet2->setCellValue('E2', 'borrowers_name');
    $sheet2->setCellValue('F2', 'status');
    $sheet2->setCellValue('G2', 'status');
    $sheet2->setCellValue('H2', 'location');
    $sheet2->setCellValue('I2', 'date_deployed');

    $sql = "SELECT * FROM table_consumable_and_peripherals WHERE status = 'Inactive' AND status = 'Yes'";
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
            $sheet2->setCellValue('G' . $rowIndex, $row['status']);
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

/////////////////////////////////////////////////////// REPAIR ///////////////////////////////////////////////////////

if (isset($_POST['report_repair'])) {
    $spreadsheet = new Spreadsheet();

    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle("Category Location");

    $sheet->setCellValue('A1', 'Category Location');
    $sheet->mergeCells('A1:E1');

    $sheet->setCellValue('A2', 'its_device');
    $sheet->setCellValue('B2', 'brand');
    $sheet->setCellValue('C2', 'model');
    $sheet->setCellValue('D2', 'serial');
    $sheet->setCellValue('E2', 'mac');
    $sheet->setCellValue('F2', 'hostname');
    $sheet->setCellValue('G2', 'location');
    $sheet->setCellValue('H2', 'os');
    $sheet->setCellValue('I2', 'product');
    $sheet->setCellValue('J2', 'status');
    $sheet->setCellValue('K2', 'remarks');
    $sheet->setCellValue('L2', 'processor');
    $sheet->setCellValue('M2', 'keyboard');
    $sheet->setCellValue('N2', 'mouse');
    $sheet->setCellValue('O2', 'ram_type');
    $sheet->setCellValue('P2', 'ram_size');
    $sheet->setCellValue('Q2', 'storage1');
    $sheet->setCellValue('R2', 'size1');
    $sheet->setCellValue('S2', 'storage2');
    $sheet->setCellValue('T2', 'size2');
    $sheet->setCellValue('U2', 'monitor_brand1');
    $sheet->setCellValue('V2', 'monitor_serial1');
    $sheet->setCellValue('W2', 'monitor_brand2');
    $sheet->setCellValue('X2', 'monitor_serial2');
    $sheet->setCellValue('Y2', 'price');
    $sheet->setCellValue('Z2', 'supplier');
    $sheet->setCellValue('AA2', 'purchase');
    $sheet->setCellValue('AB2', 'warranty');
    $sheet->setCellValue('AC2', 'borrowers_name');
    $sheet->setCellValue('AD2', 'borrowers_email');
    $sheet->setCellValue('AE2', 'borrowers_date');
    $sheet->setCellValue('AF2', 'borrowers_returned_date');


    $sql = "SELECT * FROM table_inventory WHERE status = 'Repair'";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet->setCellValue('A' . $rowIndex, $row['its_device']);
            $sheet->setCellValue('B' . $rowIndex, $row['brand']);
            $sheet->setCellValue('C' . $rowIndex, $row['model']);
            $sheet->setCellValue('D' . $rowIndex, $row['serial']);
            $sheet->setCellValue('E' . $rowIndex, $row['mac']);
            $sheet->setCellValue('F' . $rowIndex, $row['hostname']);
            $sheet->setCellValue('G' . $rowIndex, $row['location']);
            $sheet->setCellValue('H' . $rowIndex, $row['os']);
            $sheet->setCellValue('I' . $rowIndex, $row['product']);
            $sheet->setCellValue('J' . $rowIndex, $row['status']);
            $sheet->setCellValue('K' . $rowIndex, $row['remarks']);
            $sheet->setCellValue('L' . $rowIndex, $row['processor']);
            $sheet->setCellValue('M' . $rowIndex, $row['keyboard']);
            $sheet->setCellValue('N' . $rowIndex, $row['mouse']);
            $sheet->setCellValue('O' . $rowIndex, $row['ram_type']);
            $sheet->setCellValue('P' . $rowIndex, $row['ram_size']);
            $sheet->setCellValue('Q' . $rowIndex, $row['storage1']);
            $sheet->setCellValue('R' . $rowIndex, $row['size1']);
            $sheet->setCellValue('S' . $rowIndex, $row['storage2']);
            $sheet->setCellValue('T' . $rowIndex, $row['size2']);
            $sheet->setCellValue('U' . $rowIndex, $row['monitor_brand1']);
            $sheet->setCellValue('V' . $rowIndex, $row['monitor_serial1']);
            $sheet->setCellValue('W' . $rowIndex, $row['monitor_brand2']);
            $sheet->setCellValue('X' . $rowIndex, $row['monitor_serial2']);
            $sheet->setCellValue('Y' . $rowIndex, $row['price']);
            $sheet->setCellValue('Z' . $rowIndex, $row['supplier']);
            $sheet->setCellValue('AA' . $rowIndex, $row['purchase']);
            $sheet->setCellValue('AB' . $rowIndex, $row['warranty']);
            $sheet->setCellValue('AC' . $rowIndex, $row['borrowers_name']);
            $sheet->setCellValue('AD' . $rowIndex, $row['borrowers_email']);
            $sheet->setCellValue('AE' . $rowIndex, $row['borrowers_date']);
            $sheet->setCellValue('AF' . $rowIndex, $row['borrowers_returned_date']);
            $rowIndex++;
        }
    }

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="report_repair.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');

    $conn->close();
    exit;
}

/////////////////////////////////////////////////////// CATEGORY ///////////////////////////////////////////////////////

if (isset($_POST['report_category'])) {
    $spreadsheet = new Spreadsheet();

    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle("Category Location");

    $sheet->setCellValue('A1', 'Category Location');
    $sheet->mergeCells('A1:E1');

    $sheet->setCellValue('A2', 'id');
    $sheet->setCellValue('B2', 'building');
    $sheet->setCellValue('C2', 'floor');
    $sheet->setCellValue('D2', 'room');
    $sheet->setCellValue('E2', 'status');

    $sql = "SELECT * FROM table_location";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet->setCellValue('A' . $rowIndex, $row['id']);
            $sheet->setCellValue('B' . $rowIndex, $row['building']);
            $sheet->setCellValue('C' . $rowIndex, $row['floor']);
            $sheet->setCellValue('D' . $rowIndex, $row['room']);
            $sheet->setCellValue('E' . $rowIndex, $row['status']);
            $rowIndex++;
        }
    }

    $sheet = $spreadsheet->createSheet();
    $sheet->setTitle("Category Borrowers");

    $sheet->setCellValue('A1', "Category Borrower's");
    $sheet->mergeCells('A1:E1');

    $sheet->setCellValue('A2', 'id');
    $sheet->setCellValue('B2', 'firstname');
    $sheet->setCellValue('C2', 'lastname');
    $sheet->setCellValue('D2', 'email');
    $sheet->setCellValue('E2', 'status');

    $sql = "SELECT * FROM table_borrowers_users";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet->setCellValue('A' . $rowIndex, $row['id']);
            $sheet->setCellValue('B' . $rowIndex, $row['firstname']);
            $sheet->setCellValue('C' . $rowIndex, $row['lastname']);
            $sheet->setCellValue('D' . $rowIndex, $row['email']);
            $sheet->setCellValue('E' . $rowIndex, $row['status']);
            $rowIndex++;
        }
    }

    $sheet = $spreadsheet->createSheet();
    $sheet->setTitle("Category User Role");

    $sheet->setCellValue('A1', "Category User Role");
    $sheet->mergeCells('A1:C1');

    $sheet->setCellValue('A2', 'id');
    $sheet->setCellValue('B2', 'role');
    $sheet->setCellValue('C2', 'status');

    $sql = "SELECT * FROM table_user_role";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet->setCellValue('A' . $rowIndex, $row['id']);
            $sheet->setCellValue('B' . $rowIndex, $row['role']);
            $sheet->setCellValue('C' . $rowIndex, $row['status']);
            $rowIndex++;
        }
    }

    $sheet = $spreadsheet->createSheet();
    $sheet->setTitle("Category Device");

    $sheet->setCellValue('A1', "Category Device");
    $sheet->mergeCells('A1:C1');

    $sheet->setCellValue('A2', 'id');
    $sheet->setCellValue('B2', 'device_name');
    $sheet->setCellValue('C2', 'status');

    $sql = "SELECT * FROM table_devices";
    $result = $conn->query($sql);

    $rowIndex = 3;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sheet->setCellValue('A' . $rowIndex, $row['id']);
            $sheet->setCellValue('B' . $rowIndex, $row['device_name']);
            $sheet->setCellValue('C' . $rowIndex, $row['status']);
            $rowIndex++;
        }
    }

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="report_category.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');

    $conn->close();
    exit;
}
