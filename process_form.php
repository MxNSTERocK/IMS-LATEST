<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $deviceType = $_POST['deviceType'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $serial = $_POST['serial'];
    $macAddress = $_POST['macAddress'] ?? null; // Optional fields
    $hostname = $_POST['hostname'] ?? null; // Optional fields
    $location = $_POST['location'];
    $deviceDetails = $_POST['deviceDetails'] ?? null; // Optional fields
    $operatingSystem = $_POST['operatingSystem'] ?? null; // Optional fields
    $productKey = $_POST['productKey'] ?? null; // Optional fields
    $status = $_POST['status'];
    $deviceRemarks = $_POST['deviceRemarks'] ?? null; // Optional fields
    $processor = $_POST['processor'] ?? null; // Optional fields
    $keyboardBrand = $_POST['keyboardBrand'] ?? null; // Optional fields
    $mouseBrand = $_POST['mouseBrand'] ?? null; // Optional fields
    $ram = $_POST['ram'] ?? null; // Optional fields
    $storage = $_POST['storage'] ?? null; // Optional fields
    $monitor = $_POST['monitor'] ?? null; // Optional fields
    $pricePerUnit = $_POST['pricePerUnit'];
    $supplier = $_POST['supplier'];
    $dateOfPurchase = $_POST['dateOfPurchase'];
    $warranty = $_POST['warranty'] ?? null; // Optional fields

    // Database connection and insertion logic here
    // Assuming you have a PDO connection in $pdo
    $stmt = $pdo->prepare("INSERT INTO devices (deviceType, brand, model, serial, macAddress, hostname, location, deviceDetails, operatingSystem, productKey, status, deviceRemarks, processor, keyboardBrand, mouseBrand, ram, storage, monitor, pricePerUnit, supplier, dateOfPurchase, warranty) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$deviceType, $brand, $model, $serial, $macAddress, $hostname, $location, $deviceDetails, $operatingSystem, $productKey, $status, $deviceRemarks, $processor, $keyboardBrand, $mouseBrand, $ram, $storage, $monitor, $pricePerUnit, $supplier, $dateOfPurchase, $warranty]);

    echo "Device information saved successfully!";
}
?>
